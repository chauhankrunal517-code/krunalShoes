@extends('layouts.app')
@section('title','Wishlist')
@section('content')
<section class="container-shell py-12"><div class="grid gap-8 lg:grid-cols-[240px_1fr]">@include('account.partials.nav')<div><h1 class="text-3xl font-black text-[#101b2d]">My wishlist</h1><div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">@forelse($items as $item)<x-product-card :product="$item->product"/>@empty<p class="text-slate-500">No saved products.</p>@endforelse</div></div></div></section>
@endsection
