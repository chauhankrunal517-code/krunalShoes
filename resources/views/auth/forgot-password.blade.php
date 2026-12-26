@extends('layouts.app')
@section('title', 'Forgot Password')
@section('content')
<section class="container-shell py-16">
    <div class="mx-auto max-w-md rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
        <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#35a7ff]">Account recovery</p>
        <h1 class="mt-2 text-3xl font-black text-[#101b2d]">Forgot password?</h1>
        <p class="mt-3 text-sm leading-6 text-slate-600">Enter your account email and we’ll send a link to reset your password.</p>
        @if(session('status'))<p class="mt-5 rounded-xl bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('status') }}</p>@endif
        @if($errors->any())<p class="mt-5 rounded-xl bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</p>@endif
        <form method="POST" action="{{ route('password.email') }}" class="mt-6 grid gap-4">
            @csrf
            <label class="text-sm font-bold">Email<input type="email" name="email" value="{{ old('email') }}" class="form-input mt-2" autocomplete="email" required autofocus></label>
            <button type="submit" class="btn-primary w-full">Send reset link</button>
        </form>
        <p class="mt-6 text-center text-sm text-slate-500"><a href="{{ route('login') }}" class="font-bold text-[#ff6b35]">Back to login</a></p>
    </div>
</section>
@endsection
