@extends('layouts.app')
@section('title', 'Login')
@section('content')
<section class="container-shell py-16">
    <div class="mx-auto max-w-md rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
        <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#35a7ff]">Welcome back</p>
        <h1 class="mt-2 text-3xl font-black text-[#101b2d]">Login</h1>
        @if(session('status'))<p class="mt-5 rounded-xl bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('status') }}</p>@endif
        @if($errors->any())<p class="mt-5 rounded-xl bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</p>@endif
        <form method="POST" action="{{ route('login') }}" class="mt-6 grid gap-4">
            @csrf
            <label class="text-sm font-bold">Email<input type="email" name="email" value="{{ old('email') }}" class="form-input mt-2" required></label>
            <label class="text-sm font-bold">Password<input type="password" name="password" class="form-input mt-2" required></label>
            <a href="{{ route('password.request') }}" class="-mt-2 justify-self-end text-sm font-bold text-[#35a7ff]">Forgot password?</a>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1"> Remember me</label>
            <button type="submit" class="btn-primary w-full">Login</button>
        </form>
        <p class="mt-6 text-center text-sm text-slate-500">New customer? <a href="{{ route('register') }}" class="font-bold text-[#ff6b35]">Create account</a></p>
    </div>
</section>
@endsection
