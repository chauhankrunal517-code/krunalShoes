@extends('admin.layout')
@section('title', 'Customers')
@section('page-heading', 'Customers')
@section('admin-content')
<div>
    <h2 class="font-['Poppins'] text-2xl font-bold text-[#101b2d]">Customers</h2>
    <p class="mt-1 text-sm text-slate-500">Registered customer accounts.</p>
</div>
<div class="mt-6 overflow-x-auto rounded-xl border border-slate-200 bg-white">
    <table class="w-full min-w-[650px] text-left text-sm">
        <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-500"><tr><th class="p-4">Customer</th><th class="p-4">Email</th><th class="p-4">Phone</th><th class="p-4">Orders</th><th class="p-4">Joined</th><th class="p-4">Status</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($customers as $customer)
                <tr><td class="p-4 font-semibold">{{ $customer->name }}</td><td class="p-4">{{ $customer->email }}</td><td class="p-4">{{ $customer->phone ?: '—' }}</td><td class="p-4">{{ $customer->orders_count }}</td><td class="p-4 text-slate-500">{{ $customer->created_at->format('d M Y') }}</td><td class="p-4">{{ $customer->is_active ? 'Active' : 'Inactive' }}</td></tr>
            @empty
                <tr><td colspan="6" class="p-10 text-center text-slate-500">No customers yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $customers->links() }}</div>
@endsection
