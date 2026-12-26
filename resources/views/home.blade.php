@extends('layouts.app')
@section('title', 'Home')
@section('content')
<section class="overflow-hidden bg-[#101b2d] text-white">
    <div class="container-shell grid min-h-[560px] items-center gap-10 py-12 lg:grid-cols-[0.9fr_1.1fr] lg:py-16">
        <div>
            <span class="inline-flex rounded-full bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.2em] text-[#35a7ff]">New season drop</span>
            <h1 class="mt-6 max-w-2xl font-['Poppins'] text-5xl font-black leading-[1.05] sm:text-6xl lg:text-7xl">Step up your <span class="text-[#ff6b35]">style.</span></h1>
            <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">Discover premium footwear designed for comfort, performance and everyday confidence.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('shop.index') }}" class="btn-primary">Shop collection</a>
                <a href="{{ route('shop.index', ['gender' => 'men']) }}" class="btn-secondary border-white/20 bg-white/10 text-white">Explore men</a>
            </div>
        </div>
        <div class="relative min-h-[340px] overflow-hidden rounded-[2rem] border border-white/10 bg-[#1b2737] sm:min-h-[420px]">
            <img src="{{ asset('images/products/04.jpg') }}" alt="Olive performance sneaker in a premium lifestyle setting" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-[#101b2d]/30 via-transparent to-[#101b2d]/10"></div>
            <div class="absolute bottom-5 left-5 rounded-2xl border border-white/20 bg-[#101b2d]/80 px-4 py-3 backdrop-blur">
                <p class="text-xs font-bold uppercase tracking-widest text-[#35a7ff]">Made to move</p>
                <p class="mt-1 text-sm font-semibold text-white">Comfort in every step</p>
            </div>
        </div>
    </div>
</section>

<section class="container-shell py-16">
    <div class="flex items-end justify-between">
        <div>
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#ff6b35]">Explore</p>
            <h2 class="section-title mt-2">Shop by collection</h2>
        </div>
        <a href="{{ route('shop.index') }}" class="hidden text-sm font-bold text-[#101b2d] sm:block">View all →</a>
    </div>
    <div class="mt-8 grid gap-5 sm:grid-cols-3">
        @foreach($categories->take(4) as $category)
            @php
                $collectionImage = match ($category->gender) {
                    'men' => '02.jpg',
                    'women' => '06.jpg',
                    default => '08.jpg',
                };
            @endphp
            <a href="{{ route('shop.index', ['gender' => $category->gender]) }}" class="group relative min-h-56 overflow-hidden rounded-2xl bg-[#101b2d] text-white">
                <img src="{{ asset('images/products/'.$collectionImage) }}" alt="{{ ucfirst($category->gender) }} footwear collection" class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-[#101b2d]/90 via-[#101b2d]/25 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-6">
                    <p class="text-xs font-bold uppercase tracking-widest text-slate-200">{{ $category->name }}</p>
                    <h3 class="mt-2 text-2xl font-black">{{ ucfirst($category->gender) }} shoes</h3>
                    <p class="mt-3 text-sm font-bold text-[#ff6b35]">Explore collection →</p>
                </div>
            </a>
        @endforeach
    </div>
</section>

<section class="bg-white py-16">
    <div class="container-shell">
        <div class="flex items-end justify-between">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#35a7ff]">Trending now</p>
                <h2 class="section-title mt-2">Featured picks</h2>
            </div>
        </div>
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($featured as $product)
                <x-product-card :product="$product"/>
            @empty
                <p class="text-slate-500">No featured products available.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="container-shell py-16">
    <div>
        <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#ff6b35]">Fresh arrivals</p>
        <h2 class="section-title mt-2">New this season</h2>
    </div>
    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($newArrivals as $product)
            <x-product-card :product="$product"/>
        @endforeach
    </div>
</section>
@endsection
