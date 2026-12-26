@extends('layouts.app')
@section('title','Admin Orders')
@section('content')
<div>
    <h2 class="font-['Poppins'] text-2xl font-bold text-[#101b2d]">Orders</h2>
    <p class="mt-1 text-sm text-slate-500">Review customer orders and update fulfillment.</p>
</div>
<div class="mt-6 grid gap-4">
    @forelse($orders as $order)
        <article class="rounded-xl border border-slate-200 bg-white p-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div><p class="font-bold text-[#101b2d]">{{ $order->order_number }}</p><p class="mt-1 text-xs text-slate-500">{{ $order->customer_name }} · {{ $order->email }} · {{ $order->created_at->format('d M Y') }}</p></div>
                <p class="font-black text-[#101b2d]">₹{{ number_format($order->grand_total, 2) }}</p>
                <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="flex flex-wrap gap-2">
                    @csrf
                    @method('PUT')
                    <select name="status" class="rounded-lg border border-slate-200 px-3 py-2 text-xs">
                        @foreach(['placed','confirmed','shipped','delivered','cancelled','returned'] as $status)<option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>@endforeach
                    </select>
                    <select name="payment_status" class="rounded-lg border border-slate-200 px-3 py-2 text-xs">
                        @foreach(['pending','paid','failed','refunded'] as $status)<option value="{{ $status }}" @selected($order->payment_status === $status)>{{ ucfirst($status) }}</option>@endforeach
                    </select>
                    <button class="rounded-lg bg-[#111214] px-3 py-2 text-xs font-bold text-white" type="submit">Save</button>
                </form>
            </div>
            <div class="mt-4 border-t border-slate-100 pt-3 text-xs text-slate-500">
                {{ $order->items->pluck('product_name')->implode(', ') }} · {{ ucfirst($order->payment_method) }} · {{ $order->shipping_address }}
            </div>
        </article>
    @empty
        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center text-sm text-slate-500">No orders have been placed yet.</div>
    @endforelse
</div>
<div class="mt-6">{{ $orders->links() }}</div>
@endsection
