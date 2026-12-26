@extends('layouts.app')
@section('title', 'Create Account')
@section('content')
<section class="container-shell py-16">
    <div class="mx-auto max-w-lg rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
        <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#35a7ff]">Join Krunal Shoes</p>
        <h1 class="mt-2 text-3xl font-black text-[#101b2d]">Create account</h1>
        @if($errors->any())<div class="mt-5 rounded-xl bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('register') }}" class="mt-6 grid gap-4">
            @csrf
            <label class="text-sm font-bold">Full name<input name="name" value="{{ old('name') }}" class="form-input mt-2" required></label>
            <label class="text-sm font-bold">Email<input type="email" name="email" value="{{ old('email') }}" class="form-input mt-2" required></label>
            <label class="text-sm font-bold">Phone number<input name="phone" value="{{ old('phone') }}" class="form-input mt-2" required></label>
            <label class="text-sm font-bold">Password<input type="password" name="password" class="form-input mt-2" required></label>
            <label class="text-sm font-bold">Confirm password<input type="password" name="password_confirmation" class="form-input mt-2" required></label>
            <label class="flex items-start gap-2 text-sm"><input type="checkbox" name="terms" value="1" required class="mt-1"> I agree to the terms and conditions.</label>
            <button type="submit" class="btn-primary w-full">Create account</button>
        </form>
        <p class="mt-6 text-center text-sm text-slate-500">Already have an account? <a href="{{ route('login') }}" class="font-bold text-[#ff6b35]">Login</a></p>
    </div>
</section>
@endsection
