@extends('layouts.app')
@section('title', 'My Account')
@section('content')
<section class="container-shell py-8 sm:py-10">
    <div class="grid gap-6 lg:grid-cols-[240px_minmax(0,1fr)] xl:gap-8">
        @include('account.partials.nav')

        <div class="min-w-0">
            <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.2em] text-[#ff6b35]">Your account</p>
                    <h1 class="mt-2 text-3xl font-black tracking-tight text-[#101b2d] sm:text-4xl">
                        Welcome back, {{ $user->name }}
                    </h1>
                    <p class="mt-2 text-sm text-slate-500">Here’s your latest activity and account information.</p>
                </div>
                <a href="#personal-information" class="btn-secondary self-start sm:self-auto">Edit profile</a>
            </header>

            @if($errors->any())
                <div class="mt-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert">
                    <p class="font-bold">There was a problem saving your changes.</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Total orders</p>
                    <p class="mt-2 text-2xl font-black text-[#101b2d]">{{ $user->orders_count }}</p>
                </article>
                <a href="{{ route('account.wishlist') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-[#ff6b35]">
                    <p class="text-sm text-slate-500">Wishlist</p>
                    <p class="mt-2 text-2xl font-black text-[#101b2d]">{{ $user->wishlist_items_count }}</p>
                </a>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Total paid</p>
                    <p class="mt-2 text-2xl font-black text-[#101b2d]">₹{{ number_format($totalSpent, 0) }}</p>
                </article>
                <a href="{{ route('account.addresses') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-[#ff6b35]">
                    <p class="text-sm text-slate-500">Saved addresses</p>
                    <p class="mt-2 text-2xl font-black text-[#101b2d]">{{ $user->addresses_count }}</p>
                </a>
            </div>

            <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-black text-[#101b2d]">Recent orders</h2>
                        <p class="mt-1 text-sm text-slate-500">Track your latest purchases.</p>
                    </div>
                    <a href="{{ route('account.orders') }}" class="shrink-0 text-sm font-bold text-[#ff6b35] hover:text-[#e85d2a]">View all</a>
                </div>

                @if($recentOrders->isNotEmpty())
                    <div class="mt-5 overflow-x-auto">
                        <table class="w-full min-w-[620px] text-left text-sm">
                            <thead class="border-b border-slate-100 text-xs uppercase tracking-wide text-slate-400">
                                <tr>
                                    <th class="px-3 py-3 font-semibold">Order</th>
                                    <th class="px-3 py-3 font-semibold">Date</th>
                                    <th class="px-3 py-3 font-semibold">Payment</th>
                                    <th class="px-3 py-3 font-semibold">Status</th>
                                    <th class="px-3 py-3 text-right font-semibold">Total</th>
                                    <th class="px-3 py-3"><span class="sr-only">Details</span></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($recentOrders as $order)
                                    <tr>
                                        <td class="px-3 py-4 font-bold text-[#101b2d]">{{ $order->order_number }}</td>
                                        <td class="whitespace-nowrap px-3 py-4 text-slate-500">{{ $order->created_at->format('d M Y') }}</td>
                                        <td class="px-3 py-4 text-slate-500">{{ strtoupper($order->payment_method) }}</td>
                                        <td class="px-3 py-4">
                                            <span @class([
                                                'inline-flex rounded-full px-2.5 py-1 text-xs font-bold',
                                                'bg-emerald-50 text-emerald-700' => in_array($order->status, ['delivered', 'completed'], true),
                                                'bg-sky-50 text-sky-700' => in_array($order->status, ['confirmed', 'shipped'], true),
                                                'bg-amber-50 text-amber-700' => in_array($order->status, ['placed', 'processing'], true),
                                                'bg-rose-50 text-rose-700' => in_array($order->status, ['cancelled', 'refunded'], true),
                                                'bg-slate-100 text-slate-600' => ! in_array($order->status, ['delivered', 'completed', 'confirmed', 'shipped', 'placed', 'processing', 'cancelled', 'refunded'], true),
                                            ])>{{ ucfirst($order->status) }}</span>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-right font-bold text-[#101b2d]">₹{{ number_format($order->grand_total, 0) }}</td>
                                        <td class="px-3 py-4 text-right">
                                            <a href="{{ route('account.orders.show', $order) }}" class="font-bold text-[#ff6b35] hover:underline">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="mt-5 rounded-xl bg-slate-50 p-5 text-sm text-slate-600">
                        <p>You have no orders yet.</p>
                        <a href="{{ route('shop.index') }}" class="mt-3 inline-flex font-bold text-[#ff6b35] hover:underline">Find your next pair</a>
                    </div>
                @endif
            </section>

            <div class="mt-6 grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
                <section id="personal-information" class="scroll-mt-28 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-black text-[#101b2d]">Personal information</h2>
                            <p class="mt-1 text-sm text-slate-500">Keep your contact details up to date.</p>
                        </div>
                        <span class="rounded-lg bg-orange-50 px-3 py-1.5 text-xs font-bold text-[#ff6b35]">Account</span>
                    </div>

                    <form method="POST" action="{{ route('account.profile.update') }}" class="mt-5">
                        @csrf
                        @method('PUT')
                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="text-sm font-semibold text-slate-700">
                                Full name
                                <input class="form-input mt-2" name="name" value="{{ old('name', $user->name) }}" required>
                            </label>
                            <label class="text-sm font-semibold text-slate-700">
                                Phone
                                <input class="form-input mt-2" name="phone" value="{{ old('phone', $user->phone) }}">
                            </label>
                            <label class="text-sm font-semibold text-slate-700 sm:col-span-2">
                                Email
                                <input class="form-input mt-2 bg-slate-50 text-slate-500" value="{{ $user->email }}" disabled>
                            </label>
                        </div>
                        <button class="btn-primary mt-5" type="submit">Save changes</button>
                    </form>

                    <details @if($errors->has('current_password') || $errors->has('password')) open @endif class="mt-5 border-t border-slate-100 pt-4">
                        <summary class="cursor-pointer text-sm font-bold text-[#101b2d]">Change password</summary>
                        <form method="POST" action="{{ route('account.password.update') }}" class="mt-4">
                            @csrf
                            @method('PUT')
                            <div class="grid gap-4 sm:grid-cols-2">
                                <label class="text-sm font-semibold text-slate-700 sm:col-span-2">
                                    Current password
                                    <input type="password" class="form-input mt-2" name="current_password" required>
                                </label>
                                <label class="text-sm font-semibold text-slate-700">
                                    New password
                                    <input type="password" class="form-input mt-2" name="password" required>
                                </label>
                                <label class="text-sm font-semibold text-slate-700">
                                    Confirm new password
                                    <input type="password" class="form-input mt-2" name="password_confirmation" required>
                                </label>
                            </div>
                            <button class="btn-secondary mt-4" type="submit">Update password</button>
                        </form>
                    </details>
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-black text-[#101b2d]">Default shipping address</h2>
                            <p class="mt-1 text-sm text-slate-500">Where your next order will arrive.</p>
                        </div>
                        <a href="{{ route('account.addresses') }}" class="shrink-0 text-sm font-bold text-[#ff6b35] hover:underline">Manage</a>
                    </div>

                    @if($defaultAddress)
                        <div class="mt-5 rounded-xl bg-slate-50 p-4 text-sm leading-6 text-slate-600">
                            <p class="font-bold text-[#101b2d]">{{ $defaultAddress->full_name }}</p>
                            <p>{{ $defaultAddress->phone }}</p>
                            <p class="mt-2">{{ $defaultAddress->house }}, {{ $defaultAddress->street }}</p>
                            <p>{{ $defaultAddress->city }}, {{ $defaultAddress->state }} {{ $defaultAddress->pin_code }}</p>
                            <p>{{ $defaultAddress->country }}</p>
                            <span class="mt-3 inline-flex rounded-full bg-white px-3 py-1 text-xs font-bold text-slate-500">{{ $defaultAddress->label }}</span>
                        </div>
                    @else
                        <div class="mt-5 rounded-xl bg-slate-50 p-5 text-sm text-slate-600">
                            <p>You haven’t saved a shipping address yet.</p>
                            <a href="{{ route('account.addresses') }}" class="mt-3 inline-flex font-bold text-[#ff6b35] hover:underline">Add an address</a>
                        </div>
                    @endif
                </section>
            </div>

            <section class="mt-8">
                <div class="mb-5 flex items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.2em] text-[#ff6b35]">Picked for you</p>
                        <h2 class="mt-1 text-2xl font-black text-[#101b2d]">Recommended for you</h2>
                    </div>
                    <a href="{{ route('shop.index') }}" class="shrink-0 text-sm font-bold text-[#ff6b35] hover:underline">Shop all</a>
                </div>

                @if($recommendedProducts->isNotEmpty())
                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        @foreach($recommendedProducts as $product)
                            <div class="grid gap-2">
                                <x-product-card :product="$product" />
                                @if(in_array($product->id, $wishlistProductIds))
                                    <p class="rounded-xl bg-orange-50 px-4 py-3 text-center text-xs font-bold text-[#ff6b35]">Saved in your wishlist</p>
                                @else
                                    <form method="POST" action="{{ route('account.wishlist.toggle', $product->id) }}">
                                        @csrf
                                        <button class="w-full rounded-xl bg-[#101b2d] px-4 py-3 text-xs font-bold text-white transition hover:bg-[#ff6b35]" type="submit">Add to wishlist</button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-sm text-slate-500">
                        New recommendations will appear here as products are added to the shop.
                    </div>
                @endif
            </section>
        </div>
    </div>
</section>
@endsection
