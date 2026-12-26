@extends('layouts.app')
@section('title','Profile')
@section('content')
<section class="container-shell py-12">
    <div class="grid gap-8 lg:grid-cols-[240px_1fr]">@include('account.partials.nav')
        <div class="grid gap-6">
            <form method="POST" action="{{ route('account.profile.update') }}" class="rounded-2xl border border-slate-200 bg-white p-6">@csrf @method('PUT')
                <h1 class="text-2xl font-black text-[#101b2d]">Personal information</h1>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <label class="text-sm font-bold">Full name<input class="form-input mt-2" name="name" value="{{ $user->name }}" required></label>
                    <label class="text-sm font-bold">Phone<input class="form-input mt-2" name="phone" value="{{ $user->phone }}"></label>
                    <label class="text-sm font-bold sm:col-span-2">Email<input class="form-input mt-2" value="{{ $user->email }}" disabled></label>
                </div>
                <button class="btn-primary mt-5" type="submit">Save changes</button>
            </form>
            <form method="POST" action="{{ route('account.password.update') }}" class="rounded-2xl border border-slate-200 bg-white p-6">@csrf @method('PUT')
                <h2 class="text-xl font-black text-[#101b2d]">Change password</h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-3">
                    <label class="text-sm font-bold">Current<input type="password" class="form-input mt-2" name="current_password" required></label>
                    <label class="text-sm font-bold">New<input type="password" class="form-input mt-2" name="password" required></label>
                    <label class="text-sm font-bold">Confirm<input type="password" class="form-input mt-2" name="password_confirmation" required></label>
                </div>
                <button class="btn-primary mt-5" type="submit">Update password</button>
            </form>
        </div>
    </div>
</section>
@endsection
