@extends('admin.layout')
@section('title', 'Reports')
@section('page-heading', 'Reports')
@section('admin-content')
<div>
    <h2 class="font-['Poppins'] text-2xl font-bold text-[#101b2d]">Sales reports</h2>
    <p class="mt-1 text-sm text-slate-500">Monthly order performance and top-selling products.</p>
</div>
<section class="mt-6 rounded-xl border border-slate-200 bg-white">
    <div class="border-b border-slate-100 p-5"><h3 class="font-bold">Monthly sales · last six months</h3></div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm"><thead class="bg-slate-50 text-xs text-slate-500"><tr><th class="p-4">Month</th><th class="p-4">Orders</th><th class="p-4 text-right">Revenue</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($monthlyOrders as $month)
                    <tr><td class="p-4 font-semibold">{{ \Carbon\Carbon::create($month->year, $month->month)->format('F Y') }}</td><td class="p-4">{{ $month->order_count }}</td><td class="p-4 text-right font-bold">₹{{ number_format($month->revenue, 2) }}</td></tr>
                @empty
                    <tr><td colspan="3" class="p-8 text-center text-slate-500">Sales data will appear here after orders are placed.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
<section class="mt-6 rounded-xl border border-slate-200 bg-white">
    <div class="border-b border-slate-100 p-5"><h3 class="font-bold">Top products by units sold</h3></div>
    <div class="divide-y divide-slate-100">
        @forelse($topProducts as $product)
            <div class="flex items-center justify-between p-4"><span class="font-semibold">{{ $product->name }}</span><span class="text-sm text-slate-500">{{ $product->units_sold ?? 0 }} sold</span></div>
        @empty
            <p class="p-8 text-center text-sm text-slate-500">Product sales will appear here after orders are placed.</p>
        @endforelse
    </div>
</section>
@endsection
