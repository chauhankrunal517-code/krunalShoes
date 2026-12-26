@extends('layouts.app')
@section('title','Contact')
@section('content')
<section class="container-shell py-16">
    <div class="mx-auto max-w-2xl rounded-3xl border border-slate-200 bg-white p-8">
        <h1 class="text-4xl font-black text-[#101b2d]">Contact us</h1>
        <form method="POST" action="{{ route('contact.submit') }}" class="mt-6 grid gap-4">
            @csrf
            <label class="text-sm font-bold">Name<input name="name" class="form-input mt-2" required></label>
            <label class="text-sm font-bold">Email<input type="email" name="email" class="form-input mt-2" required></label>
            <label class="text-sm font-bold">Message<textarea name="message" rows="5" class="form-input mt-2" required></textarea></label>
            <button class="btn-primary" type="submit">Send message</button>
        </form>
    </div>
</section>
@endsection
