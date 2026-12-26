@props(['product'])
<article class="group overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
    <a href="{{ route('shop.show', $product) }}" class="relative block aspect-[4/3] overflow-hidden bg-[#f4f6f8]">
        <img src="{{ $product->image ? (str_starts_with($product->image, 'images/') ? asset($product->image) : asset('storage/'.$product->image)) : asset('images/shoe-placeholder.svg') }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @if($product->discount_percentage > 0)
            <span class="absolute left-3 top-3 rounded-full bg-[#ff6b35] px-3 py-1 text-xs font-bold text-white">{{ $product->discount_percentage }}% OFF</span>
        @endif
    </a>
    <div class="p-5">
        <p class="text-xs font-bold uppercase tracking-wider text-[#35a7ff]">{{ $product->brand }}</p>
        <h3 class="mt-1 truncate text-lg font-bold text-[#101b2d]">{{ $product->name }}</h3>
        <div class="mt-3 flex items-center justify-between">
            <div>
                <span class="font-black text-[#101b2d]">₹{{ number_format($product->selling_price, 0) }}</span>
            </div>
            <a href="{{ route('shop.show', $product) }}" class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-bold text-[#101b2d] transition group-hover:bg-[#101b2d] group-hover:text-white">View</a>
        </div>
    </div>
</article>
