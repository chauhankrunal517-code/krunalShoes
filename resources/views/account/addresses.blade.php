@extends('layouts.app')
@section('title','Addresses')
@section('content')
<section class="container-shell py-12"><div class="grid gap-8 lg:grid-cols-[240px_1fr]">@include('account.partials.nav')
<div><h1 class="text-3xl font-black text-[#101b2d]">Saved addresses</h1>
<div class="mt-6 grid gap-4 sm:grid-cols-2">@forelse($addresses as $address)<article class="rounded-2xl border border-slate-200 bg-white p-5"><strong>{{ $address->label }}</strong><p class="mt-2 text-sm text-slate-600">{{ $address->full_name }}<br>{{ $address->house }}, {{ $address->street }}<br>{{ $address->city }}, {{ $address->state }} {{ $address->pin_code }}</p></article>@empty<p class="text-slate-500">No saved addresses.</p>@endforelse</div>
<form method="POST" action="{{ route('account.addresses.store') }}" class="mt-8 rounded-2xl border border-slate-200 bg-white p-6">@csrf<h2 class="text-xl font-black">Add address</h2><div class="mt-5 grid gap-4 sm:grid-cols-2">@foreach(['label','full_name','phone','house','street','city','state','pin_code','country'] as $field)<label class="text-sm font-bold">{{ str_replace('_',' ',ucfirst($field)) }}<input class="form-input mt-2" name="{{ $field }}" value="{{ $field==='country'?'India':'' }}" required></label>@endforeach</div><button class="btn-primary mt-5" type="submit">Save address</button></form>
</div></div></section>
@endsection
