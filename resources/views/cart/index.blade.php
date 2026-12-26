@extends('layouts.app')
@section('title', 'Shopping Cart')
@section('content')
<section class="container-shell py-12">
    <h1 class="text-4xl font-black text-[#101b2d]">Your cart</h1>
    @if($items->isEmpty())
        <div class="mt-8 rounded-3xl border border-dashed border-slate-300 bg-white p-16 text-center">
            <p class="text-2xl font-black text-[#101b2d]">Your cart is empty</p>
            <p class="mt-2 text-slate-500">Explore our latest footwear collection.</p>
            <a href="{{ route('shop.index') }}" class="btn-primary mt-6">Continue shopping</a>
        </div>
    @else
        <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_340px]">
            <div class="grid gap-4">
                @foreach($items as $item)
                    <article class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-[140px_1fr_auto]">
                        <img src="{{ $item->product->image ? (str_starts_with($item->product->image, 'images/') ? asset($item->product->image) : asset('storage/'.$item->product->image)) : asset('images/shoe-placeholder.svg') }}" alt="{{ $item->product->name }}" class="h-32 w-full rounded-xl object-cover">
                        <div>
                            <p class="text-xs font-bold uppercase text-[#35a7ff]">{{ $item->product->brand }}</p>
                            <h2 class="mt-1 font-bold text-[#101b2d]">{{ $item->product->name }}</h2>
                            <p class="mt-2 text-sm text-slate-500">Size: {{ $item->size ?? 'Standard' }} • ₹{{ number_format($item->product->selling_price, 0) }}</p>
                            <form method="POST" action="{{ route('cart.update', $item) }}" class="mt-4 flex items-center gap-2">
                                @csrf @method('PATCH')
                                <label class="text-xs font-bold">Qty</label>
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" class="w-20 rounded-lg border border-slate-200 px-3 py-2 text-sm">
                                <button class="text-xs font-bold text-[#35a7ff]" type="submit">Update</button>
                            </form>
                        </div>
                        <div class="flex flex-row items-end justify-between gap-4 sm:flex-col">
                            <strong class="text-lg">₹{{ number_format($item->product->selling_price * $item->quantity, 0) }}</strong>
                            <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                @csrf @method('DELETE')
                                <button class="text-sm font-bold text-red-500" type="submit">Remove</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
            <aside class="h-fit rounded-2xl bg-[#101b2d] p-6 text-white">
                <h2 class="text-xl font-black">Order summary</h2>
                @php $gst = round($subtotal * 0.18, 2); $delivery = $subtotal >= 999 ? 0 : 79; @endphp
                <div class="mt-6 grid gap-3 text-sm">
                    <div class="flex justify-between"><span>Subtotal</span><strong>₹{{ number_format($subtotal, 2) }}</strong></div>
                    <div class="flex justify-between"><span>GST (18%)</span><strong>₹{{ number_format($gst, 2) }}</strong></div>
                    <div class="flex justify-between"><span>Delivery</span><strong>{{ $delivery === 0 ? 'FREE' : '₹'.number_format($delivery, 2) }}</strong></div>
                    <div class="mt-3 flex justify-between border-t border-white/10 pt-4 text-lg"><strong>Total</strong><strong>₹{{ number_format($subtotal + $gst + $delivery, 2) }}</strong></div>
                </div>
                <a href="{{ route('checkout.index') }}" class="mt-6 flex w-full items-center justify-center rounded-xl bg-[#ff6b35] px-5 py-3 text-sm font-bold">Proceed to checkout</a>
            </aside>
        </div>
    @endif
</section>
@endsection
