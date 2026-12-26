@extends('layouts.app')
@section('title', 'Shop')
@section('content')
<section class="bg-[#101b2d] py-14 text-white">
    <div class="container-shell">
        <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#35a7ff]">Krunal collection</p>
        <h1 class="mt-3 text-4xl font-black sm:text-5xl">Find your perfect pair</h1>
    </div>
</section>
<section class="container-shell py-10">
    <div class="grid gap-8 lg:grid-cols-[250px_1fr]">
        <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-5">
            <form method="GET" action="{{ route('shop.index') }}" class="grid gap-5">
                <div>
                    <label class="text-sm font-bold">Search</label>
                    <input class="form-input mt-2" name="q" value="{{ request('q') }}" placeholder="Name or SKU">
                </div>
                <div>
                    <label class="text-sm font-bold">Gender</label>
                    <select class="form-input mt-2" name="gender">
                        <option value="">All</option>
                        @foreach(['men','women','kids','unisex'] as $gender)
                            <option value="{{ $gender }}" @selected(request('gender') === $gender)>{{ ucfirst($gender) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm font-bold">Category</label>
                    <select class="form-input mt-2" name="category">
                        <option value="">All categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ ucfirst($category->gender) }} · {{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm font-bold">Brand</label>
                    <select class="form-input mt-2" name="brand">
                        <option value="">All brands</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand }}" @selected(request('brand') === $brand)>{{ $brand }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <label class="text-sm font-bold">Min ₹<input type="number" min="0" name="min_price" value="{{ request('min_price') }}" class="form-input mt-2" placeholder="0"></label>
                    <label class="text-sm font-bold">Max ₹<input type="number" min="0" name="max_price" value="{{ request('max_price') }}" class="form-input mt-2" placeholder="Any"></label>
                </div>
                <div>
                    <label class="text-sm font-bold">Sort</label>
                    <select class="form-input mt-2" name="sort">
                        <option value="newest" @selected(request('sort') === 'newest')>Newest</option>
                        <option value="price_low" @selected(request('sort') === 'price_low')>Price: Low to high</option>
                        <option value="price_high" @selected(request('sort') === 'price_high')>Price: High to low</option>
                        <option value="name_asc" @selected(request('sort') === 'name_asc')>Name: A to Z</option>
                    </select>
                </div>
                <label class="flex items-center gap-2 text-sm font-semibold">
                    <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock'))>
                    In stock only
                </label>
                <button class="btn-primary w-full" type="submit">Apply filters</button>
            </form>
        </aside>
        <div>
            <div class="mb-6 flex items-center justify-between">
                <p class="text-sm text-slate-500"><strong class="text-[#101b2d]">{{ $products->total() }}</strong> products</p>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @forelse($products as $product)
                    <x-product-card :product="$product"/>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-16 text-center">
                        <p class="text-xl font-bold text-[#101b2d]">No shoes found</p>
                        <p class="mt-2 text-sm text-slate-500">Try changing your search or filters.</p>
                    </div>
                @endforelse
            </div>
            <div class="mt-8">{{ $products->links() }}</div>
        </div>
    </div>
</section>
@endsection
