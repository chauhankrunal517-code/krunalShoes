<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\WishlistItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function dashboard(Request $request): View
    {
        $orders = $request->user()->orders()->latest()->take(5)->get();
        $wishlistCount = $request->user()->wishlistItems()->count();

        return view('account.dashboard', compact('orders', 'wishlistCount'));
    }

    public function profile(Request $request): View
    {
        $user = $request->user();
        $user->loadCount(['orders', 'addresses', 'wishlistItems']);

        $recentOrders = $user->orders()->latest()->take(4)->get();
        $totalSpent = $user->orders()->where('payment_status', 'paid')->sum('grand_total');
        $defaultAddress = $user->addresses()
            ->orderByDesc('is_default_shipping')
            ->latest()
            ->first();
        $wishlistProductIds = $user->wishlistItems()->pluck('product_id')->all();
        $recommendedProducts = Product::query()
            ->where('is_active', true)
            ->latest()
            ->take(4)
            ->get();

        return view('account.profile', compact(
            'user',
            'recentOrders',
            'totalSpent',
            'defaultAddress',
            'wishlistProductIds',
            'recommendedProducts',
        ));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $request->user()->update($validated);

        return back()->with('success', 'Profile updated.');
    }

    public function password(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $request->user()->update(['password' => Hash::make($validated['password'])]);

        return back()->with('success', 'Password changed.');
    }

    public function addresses(Request $request): View
    {
        $addresses = $request->user()->addresses()->latest()->get();

        return view('account.addresses', compact('addresses'));
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'house' => ['required', 'string', 'max:255'],
            'street' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pin_code' => ['required', 'string', 'max:10'],
            'country' => ['required', 'string', 'max:100'],
        ]);

        $request->user()->addresses()->create($validated);

        return back()->with('success', 'Address added.');
    }

    public function orders(Request $request): View
    {
        $orders = $request->user()->orders()->with('items')->latest()->paginate(10);

        return view('account.orders', compact('orders'));
    }

    public function order(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        $order->load('items');

        return view('account.order', compact('order'));
    }

    public function wishlist(Request $request): View
    {
        $items = $request->user()->wishlistItems()->with('product')->latest()->get();

        return view('account.wishlist', compact('items'));
    }

    public function toggleWishlist(Request $request, int $productId): RedirectResponse
    {
        $wishlistItem = WishlistItem::where('user_id', $request->user()->id)
            ->where('product_id', $productId)
            ->first();

        if ($wishlistItem) {
            $wishlistItem->delete();
            $message = 'Removed from wishlist.';
        } else {
            WishlistItem::create([
                'user_id' => $request->user()->id,
                'product_id' => $productId,
            ]);
            $message = 'Saved to wishlist.';
        }

        return back()->with('success', $message);
    }

    public function storeReview(Request $request, int $productId): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'title' => ['required', 'string', 'max:255'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        Review::updateOrCreate(
            ['user_id' => $request->user()->id, 'product_id' => $productId],
            [...$validated, 'is_approved' => true],
        );

        return back()->with('success', 'Review submitted.');
    }

    public function cancelOrder(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        abort_unless(in_array($order->status, ['placed', 'confirmed'], true), 400);

        $order->update(['status' => 'cancelled']);

        return back()->with('success', 'Order cancelled.');
    }
}
