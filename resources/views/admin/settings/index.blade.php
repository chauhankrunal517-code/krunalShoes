@extends('admin.layout')
@section('title', 'Settings')
@section('page-heading', 'Settings')
@section('admin-content')

<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-black uppercase tracking-[0.2em] text-[#ff6b35]">Store configuration</p>
            <h2 class="mt-2 font-['Poppins'] text-2xl font-bold text-[#101b2d]">Store settings</h2>
            <p class="mt-1 text-sm text-slate-500">View your current store, checkout, and security settings.</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-3">
            <p class="px-1 text-xs font-bold uppercase tracking-wide text-slate-500">Appearance</p>
            <div class="mt-2 inline-flex rounded-lg bg-slate-100 p-1" role="group" aria-label="Admin appearance">
                <button type="button" class="admin-theme-choice rounded-md px-3 py-2 text-sm font-bold transition" data-admin-theme-option="light" aria-pressed="false">Light</button>
                <button type="button" class="admin-theme-choice rounded-md px-3 py-2 text-sm font-bold transition" data-admin-theme-option="dark" aria-pressed="false">Dark</button>
            </div>
            <p class="mt-1 px-1 text-xs text-slate-500">Saved in this browser</p>
        </div>
    </div>

    <div class="grid gap-5 xl:grid-cols-2">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.2em] text-[#ff6b35]">Store profile</p>
                    <h3 class="mt-2 text-lg font-black text-[#101b2d]">Store name and contact</h3>
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">Read only</span>
            </div>
            <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Store name</dt>
                    <dd class="mt-1 break-words font-bold text-[#101b2d]">{{ $settings['store_name'] }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Store URL</dt>
                    <dd class="mt-1 break-all font-semibold text-[#101b2d]">{{ $settings['store_url'] }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email sender</dt>
                    <dd class="mt-1 break-all font-semibold text-[#101b2d]">{{ $settings['contact_email'] ?: 'Not configured' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Contact phone</dt>
                    <dd class="mt-1 font-semibold text-[#101b2d]">{{ $settings['contact_phone'] ?: 'Not configured' }}</dd>
                </div>
            </dl>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <p class="text-xs font-black uppercase tracking-[0.2em] text-[#ff6b35]">Checkout</p>
            <h3 class="mt-2 text-lg font-black text-[#101b2d]">Currency and tax</h3>
            <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Currency</dt>
                    <dd class="mt-1 font-bold text-[#101b2d]">{{ $settings['currency_code'] }} ({{ $settings['currency_symbol'] }})</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tax</dt>
                    <dd class="mt-1 font-bold text-[#101b2d]">{{ $settings['tax_name'] }} · {{ number_format($settings['tax_rate'], 0) }}%</dd>
                </div>
            </dl>
            <p class="mt-5 rounded-xl bg-slate-50 p-4 text-sm leading-6 text-slate-600">Tax is calculated on the order subtotal after coupon discounts.</p>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <p class="text-xs font-black uppercase tracking-[0.2em] text-[#ff6b35]">Delivery</p>
            <h3 class="mt-2 text-lg font-black text-[#101b2d]">Shipping rules</h3>
            <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Standard delivery</dt>
                    <dd class="mt-1 font-bold text-[#101b2d]">₹{{ number_format($settings['shipping_fee'], 0) }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Free shipping from</dt>
                    <dd class="mt-1 font-bold text-[#101b2d]">₹{{ number_format($settings['free_shipping_threshold'], 0) }}</dd>
                </div>
            </dl>
            <p class="mt-5 rounded-xl bg-slate-50 p-4 text-sm leading-6 text-slate-600">Orders at or above the threshold receive free standard delivery.</p>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <p class="text-xs font-black uppercase tracking-[0.2em] text-[#ff6b35]">Protection</p>
            <h3 class="mt-2 text-lg font-black text-[#101b2d]">Security settings</h3>
            <dl class="mt-5 grid gap-4">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <dt class="text-sm text-slate-600">Admin access</dt>
                    <dd class="text-right text-sm font-bold text-[#101b2d]">Active administrator required</dd>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <dt class="text-sm text-slate-600">Minimum password length</dt>
                    <dd class="text-right text-sm font-bold text-[#101b2d]">8 characters</dd>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <dt class="text-sm text-slate-600">Password reset limit</dt>
                    <dd class="text-right text-sm font-bold text-[#101b2d]">6 requests per minute</dd>
                </div>
            </dl>
        </section>
    </div>
</div>
@endsection
