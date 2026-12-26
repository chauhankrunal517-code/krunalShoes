@extends('admin.layout')
@section('title', 'Inventory')
@section('page-heading', 'Inventory')
@section('admin-content')
<div>
    <h2 class="font-['Poppins'] text-2xl font-bold text-[#101b2d]">Inventory</h2>
    <p class="mt-1 text-sm text-slate-500">Track product availability and replenish low stock.</p>
</div>
<div class="mt-5 rounded-xl border border-orange-200 bg-orange-50 p-4 text-sm font-semibold text-orange-800">{{ $lowStockCount }} products have 5 pairs or fewer in stock.</div>
<div class="mt-5 overflow-x-auto rounded-xl border border-slate-200 bg-white">
    <table class="w-full min-w-[680px] text-left text-sm">
        <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-500"><tr><th class="p-4">Product</th><th class="p-4">SKU</th><th class="p-4">Category</th><th class="p-4">Stock</th><th class="p-4">Update quantity</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($products as $product)
                <tr>
                    <td class="p-4 font-semibold">{{ $product->name }}</td><td class="p-4 text-slate-500">{{ $product->sku }}</td><td class="p-4">{{ $product->category->name }}</td>
                    <td class="p-4 font-bold {{ $product->stock <= 5 ? 'text-red-500' : 'text-emerald-600' }}">{{ $product->stock }}</td>
                    <td class="p-4"><form method="POST" action="{{ route('admin.inventory.stock', $product) }}" class="flex gap-2">@csrf @method('PATCH')<input type="number" min="0" name="stock" value="{{ $product->stock }}" class="w-24 rounded-lg border border-slate-200 px-3 py-2"><button class="rounded-lg bg-[#111214] px-3 py-2 text-xs font-bold text-white" type="submit">Save</button></form></td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-10 text-center text-slate-500">No products in inventory.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $products->links() }}</div>
@endsection
