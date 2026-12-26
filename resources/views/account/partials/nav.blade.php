<aside class="h-fit overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-100 p-5 text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-orange-100 text-lg font-black text-[#ff6b35]">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <p class="mt-3 font-bold text-[#101b2d]">{{ auth()->user()->name }}</p>
        <p class="mt-1 break-all text-xs text-slate-500">{{ auth()->user()->email }}</p>
        <a href="{{ route('account.profile') }}" class="mt-3 inline-flex text-xs font-bold text-[#ff6b35] hover:underline">Edit profile</a>
    </div>

    <nav class="grid gap-1 p-3 text-sm font-bold">
        <a @class([
            'rounded-xl px-4 py-3 transition',
            'bg-orange-50 text-[#ff6b35]' => request()->routeIs('account.dashboard'),
            'text-slate-600 hover:bg-slate-50 hover:text-[#101b2d]' => ! request()->routeIs('account.dashboard'),
        ]) href="{{ route('account.dashboard') }}">Overview</a>
        <a @class([
            'rounded-xl px-4 py-3 transition',
            'bg-orange-50 text-[#ff6b35]' => request()->routeIs('account.orders*'),
            'text-slate-600 hover:bg-slate-50 hover:text-[#101b2d]' => ! request()->routeIs('account.orders*'),
        ]) href="{{ route('account.orders') }}">My orders</a>
        <a @class([
            'rounded-xl px-4 py-3 transition',
            'bg-orange-50 text-[#ff6b35]' => request()->routeIs('account.wishlist*'),
            'text-slate-600 hover:bg-slate-50 hover:text-[#101b2d]' => ! request()->routeIs('account.wishlist*'),
        ]) href="{{ route('account.wishlist') }}">Wishlist</a>
        <a @class([
            'rounded-xl px-4 py-3 transition',
            'bg-orange-50 text-[#ff6b35]' => request()->routeIs('account.addresses*'),
            'text-slate-600 hover:bg-slate-50 hover:text-[#101b2d]' => ! request()->routeIs('account.addresses*'),
        ]) href="{{ route('account.addresses') }}">Addresses</a>
        <a @class([
            'rounded-xl px-4 py-3 transition',
            'bg-orange-50 text-[#ff6b35]' => request()->routeIs('account.profile*'),
            'text-slate-600 hover:bg-slate-50 hover:text-[#101b2d]' => ! request()->routeIs('account.profile*'),
        ]) href="{{ route('account.profile') }}">Account settings</a>
        <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100 pt-2">
            @csrf
            <button class="w-full rounded-xl px-4 py-3 text-left text-rose-600 transition hover:bg-rose-50" type="submit">Log out</button>
        </form>
    </nav>
</aside>
