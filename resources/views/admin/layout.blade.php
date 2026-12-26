@extends('layouts.app')

@section('content')
    <section class="bg-slate-50">
        <div class="container-shell py-8">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#ff6b35]">Admin central</p>
                    <h1 class="mt-2 font-['Poppins'] text-3xl font-black text-[#101b2d]">@yield('page-heading', 'Admin')</h1>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" class="text-sm font-bold text-[#101b2d] hover:text-[#ff6b35]">View store</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-bold text-red-600 hover:bg-red-50">Logout</button>
                    </form>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-[240px_minmax(0,1fr)]">
                <aside class="h-fit rounded-xl border border-slate-200 bg-white p-3">
                    @include('admin.partials.nav')
                </aside>

                <main class="min-w-0">
                    @if ($errors->any())
                        <div role="alert" aria-live="assertive" class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                            <p class="font-bold">There was a problem saving your changes. Please correct the errors below.</p>
                            <ul class="mt-2 list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('admin-content')
                </main>
            </div>
        </div>
    </section>
@endsection
