<aside class="h-fit rounded-2xl border border-slate-200 bg-white p-4">
    <nav class="grid gap-1 text-sm font-bold">
        <a class="rounded-lg px-4 py-3 hover:bg-slate-100" href="{{ route('account.dashboard') }}">Dashboard</a>
        <a class="rounded-lg px-4 py-3 hover:bg-slate-100" href="{{ route('account.profile') }}">Profile</a>
        <a class="rounded-lg px-4 py-3 hover:bg-slate-100" href="{{ route('account.addresses') }}">Addresses</a>
        <a class="rounded-lg px-4 py-3 hover:bg-slate-100" href="{{ route('account.orders') }}">My Orders</a>
        <a class="rounded-lg px-4 py-3 hover:bg-slate-100" href="{{ route('account.wishlist') }}">Wishlist</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="w-full rounded-lg px-4 py-3 text-left text-red-500 hover:bg-red-50" type="submit">Logout</button></form>
    </nav>
</aside>
