@extends('layouts.app')
@section('title', 'Reset Password')
@section('content')
<section class="container-shell py-16">
    <div class="mx-auto max-w-md rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
        <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#35a7ff]">Account recovery</p>
        <h1 class="mt-2 text-3xl font-black text-[#101b2d]">Choose a new password</h1>
        @if($errors->any())<p class="mt-5 rounded-xl bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</p>@endif
        <form method="POST" action="{{ route('password.update') }}" class="mt-6 grid gap-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <label class="text-sm font-bold">Email<input type="email" name="email" value="{{ old('email', $email) }}" class="form-input mt-2" autocomplete="email" required></label>
            <label class="text-sm font-bold">New password<input type="password" name="password" class="form-input mt-2" autocomplete="new-password" required></label>
            <label class="text-sm font-bold">Confirm new password<input type="password" name="password_confirmation" class="form-input mt-2" autocomplete="new-password" required></label>
            <button type="submit" class="btn-primary w-full">Reset password</button>
        </form>
    </div>
</section>
@endsection
