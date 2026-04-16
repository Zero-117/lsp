{{-- Layout admin menjadi kerangka utama semua halaman panel admin. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head', ['title' => $title ?? 'Admin'])
</head>
<body>
    <div class="min-h-screen">
        <header class="sticky top-0 z-50 border-b border-slate-200 bg-white/80 backdrop-blur-xl">
            <div class="page-shell flex items-center justify-between py-4">
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-900 text-white shadow-[var(--shadow-soft)]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 19.5 21 12 2.5 4.5l3 7.5-3 7.5Z" />
                        </svg>
                    </a>
                    <div>
                        <div class="text-lg font-semibold tracking-tight text-slate-900">E-Tiketing</div>
                        <div class="text-xs text-slate-500">Admin Dashboard</div>
                    </div>
                </div>

                @include('partials.admin-nav')

                <div class="hidden items-center gap-3 md:flex">
                    <div class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-2 shadow-[var(--shadow-soft)]">
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-900 text-sm font-semibold text-white">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-slate-500">{{ \Illuminate\Support\Str::headline(auth()->user()->role) }}</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            <div class="border-t border-slate-100 bg-white md:hidden">
                <div class="page-shell flex flex-wrap gap-2 py-3">
                    <a href="{{ route('admin.dashboard') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-700">Dashboard</a>
                    <a href="{{ route('admin.users.index') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-700">User</a>
                    <a href="{{ route('admin.bookings.index') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-700">Booking</a>
                    <a href="{{ route('admin.airlines.index') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-700">Maskapai</a>
                    <a href="{{ route('admin.flights.index') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-700">Penerbangan</a>
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="mt-2 w-full rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700">Logout</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="page-shell space-y-8 py-8">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
