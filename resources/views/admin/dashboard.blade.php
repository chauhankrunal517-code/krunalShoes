
@extends('admin.layout')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('admin-content')

<div>
    <h2 class="font-['Poppins'] text-2xl font-bold text-[#101b2d]">
        Store overview
    </h2>
    <p class="mt-1 text-sm text-slate-500">
        Here is what is happening with your store today.
    </p>
</div>

{{-- Dashboard Statistics --}}
<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">

    @foreach([
        ['Revenue', '₹'.number_format($stats['revenue'], 0), 'bg-orange-50 text-[#ff6b35]'],
        ['Orders', number_format($stats['orders']), 'bg-sky-50 text-sky-600'],
        ['Customers', number_format($stats['customers']), 'bg-violet-50 text-violet-600'],
        ['Products', number_format($stats['products']), 'bg-emerald-50 text-emerald-600'],
        ['Low stock', number_format($stats['low_stock']), 'bg-red-50 text-red-600'],
    ] as [$label, $value, $color])

        <article class="rounded-xl border border-slate-200 bg-white p-5">

            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-slate-500">
                    {{ $label }}
                </p>

                <span class="flex h-8 w-8 items-center justify-center rounded-lg {{ $color }}">
                    ↗
                </span>
            </div>

            <p class="mt-4 text-2xl font-black text-[#101b2d]">
                {{ $value }}
            </p>

        </article>

    @endforeach

</div>


{{-- Recent Orders --}}
<section class="mt-8 rounded-xl border border-slate-200 bg-white">

    <div class="flex items-center justify-between border-b border-slate-100 p-5">

        <div>
            <h3 class="font-bold text-[#101b2d]">
                Recent orders
            </h3>

            <p class="mt-1 text-xs text-slate-500">
                Latest customer purchases
            </p>
        </div>

        <a href="{{ route('admin.orders') }}"
           class="text-xs font-bold text-[#ff6b35]">
            All orders →
        </a>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full min-w-[650px] text-left text-sm">

            <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-500">

                <tr>
                    <th class="p-4">Order</th>
                    <th class="p-4">Customer</th>
                    <th class="p-4">Date</th>
                    <th class="p-4">Payment</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-right">Total</th>
                </tr>

            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse($recentOrders as $order)

                    <tr>

                        <td class="p-4 font-bold">
                            {{ $order->order_number }}
                        </td>

                        <td class="p-4">
                            {{ $order->customer_name }}
                        </td>

                        <td class="p-4 text-slate-500">
                            {{ $order->created_at->format('d M Y') }}
                        </td>

                        <td class="p-4">
                            {{ ucfirst($order->payment_status) }}
                        </td>

                        <td class="p-4">
                            <span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-semibold">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>

                        <td class="p-4 text-right font-bold">
                            ₹{{ number_format($order->grand_total, 2) }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="p-10 text-center text-sm text-slate-500">
                            Orders will appear here when customers check out.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</section>


{{-- Product Image Upload Form --}}
<section class="mt-8 rounded-xl border border-slate-200 bg-white p-6">

    <div class="mb-5">
        <h3 class="text-lg font-bold text-[#101b2d]">
            Add Product Image
        </h3>

        <p class="mt-1 text-sm text-slate-500">
            Upload a JPG, PNG or WebP product image.
        </p>
    </div>

    <form action="{{ route('admin.products.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-5">

        @csrf

        {{-- Product Image --}}
        <div>

            <label for="image"
                   class="mb-2 block text-sm font-semibold text-slate-700">
                Product Image
            </label>

            <input
                type="file"
                name="image"
                id="image"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                class="block w-full rounded-lg border border-slate-300 bg-white p-3 text-sm text-slate-700"
                required
            >

            @error('image')
                <p class="mt-2 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror

            <p class="mt-2 text-xs text-slate-500">
                Maximum file size: 32 MB.
            </p>

        </div>

        {{-- Submit Button --}}
        <button
            type="submit"
            class="rounded-lg bg-[#ff6b35] px-6 py-3 text-sm font-bold text-white transition hover:bg-orange-600">

            Add Product

        </button>

    </form>

</section>

@endsection
