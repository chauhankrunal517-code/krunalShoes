<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    private function items(Request $request)
    {
        $query = CartItem::query()->with('product');

        if ($request->user()) {
            $query->where('user_id', $request->user()->id);
        } else {
            $query->where('session_id', $request->session()->getId());
        }

        return $query->get();
    }

    public function index(Request $request): View
    {
        $items = $this->items($request);
        $subtotal = $items->sum(fn (CartItem $item) => (float) $item->product->selling_price * $item->quantity);

        return view('cart.index', compact('items', 'subtotal'));
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
            'size' => ['nullable', 'string', 'max:30'],
            'color' => ['nullable', 'string', 'max:30'],
        ]);

        if (! $product->is_active || $product->stock < $validated['quantity']) {
            return back()->withErrors(['cart' => 'This product is unavailable or out of stock.']);
        }

        $attributes = [
            'product_id' => $product->id,
            'size' => $validated['size'] ?? null,
            'color' => $validated['color'] ?? null,
        ];

        if ($request->user()) {
            $attributes['user_id'] = $request->user()->id;
        } else {
            $attributes['session_id'] = $request->session()->getId();
        }

        $item = CartItem::query()->where($attributes)->first();

        if ($item) {
            $item->quantity = min($item->quantity + $validated['quantity'], $product->stock);
            $item->save();
        } else {
            CartItem::create([...$attributes, 'quantity' => $validated['quantity']]);
        }

        return redirect()->route('cart.index')->with('success', 'Added to your cart.');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        $authorized = $request->user()
            ? $cartItem->user_id === $request->user()->id
            : $cartItem->session_id === $request->session()->getId();
        abort_unless($authorized, 404);

        $validated = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:10']]);
        $quantity = min($validated['quantity'], $cartItem->product->stock);
        $cartItem->update(['quantity' => max(1, $quantity)]);

        return back()->with('success', 'Cart updated.');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        $authorized = $request->user()
            ? $cartItem->user_id === $request->user()->id
            : $cartItem->session_id === $request->session()->getId();
        abort_unless($authorized, 404);

        $cartItem->delete();

        return back()->with('success', 'Item removed.');
    }
}
