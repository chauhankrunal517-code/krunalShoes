@extends('layouts.app')
@section('title','My Orders')
@section('content')
<section class="container-shell py-12"><div class="grid gap-8 lg:grid-cols-[240px_1fr]">@include('account.partials.nav')<div><h1 class="text-3xl font-black text-[#101b2d]">My orders</h1><div class="mt-6 grid gap-3">@forelse($orders as $order)<a href="{{ route('account.orders.show',$order) }}" class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5"><div><strong>{{ $order->order_number }}</strong><p class="mt-1 text-sm text-slate-500">{{ $order->created_at->format('d M Y') }}</p></div><span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-bold">{{ ucfirst($order->status) }}</span><strong>₹{{ number_format($order->grand_total,2) }}</strong></a>@empty<p class="text-slate-500">No orders yet.</p>@endforelse</div><div class="mt-6">{{ $orders->links() }}</div></div></div></section>
@endsection
