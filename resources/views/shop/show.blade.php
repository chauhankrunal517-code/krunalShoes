@extends('layouts.app')
@section('title', $product->name)
@section('content')
<section class="container-shell py-10">
    <nav class="text-sm text-slate-500">
        <a href="{{ route('home') }}">Home</a> / <a href="{{ route('shop.index') }}">Shop</a> / <span class="font-semibold text-[#101b2d]">{{ $product->name }}</span>
    </nav>
    <div class="mt-6 grid gap-10 lg:grid-cols-2">
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white p-6">
            <img src="{{ $product->image ? (str_starts_with($product->image, 'images/') ? asset($product->image) : asset('storage/'.$product->image)) : asset('images/shoe-placeholder.svg') }}" alt="{{ $product->name }}" class="aspect-square h-full w-full rounded-2xl object-cover">
        </div>
        <div>
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#35a7ff]">{{ $product->brand }}</p>
            <h1 class="mt-3 text-4xl font-black text-[#101b2d]">{{ $product->name }}</h1>
            <div class="mt-4 flex items-baseline gap-3">
                <span class="text-3xl font-black text-[#101b2d]">₹{{ number_format($product->selling_price, 0) }}</span>
                @if($product->discount_percentage)
                    <span class="rounded-full bg-orange-100 px-3 py-1 text-sm font-bold text-[#ff6b35]">{{ $product->discount_percentage }}% off</span>
                @endif
            </div>
            <p class="mt-6 leading-7 text-slate-600">{{ $product->description }}</p>
            <div class="mt-6 grid grid-cols-2 gap-3 text-sm">
                <div class="rounded-xl bg-slate-100 p-4"><span class="block text-xs text-slate-500">Material</span><strong>{{ $product->material ?? 'Premium mesh' }}</strong></div>
                <div class="rounded-xl bg-slate-100 p-4"><span class="block text-xs text-slate-500">Sole</span><strong>{{ $product->sole_type ?? 'Rubber' }}</strong></div>
            </div>
            @if($errors->any())
                <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif
            <form method="POST" action="{{ route('cart.store', $product) }}" class="mt-8">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="text-sm font-bold">Select size
                        <select name="size" class="form-input mt-2">
                            @foreach($product->sizes ?? ['6','7','8','9','10','11'] as $size)
                                <option value="{{ $size }}">{{ $size }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="text-sm font-bold">Quantity
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-input mt-2">
                    </label>
                    <label class="text-sm font-bold">Color
                        <select name="color" class="form-input mt-2">
                            @foreach($product->colors ?? ['Black','White','Navy','Orange','Grey'] as $color)
                                <option value="{{ $color }}">{{ $color }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <div class="mt-6 flex flex-wrap gap-3">
                    <button type="submit" class="btn-primary flex-1">Add to cart</button>
                </div>
            </form>
            @auth
                <form method="POST" action="{{ route('account.wishlist.toggle', $product->id) }}" class="mt-3">
                    @csrf
                    <button type="submit" class="btn-secondary">Save to wishlist</button>
                </form>
            @endauth
            <p class="mt-5 text-sm font-semibold {{ $product->stock > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                {{ $product->stock > 0 ? 'In stock • '. $product->stock .' pairs available' : 'Currently out of stock' }}
            </p>
        </div>
    </div>

    <div class="mt-16">
        <h2 class="section-title">Reviews</h2>
        <div class="mt-6 grid gap-4">
            @forelse($reviews as $review)
                <article class="rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="flex items-center justify-between">
                        <strong>{{ $review->user->name }}</strong>
                        <span class="font-bold text-[#ff6b35]">{{ $review->rating }}/5</span>
                    </div>
                    <h3 class="mt-3 font-bold">{{ $review->title }}</h3>
                    <p class="mt-1 text-sm text-slate-600">{{ $review->comment }}</p>
                </article>
            @empty
                <p class="text-slate-500">No reviews yet.</p>
            @endforelse
        </div>
    </div>

    @if($related->isNotEmpty())
        <div class="mt-16">
            <h2 class="section-title">You may also like</h2>
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($related as $item)<x-product-card :product="$item"/>@endforeach
            </div>
        </div>
    @endif
</section>
@endsection
