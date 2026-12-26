@extends('admin.layout')
@section('title', 'Coupons')
@section('page-heading', 'Coupons')
@section('admin-content')
<div>
    <h2 class="font-['Poppins'] text-2xl font-bold text-[#101b2d]">Offers and coupons</h2>
    <p class="mt-1 text-sm text-slate-500">Create discounts for your customers.</p>
</div>
<details class="mt-6 rounded-xl border border-slate-200 bg-white p-5">
    <summary class="cursor-pointer font-bold text-[#101b2d]">＋ Create coupon</summary>
    <form method="POST" action="{{ route('admin.coupons.store') }}" class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @csrf
        <input name="code" class="form-input" placeholder="Coupon code" required>
        <select name="type" class="form-input"><option value="percentage">Percentage discount</option><option value="fixed">Fixed amount</option></select>
        <input type="number" min="0.01" step="0.01" name="value" class="form-input" placeholder="Discount value" required>
        <input type="number" min="0" step="0.01" name="minimum_order_amount" class="form-input" placeholder="Minimum cart value (₹)">
        <input type="number" min="0" step="0.01" name="maximum_discount" class="form-input" placeholder="Maximum discount (₹)">
        <input type="number" min="1" name="usage_limit" class="form-input" placeholder="Usage limit">
        <input type="datetime-local" name="expires_at" class="form-input">
        <button class="btn-primary" type="submit">Create coupon</button>
    </form>
</details>
<div class="mt-5 grid gap-3">
    @forelse($coupons as $coupon)
        <article class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-200 bg-white p-5">
            <div><strong class="text-[#101b2d]">{{ $coupon->code }}</strong><p class="mt-1 text-xs text-slate-500">{{ ucfirst($coupon->type) }} · {{ $coupon->type === 'percentage' ? $coupon->value.'%' : '₹'.number_format($coupon->value, 2) }} off · Min cart ₹{{ number_format($coupon->minimum_order_amount, 2) }}</p></div>
            <div class="text-right"><span class="rounded-full px-3 py-1 text-[10px] font-bold {{ $coupon->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $coupon->is_active ? 'Active' : 'Inactive' }}</span><p class="mt-2 text-[10px] text-slate-400">{{ $coupon->expires_at?->format('d M Y') ?? 'No expiry' }}</p></div>
        </article>
    @empty
        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">No coupons available.</div>
    @endforelse
</div>
<div class="mt-6">{{ $coupons->links() }}</div>
@endsection
