@extends('admin.layout')
@section('title', 'Products')
@section('page-heading', 'Products')
@section('admin-content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <h2 class="font-['Poppins'] text-2xl font-bold text-[#101b2d]">Products</h2>
        <p class="mt-1 text-sm text-slate-500">Manage your footwear inventory and catalog details.</p>
    </div>
    <a href="#add-product" class="btn-primary">＋ Add product</a>
</div>

<div class="mt-6 grid grid-cols-2 gap-3 xl:grid-cols-4">
    @foreach([
        ['Total products', $stats['total'], 'text-[#101b2d]'],
        ['Active', $stats['active'], 'text-emerald-600'],
        ['Draft', $stats['drafts'], 'text-slate-500'],
        ['Out of stock', $stats['out_of_stock'], 'text-red-500'],
    ] as [$label, $value, $color])
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-medium text-slate-500">{{ $label }}</p>
            <p class="mt-2 text-2xl font-black {{ $color }}">{{ number_format($value) }}</p>
        </div>
    @endforeach
</div>

<form method="GET" action="{{ route('admin.products') }}" class="mt-5 rounded-xl border border-slate-200 bg-white p-4">
    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-6">
        <input name="q" value="{{ request('q') }}" class="form-input xl:col-span-2" placeholder="Search SKU or product name">
        <select name="category_id" class="form-input">
            <option value="">All categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>{{ ucfirst($category->gender) }} · {{ $category->name }}</option>
            @endforeach
        </select>
        <select name="brand" class="form-input">
            <option value="">All brands</option>
            @foreach($brands as $brand)
                <option value="{{ $brand }}" @selected(request('brand') === $brand)>{{ $brand }}</option>
            @endforeach
        </select>
        <select name="status" class="form-input">
            <option value="">All statuses</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            <option value="archived" @selected(request('status') === 'archived')>Archived</option>
            <option value="out_of_stock" @selected(request('status') === 'out_of_stock')>Out of stock</option>
        </select>
        <select name="sort" class="form-input">
            <option value="newest" @selected(request('sort', 'newest') === 'newest')>Sort: newest</option>
            <option value="oldest" @selected(request('sort') === 'oldest')>Sort: oldest</option>
            <option value="name" @selected(request('sort') === 'name')>Name A–Z</option>
            <option value="price_low" @selected(request('sort') === 'price_low')>Price: low to high</option>
            <option value="price_high" @selected(request('sort') === 'price_high')>Price: high to low</option>
            <option value="stock_low" @selected(request('sort') === 'stock_low')>Stock: low first</option>
        </select>
        <input type="number" min="0" name="min_price" value="{{ request('min_price') }}" class="form-input" placeholder="Min price ₹">
        <input type="number" min="0" name="max_price" value="{{ request('max_price') }}" class="form-input" placeholder="Max price ₹">
        <button type="submit" class="btn-primary py-2.5">Apply filters</button>
        <a href="{{ route('admin.products') }}" class="btn-secondary py-2.5">Clear</a>
    </div>
</form>

<div class="mt-5 overflow-hidden rounded-xl border border-slate-200 bg-white">
    <form method="POST" action="{{ route('admin.products.bulk') }}" id="bulk-products-form">
        @csrf
    </form>
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 p-4">
        <p class="text-sm text-slate-500">Showing <strong class="text-[#101b2d]">{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</strong> of {{ $products->total() }} products</p>
        <div class="flex items-center gap-2">
            <select name="action" form="bulk-products-form" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold">
                <option value="">Bulk actions</option>
                <option value="active">Set active</option>
                <option value="draft">Set draft</option>
                <option value="archived">Archive</option>
            </select>
            <button type="submit" form="bulk-products-form" class="rounded-lg bg-[#111214] px-3 py-2 text-xs font-bold text-white">Apply</button>
            <a href="{{ route('admin.products.export', request()->query()) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold">Export CSV</a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[940px] text-left text-xs">
                <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="w-10 p-4"><input type="checkbox" aria-label="Select all products" onclick="document.querySelectorAll('.product-row-check').forEach((checkbox) => checkbox.checked = this.checked)"></th>
                        <th class="p-4">Product</th>
                        <th class="p-4">Category</th>
                        <th class="p-4">Brand</th>
                        <th class="p-4 text-right">Price</th>
                        <th class="p-4 text-right">Stock</th>
                        <th class="p-4">Variants</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Updated</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-slate-50/80">
                            <td class="p-4"><input class="product-row-check" form="bulk-products-form" type="checkbox" name="product_ids[]" value="{{ $product->id }}" aria-label="Select {{ $product->name }}"></td>
                            <td class="p-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $product->image ? (str_starts_with($product->image, 'images/') ? asset($product->image) : asset('storage/'.$product->image)) : asset('images/shoe-placeholder.svg') }}" alt="" class="h-11 w-11 rounded-lg bg-slate-100 object-cover">
                                    <div><p class="font-bold text-[#101b2d]">{{ $product->name }}</p><p class="mt-1 text-[10px] text-slate-400">SKU {{ $product->sku }}</p></div>
                                </div>
                            </td>
                            <td class="p-4 text-slate-600">{{ $product->category->name }}</td>
                            <td class="p-4 text-slate-600">{{ $product->brand }}</td>
                            <td class="p-4 text-right font-bold">₹{{ number_format($product->selling_price, 0) }}</td>
                            <td @class(['p-4 text-right font-bold', 'text-red-500' => $product->stock === 0])>{{ $product->stock }}</td>
                            <td class="p-4 text-slate-500">{{ count($product->sizes ?? []) }} sizes<br>{{ count($product->colors ?? []) }} colors</td>
                            <td class="p-4">
                                <span @class([
                                    'rounded-full px-2 py-1 text-[9px] font-bold uppercase',
                                    'bg-emerald-50 text-emerald-700' => $product->is_active && $product->stock > 0,
                                    'bg-orange-50 text-orange-700' => ! $product->is_active,
                                    'bg-red-50 text-red-600' => $product->stock === 0,
                                ])>{{ $product->stock === 0 ? 'Out of stock' : ($product->is_active ? 'Active' : ucfirst($product->status)) }}</span>
                            </td>
                            <td class="p-4 text-slate-500">{{ $product->updated_at->format('d M, Y') }}</td>
                            <td class="p-4">
                                <div class="flex items-start gap-2">
                                    <details class="relative">
                                        <summary aria-label="Edit {{ $product->name }}" title="Edit product" class="cursor-pointer list-none rounded-lg border border-slate-200 p-2 font-bold">
                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                                <path d="m13.5 3.5 3 3M3 17l4-.8L16.2 7a2.1 2.1 0 0 0-3-3L4 13.2 3 17Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </summary>
                                        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="absolute right-0 z-20 mt-2 grid w-72 gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-xl">
                                            @csrf
                                            @method('PUT')
                                            <input name="name" value="{{ $product->name }}" class="form-input" required>
                                            <input name="sku" value="{{ $product->sku }}" class="form-input" required>
                                            <input name="brand" value="{{ $product->brand }}" class="form-input" required>
                                            <select name="category_id" class="form-input">@foreach($categories as $category)<option value="{{ $category->id }}" @selected($category->id === $product->category_id)>{{ $category->name }}</option>@endforeach</select>
                                            <select name="gender" class="form-input">@foreach(['men','women','kids','unisex'] as $gender)<option value="{{ $gender }}" @selected($gender === $product->gender)>{{ ucfirst($gender) }}</option>@endforeach</select>
                                            <input type="number" min="0" step="0.01" name="selling_price" value="{{ $product->selling_price }}" class="form-input" required>
                                            <input type="number" min="0" name="stock" value="{{ $product->stock }}" class="form-input" required>
                                            <input type="file" accept="image/jpeg,image/png,image/webp" name="image" class="form-input" title="JPG, PNG, or WebP; up to 32 MB">
                                            <select name="is_active" class="form-input"><option value="1" @selected($product->is_active)>Active</option><option value="0" @selected(! $product->is_active)>Inactive</option></select>
                                            <button class="btn-primary py-2" type="submit">Save changes</button>
                                        </form>
                                    </details>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Delete {{ $product->name }}" title="Delete product" class="rounded-lg border border-red-200 p-2 text-red-600 hover:bg-red-50">
                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                                <path d="M4 6h12m-10 0 .7 10h6.6L14 6M8 6V4h4v2m-3 3v4m2-4v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="p-12 text-center text-sm text-slate-500">No products match these filters.</td></tr>
                    @endforelse
                </tbody>
        </table>
    </div>
</div>
<div class="mt-5">{{ $products->links() }}</div>

<details id="add-product" class="mt-8 rounded-xl border border-slate-200 bg-white p-5">
    <summary class="cursor-pointer font-bold text-[#101b2d]">＋ Add a product to the store</summary>
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @csrf
        <input name="name" value="{{ old('name') }}" class="form-input" placeholder="Product name" required>
        <input name="sku" value="{{ old('sku') }}" class="form-input" placeholder="SKU" required>
        <select name="brand" class="form-input" required><option value="" disabled @selected(old('brand') === null)>Select brand</option>@foreach(['Krunal','Nike','Adidas','Puma','Woodland','Skechers','Bata','Metro'] as $brand)<option @selected(old('brand') === $brand)>{{ $brand }}</option>@endforeach</select>
        <select name="category_id" class="form-input" required><option value="" disabled @selected(old('category_id') === null)>Select category</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>{{ ucfirst($category->gender) }} · {{ $category->name }}</option>@endforeach</select>
        <select name="gender" class="form-input" required><option value="" disabled @selected(old('gender') === null)>Select gender</option>@foreach(['men','women','kids','unisex'] as $gender)<option value="{{ $gender }}" @selected(old('gender') === $gender)>{{ ucfirst($gender) }}</option>@endforeach</select>
        <select name="color" class="form-input" required>@foreach(['Black','White','Navy','Grey','Orange','Brown','Red','Pink'] as $color)<option @selected(old('color', 'Black') === $color)>{{ $color }}</option>@endforeach</select>
        <select name="size" class="form-input" required><option value="6,7,8,9,10,11" @selected(old('size', '6,7,8,9,10,11') === '6,7,8,9,10,11')>Adult sizes · 6–11</option><option value="7,8,9,10,11" @selected(old('size') === '7,8,9,10,11')>Adult sizes · 7–11</option><option value="1,2,3,4,5" @selected(old('size') === '1,2,3,4,5')>Kids sizes · 1–5</option><option value="35,36,37,38,39,40" @selected(old('size') === '35,36,37,38,39,40')>EU sizes · 35–40</option></select>
        <select name="material" class="form-input">@foreach(['Mesh','Leather','Canvas','Synthetic Leather','Textile'] as $material)<option @selected(old('material', 'Mesh') === $material)>{{ $material }}</option>@endforeach</select>
        <select name="sole_type" class="form-input">@foreach(['Rubber','EVA','Foam','PU','Leather'] as $soleType)<option @selected(old('sole_type', 'Rubber') === $soleType)>{{ $soleType }}</option>@endforeach</select>
        <input type="number" min="0" step="0.01" name="selling_price" value="{{ old('selling_price') }}" class="form-input" placeholder="Selling price (₹)" required>
        <input type="number" min="0" step="0.01" name="purchase_price" value="{{ old('purchase_price') }}" class="form-input" placeholder="Purchase price (₹)">
        <input type="number" min="0" name="stock" value="{{ old('stock') }}" class="form-input" placeholder="Stock quantity" required>
        <div class="sm:col-span-2 xl:col-span-1">
            <input type="file" accept="image/jpeg,image/png,image/webp" name="image" class="form-input w-full">
            <p class="mt-1 text-xs text-slate-500">JPG, PNG, or WebP · up to 32 MB</p>
        </div>
        <textarea name="description" rows="2" class="form-input sm:col-span-2 xl:col-span-3" placeholder="Product description">{{ old('description') }}</textarea>
        <div class="flex flex-wrap gap-5 text-sm sm:col-span-2 xl:col-span-3">
            <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured'))> Featured</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="is_new_arrival" value="1" @checked(old('is_new_arrival'))> New arrival</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="is_best_seller" value="1" @checked(old('is_best_seller'))> Best seller</label>
        </div>
        <button class="btn-primary sm:col-span-2 xl:col-span-3" type="submit">Add product</button>
    </form>
</details>
@endsection
