@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<section class="container-shell py-12">
    <h1 class="text-4xl font-black text-[#101b2d]">Checkout</h1>
    @if($errors->any())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('checkout.store') }}" class="mt-8 grid gap-8 lg:grid-cols-[1fr_380px]">
        @csrf
        <div class="grid gap-6">
            <section class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-xl font-black text-[#101b2d]">Contact information</h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <label class="text-sm font-bold">Full name<input class="form-input mt-2" name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" required></label>
                    <label class="text-sm font-bold">Email<input type="email" class="form-input mt-2" name="email" value="{{ old('email', auth()->user()->email) }}" required></label>
                    <label class="text-sm font-bold sm:col-span-2">Mobile number<input class="form-input mt-2" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required></label>
                </div>
            </section>
            <section class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-xl font-black text-[#101b2d]">Delivery address</h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <label class="text-sm font-bold sm:col-span-2">House / Flat<input class="form-input mt-2" name="house" required></label>
                    <label class="text-sm font-bold sm:col-span-2">Street<input class="form-input mt-2" name="street" required></label>
                    <label class="text-sm font-bold">City<input class="form-input mt-2" name="city" required></label>
                    <label class="text-sm font-bold">State<input class="form-input mt-2" name="state" required></label>
                    <label class="text-sm font-bold">PIN code<input class="form-input mt-2" name="pin_code" required></label>
                    <label class="text-sm font-bold">Country<input class="form-input mt-2" name="country" value="India" required></label>
                </div>
            </section>
            <section class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-xl font-black text-[#101b2d]">Payment method</h2>
                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    @foreach(['cod'=>'Cash on Delivery','upi'=>'UPI (payment pending)','card'=>'Debit / Credit Card (payment pending)','netbanking'=>'Net Banking (payment pending)','test'=>'Test Payment Gateway (simulated)'] as $value=>$label)
                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-4 text-sm font-semibold">
                            <input type="radio" name="payment_method" value="{{ $value }}" @checked(old('payment_method', 'cod') === $value)>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </section>
        </div>
        <aside class="h-fit rounded-2xl bg-[#101b2d] p-6 text-white">
            <h2 class="text-xl font-black">Order summary</h2>
            <div class="mt-5 grid gap-3">
                @foreach($items as $item)
                    <div class="flex justify-between gap-4 text-sm">
                        <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                        <strong>₹{{ number_format($item->product->selling_price * $item->quantity, 0) }}</strong>
                    </div>
                @endforeach
            </div>
            <label class="mt-5 block text-sm font-bold">Coupon code
                <div class="mt-2 flex gap-2">
                    <input class="form-input text-[#101b2d]" name="coupon_code" placeholder="WELCOME10">
                </div>
            </label>
            <div class="mt-5 grid gap-3 border-t border-white/10 pt-5 text-sm">
                <div class="flex justify-between"><span>Subtotal</span><strong>₹{{ number_format($subtotal, 2) }}</strong></div>
                <div class="flex justify-between"><span>GST</span><strong>₹{{ number_format($gst, 2) }}</strong></div>
                <div class="flex justify-between"><span>Delivery</span><strong>{{ $delivery === 0 ? 'FREE' : '₹'.number_format($delivery, 2) }}</strong></div>
                <div class="flex justify-between border-t border-white/10 pt-4 text-lg"><strong>Total</strong><strong>₹{{ number_format($subtotal + $gst + $delivery, 2) }}</strong></div>
            </div>
            <button type="submit" class="mt-6 w-full rounded-xl bg-[#ff6b35] px-5 py-3 text-sm font-bold">Place order</button>
        </aside>
    </form>
</section>
@endsection
