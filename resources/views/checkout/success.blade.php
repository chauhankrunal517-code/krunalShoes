@extends('layouts.app')
@section('title', 'Order Confirmed')
@section('content')
<section class="container-shell py-20 text-center">
    <div class="mx-auto max-w-xl rounded-3xl border border-slate-200 bg-white p-10 shadow-sm">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-3xl text-emerald-700">✓</div>
        <h1 class="mt-6 text-4xl font-black text-[#101b2d]">Order confirmed</h1>
        <p class="mt-3 text-slate-600">Thank you, {{ $order->customer_name }}. Your order is being processed.</p>
        @if(session('invoice_email_status') === 'logged')
            <p class="mt-4 rounded-xl bg-amber-50 p-3 text-sm text-amber-800">The invoice was generated. Email is in development-log mode, so it was not sent to Gmail.</p>
        @elseif(session('invoice_email_status') === 'failed')
            <p class="mt-4 rounded-xl bg-red-50 p-3 text-sm text-red-700">The order is confirmed, but the invoice email could not be delivered. Download the PDF here or try emailing it again.</p>
        @elseif(session('invoice_email_status') === 'sent')
            <p class="mt-4 rounded-xl bg-emerald-50 p-3 text-sm text-emerald-800">The invoice PDF was sent to {{ $order->email }}.</p>
        @endif
        <div class="mt-6 rounded-xl bg-slate-100 p-5">
            <p class="text-xs font-bold uppercase text-slate-500">Order number</p>
            <p class="mt-1 text-xl font-black text-[#101b2d]">{{ $order->order_number }}</p>
        </div>
        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <a href="{{ route('checkout.invoice', $order) }}" class="btn-primary">Download PDF invoice</a>
            <form method="POST" action="{{ route('checkout.invoice.email', $order) }}">
                @csrf
                <button type="submit" class="btn-secondary">Email invoice PDF</button>
            </form>
        </div>
        <a href="{{ route('shop.index') }}" class="mt-5 inline-block text-sm font-bold text-[#35a7ff]">Continue shopping</a>
    </div>
</section>
@endsection
