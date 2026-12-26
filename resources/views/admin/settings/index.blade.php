@extends('admin.layout')
@section('title', 'Settings')
@section('page-heading', 'Settings')
@section('content')
<div>
    <h2 class="font-['Poppins'] text-2xl font-bold text-[#101b2d]">Store settings</h2>
    <p class="mt-1 text-sm text-slate-500">Application and invoice email configuration.</p>
</div>
<section class="mt-6 max-w-3xl rounded-xl border border-slate-200 bg-white p-6">
    <h3 class="font-bold text-[#101b2d]">Invoice email</h3>
    <p class="mt-2 text-sm text-slate-600">Mail transport: <strong>{{ config('mail.default') }}</strong></p>
    <p class="mt-3 text-sm leading-6 text-slate-500">Gmail delivery requires a Gmail address and a Google App Password. Set MAIL_MAILER=smtp, MAIL_HOST=smtp.gmail.com, MAIL_PORT=587, MAIL_SCHEME=tls, MAIL_USERNAME, MAIL_PASSWORD, and MAIL_FROM_ADDRESS in your local .env file, then clear the config cache. Never use your regular Google account password.</p>
    <p class="mt-3 text-sm text-slate-500">With the current <strong>log</strong> mail transport, messages are recorded in the application log and are not delivered to Gmail.</p>
</section>
@endsection
