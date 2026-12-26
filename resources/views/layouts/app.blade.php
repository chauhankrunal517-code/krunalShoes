<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Krunal Shoes') - Step Up Your Style</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body @if(request()->routeIs('admin.*')) class="admin-shell" data-admin-shell data-admin-theme="light" @endif>
    <header class="sticky top-0 z-50 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="container-shell flex h-20 items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="font-['Poppins'] text-xl font-black tracking-tight text-[#101b2d] sm:text-2xl">
                KRUNAL<span class="text-[#ff6b35]">SHOES</span>
            </a>
            <nav class="hidden items-center gap-7 text-sm font-bold lg:flex">
                <a href="{{ route('home') }}" class="hover:text-[#ff6b35]">Home</a>
                <a href="{{ route('shop.index') }}" class="hover:text-[#ff6b35]">Shop</a>
                <a href="{{ route('shop.index', ['gender' => 'men']) }}" class="hover:text-[#ff6b35]">Men</a>
                <a href="{{ route('shop.index', ['gender' => 'women']) }}" class="hover:text-[#ff6b35]">Women</a>
                <a href="{{ route('shop.index', ['gender' => 'kids']) }}" class="hover:text-[#ff6b35]">Kids</a>
                <a href="{{ route('about') }}" class="hover:text-[#ff6b35]">About</a>
            </nav>
            <div class="flex items-center gap-2">
                <form action="{{ route('shop.index') }}" method="GET" class="hidden md:block">
                    <input class="w-44 rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-[#35a7ff]" name="q" value="{{ request('q') }}" placeholder="Search shoes">
                </form>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn-primary px-4 py-2.5">Admin Panel</a>
                    @else
                        <a href="{{ route('account.dashboard') }}" class="rounded-xl p-2.5 text-[#101b2d] hover:bg-slate-100" title="Account">Account</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="rounded-xl p-2.5 text-sm font-bold hover:bg-slate-100">Login</a>
                @endauth
                <a href="{{ route('cart.index') }}" class="relative rounded-xl p-2.5 text-[#101b2d] hover:bg-slate-100" title="Cart">
                    Cart
                </a>
            </div>
        </div>
        <div class="border-t border-slate-100 lg:hidden">
            <nav class="container-shell flex gap-6 overflow-x-auto py-3 text-xs font-bold whitespace-nowrap">
                <a href="{{ route('shop.index') }}">Shop all</a>
                <a href="{{ route('shop.index', ['gender' => 'men']) }}">Men</a>
                <a href="{{ route('shop.index', ['gender' => 'women']) }}">Women</a>
                <a href="{{ route('shop.index', ['gender' => 'kids']) }}">Kids</a>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('contact') }}">Contact</a>
            </nav>
        </div>
    </header>

    @if(session('success'))
        <div class="container-shell pt-4">
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <main>@yield('content')</main>

    <footer class="mt-20 bg-[#101b2d] text-white">
        <div class="container-shell grid gap-10 py-14 md:grid-cols-4">
            <div>
                <p class="text-2xl font-black">KRUNAL<span class="text-[#ff6b35]">SHOES</span></p>
                <p class="mt-4 max-w-xs text-sm leading-6 text-slate-300">Premium footwear for every step, from everyday comfort to standout style.</p>
            </div>
            <div>
                <p class="font-bold">Shop</p>
                <div class="mt-4 grid gap-3 text-sm text-slate-300">
                    <a href="{{ route('shop.index', ['gender' => 'men']) }}">Men</a>
                    <a href="{{ route('shop.index', ['gender' => 'women']) }}">Women</a>
                    <a href="{{ route('shop.index', ['gender' => 'kids']) }}">Kids</a>
                </div>
            </div>
            <div>
                <p class="font-bold">Customer Care</p>
                <div class="mt-4 grid gap-3 text-sm text-slate-300">
                    <a href="{{ route('shipping') }}">Shipping</a>
                    <a href="{{ route('returns') }}">Returns</a>
                    <a href="{{ route('faq') }}">FAQ</a>
                    <a href="{{ route('contact') }}">Contact</a>
                </div>
            </div>
            <div>
                <p class="font-bold">Legal</p>
                <div class="mt-4 grid gap-3 text-sm text-slate-300">
                    <a href="{{ route('privacy') }}">Privacy Policy</a>
                    <a href="{{ route('terms') }}">Terms</a>
                </div>
            </div>
        </div>
        <div class="border-t border-white/10 py-5 text-center text-xs text-slate-400">
            © {{ date('Y') }} Krunal Shoes. All rights reserved.
        </div>
    </footer>
</body>
</html>
