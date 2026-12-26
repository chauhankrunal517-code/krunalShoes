@extends('layouts.app')
@section('title','My Account')
@section('content')
<section class="container-shell py-12">
    <div class="grid gap-8 lg:grid-cols-[240px_1fr]">
        @include('account.partials.nav')
        <div>
            <h1 class="text-4xl font-black text-[#101b2d]">Welcome, {{ auth()->user()->name }}</h1>
            <div class="mt-8 grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-[#101b2d] p-6 text-white"><p class="text-sm text-slate-300">Recent orders</p><p class="mt-2 text-3xl font-black">{{ $orders->count() }}</p></div>
                <div class="rounded-2xl bg-[#35a7ff] p-6 text-white"><p class="text-sm text-sky-100">Wishlist</p><p class="mt-2 text-3xl font-black">{{ $wishlistCount }}</p></div>
                <a href="{{ route('account.profile') }}" class="rounded-2xl bg-[#ff6b35] p-6 text-white"><p class="text-sm text-orange-100">Account</p><p class="mt-2 text-xl font-black">Manage profile →</p></a>
            </div>
            <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-xl font-black text-[#101b2d]">Recent orders</h2>
                <div class="mt-5 grid gap-3">
                    @forelse($orders as $order)
                        <a href="{{ route('account.orders.show', $order) }}" class="flex items-center justify-between rounded-xl bg-slate-50 p-4 text-sm"><strong>{{ $order->order_number }}</strong><span>{{ ucfirst($order->status) }}</span><strong>₹{{ number_format($order->grand_total, 2) }}</strong></a>
                    @empty
                        <p class="text-sm text-slate-500">You have no orders yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
