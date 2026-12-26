<?php

namespace App\Http\Controllers;

use App\Mail\OrderInvoiceMail;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class CheckoutController extends Controller
{
    private function cartItems(Request $request)
    {
        $query = CartItem::query()->with('product');

        return $request->user()
            ? $query->where('user_id', $request->user()->id)->get()
            : $query->where('session_id', $request->session()->getId())->get();
    }

    public function index(Request $request): View
    {
        $items = $this->cartItems($request);
        abort_if($items->isEmpty(), 302, 'Your cart is empty.');

        $subtotal = $items->sum(fn (CartItem $item) => (float) $item->product->selling_price * $item->quantity);
        $gst = round($subtotal * (float) config('store.tax.rate') / 100, 2);
        $delivery = $subtotal >= (float) config('store.shipping.free_threshold')
            ? 0
            : (float) config('store.shipping.fee');

        return view('checkout.index', compact('items', 'subtotal', 'gst', 'delivery'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'house' => ['required', 'string', 'max:255'],
            'street' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pin_code' => ['required', 'string', 'max:10'],
            'country' => ['required', 'string', 'max:100'],
            'payment_method' => ['required', 'in:cod,upi,card,netbanking,test'],
            'coupon_code' => ['nullable', 'string', 'max:30'],
        ]);

        $items = $this->cartItems($request);
        abort_if($items->isEmpty(), 400, 'Your cart is empty.');

        $order = DB::transaction(function () use ($items, $validated, $request) {
            $subtotal = 0;

            foreach ($items as $item) {
                $product = $item->product()->lockForUpdate()->first();
                if (! $product || ! $product->is_active || $product->stock < $item->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "{$item->product->name} does not have enough stock.",
                    ]);
                }
                $subtotal += (float) $product->selling_price * $item->quantity;
            }

            $discount = 0;
            if (! empty($validated['coupon_code'])) {
                $coupon = Coupon::where('code', strtoupper($validated['coupon_code']))
                    ->where('is_active', true)
                    ->first();
                if ($coupon && (! $coupon->expires_at || $coupon->expires_at->isFuture()) && $subtotal >= (float) $coupon->minimum_order_amount) {
                    $discount = $coupon->type === 'fixed'
                        ? (float) $coupon->value
                        : $subtotal * ((float) $coupon->value / 100);
                    $discount = $coupon->maximum_discount
                        ? min($discount, (float) $coupon->maximum_discount)
                        : $discount;
                }
            }

            $gst = round(($subtotal - $discount) * (float) config('store.tax.rate') / 100, 2);
            $delivery = $subtotal >= (float) config('store.shipping.free_threshold')
                ? 0
                : (float) config('store.shipping.fee');
            $grandTotal = round($subtotal - $discount + $gst + $delivery, 2);
            $shippingAddress = implode(', ', [
                $validated['house'],
                $validated['street'],
                $validated['city'],
                $validated['state'],
                $validated['pin_code'],
                $validated['country'],
            ]);

            $order = Order::create([
                'order_number' => 'KS'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
                'user_id' => $request->user()?->id,
                'customer_name' => $validated['customer_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'shipping_address' => $shippingAddress,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'gst' => $gst,
                'delivery_charge' => $delivery,
                'grand_total' => $grandTotal,
                'payment_method' => $validated['payment_method'],
                'payment_status' => $validated['payment_method'] === 'test' ? 'paid' : 'pending',
                'status' => 'placed',
            ]);

            foreach ($items as $item) {
                $product = $item->product()->lockForUpdate()->first();
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'sku' => $product->sku,
                    'size' => $item->size,
                    'color' => $item->color,
                    'quantity' => $item->quantity,
                    'unit_price' => $product->selling_price,
                    'line_total' => (float) $product->selling_price * $item->quantity,
                ]);
                $product->decrement('stock', $item->quantity);
            }

            CartItem::whereKey($items->modelKeys())->delete();

            return $order;
        });

        try {
            Mail::to($order->email)->send(new OrderInvoiceMail($order));
            $emailStatus = config('mail.default') === 'log' ? 'logged' : 'sent';
        } catch (TransportExceptionInterface $exception) {
            Log::warning('Order invoice email could not be delivered.', [
                'order_id' => $order->id,
                'email' => $order->email,
                'exception' => $exception->getMessage(),
            ]);
            $emailStatus = 'failed';
        }

        return redirect()
            ->route('checkout.success', $order)
            ->with('success', 'Your order has been placed.')
            ->with('invoice_email_status', $emailStatus);
    }

    public function success(Order $order): View
    {
        abort_unless(auth()->check() && auth()->id() === $order->user_id, 404);

        return view('checkout.success', compact('order'));
    }

    public function invoice(Order $order)
    {
        abort_unless(auth()->check() && auth()->id() === $order->user_id, 404);

        $order->load('items');
        $pdf = Pdf::loadView('invoice.pdf', compact('order'));

        return $pdf->download('Invoice-'.$order->order_number.'.pdf');
    }

    public function emailInvoice(Order $order): RedirectResponse
    {
        abort_unless(auth()->check() && auth()->id() === $order->user_id, 404);

        Mail::to($order->email)->send(new OrderInvoiceMail($order));

        return back()->with('success', 'Invoice has been sent to '.$order->email.'.');
    }
}
