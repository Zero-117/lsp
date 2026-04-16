@extends('layouts.guest')

{{-- Halaman landing publik untuk memperkenalkan aplikasi dan menampilkan flight unggulan. --}}
@section('content')
    <div class="min-h-screen overflow-x-hidden bg-white">
        <header class="sticky top-0 z-50 border-b border-white/10 bg-white/80 backdrop-blur-xl">
            <div class="page-shell flex items-center justify-between py-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-900 text-white shadow-[var(--shadow-soft)]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 19.5 21 12 2.5 4.5l3 7.5-3 7.5Z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-lg font-semibold tracking-tight text-slate-900">E-Tiketing</div>
                        <div class="text-xs text-slate-500">Smart Flight E-Ticketing</div>
                    </div>
                </div>

                @include('partials.guest-nav')

                <div class="hidden items-center gap-3 md:flex">
                    <a href="{{ route('login') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-[var(--shadow-soft)] transition hover:bg-slate-800">
                        Daftar
                    </a>
                </div>
            </div>
        </header>

        <section class="hero-gradient relative isolate overflow-hidden text-white">
            <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1600&q=80')] bg-cover bg-center opacity-10"></div>
            <div class="page-shell relative grid gap-12 py-20 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
                <div>
                    <div class="inline-flex rounded-full border border-white/10 bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-blue-100 backdrop-blur">
                        Laravel
                    </div>
                    <h1 class="mt-6 max-w-3xl text-4xl font-semibold tracking-tight sm:text-5xl">
                        Booking penerbangan yang terasa rapi, cepat, dan benar-benar berjalan.
                    </h1>
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="#destinasi" class="inline-flex items-center justify-center rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-900 shadow-[var(--shadow-float)] transition hover:bg-slate-100">
                            Lihat Penerbangan
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full border border-white/20 bg-white/10 px-6 py-3 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/15">
                            Buat Akun
                        </a>
                    </div>

                    <div class="mt-10 grid gap-4 sm:grid-cols-3">
                        <div class="glass-shell p-4">
                            <div class="text-2xl font-semibold">{{ $stats['airlines'] }}</div>
                            <div class="mt-1 text-xs text-slate-300">Maskapai aktif</div>
                        </div>
                        <div class="glass-shell p-4">
                            <div class="text-2xl font-semibold">{{ $stats['flights'] }}</div>
                            <div class="mt-1 text-xs text-slate-300">Jadwal tersedia</div>
                        </div>
                        <div class="glass-shell p-4">
                            <div class="text-2xl font-semibold">{{ $stats['approvedBookings'] }}</div>
                            <div class="mt-1 text-xs text-slate-300">Booking disetujui</div>
                        </div>
                    </div>
                </div>

                <div class="space-y-4 rounded-[32px] border border-white/10 bg-white/95 p-6 text-slate-900 shadow-[var(--shadow-float)]">
                    <div class="rounded-2xl bg-slate-100 p-4">
                        <div class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Sorotan layanan</div>
                        <div class="mt-3 text-2xl font-semibold text-slate-900">E-Tiketing Flight Companion</div>
                        <p class="mt-2 text-sm leading-7 text-slate-600">
                            Landing ini disambungkan ke data penerbangan live dari database sehingga CTA dan daftar jadwal langsung terhubung ke alur login, register, dan dashboard.
                        </p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-slate-200 p-4">
                            <div class="text-sm font-semibold text-slate-900">Checkout Cepat</div>
                            <p class="mt-2 text-sm text-slate-500">Popup booking sederhana dengan validasi responsif.</p>
                        </div>
                        <div class="rounded-2xl border border-slate-200 p-4">
                            <div class="text-sm font-semibold text-slate-900">Review Admin</div>
                            <p class="mt-2 text-sm text-slate-500">Setiap booking masuk dengan status pending lalu bisa approve atau reject.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="fitur" class="bg-mist py-20">
            <div class="page-shell">
                <div class="text-center">
                    <div class="text-sm font-semibold uppercase tracking-[0.22em] text-blue-600">Fitur Utama</div>
                    <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                        Dirancang untuk alur booking yang tenang dan jelas.
                    </h2>
                </div>
                <div class="mt-12 grid gap-6 lg:grid-cols-3">
                    <div class="card-shell p-7">
                        <div class="text-lg font-semibold text-slate-900">Auth Laravel</div>
                        <p class="mt-3 text-sm leading-7 text-slate-600">Login, register, logout, dan redirect role admin atau user sudah terhubung ke session Laravel.</p>
                    </div>
                    <div class="card-shell p-7">
                        <div class="text-lg font-semibold text-slate-900">Admin CRUD</div>
                        <p class="mt-3 text-sm leading-7 text-slate-600">Kelola user, maskapai, penerbangan, dan review booking dalam panel yang rapi.</p>
                    </div>
                    <div class="card-shell p-7">
                        <div class="text-lg font-semibold text-slate-900">User Booking Flow</div>
                        <p class="mt-3 text-sm leading-7 text-slate-600">User dapat melihat daftar penerbangan, memilih class, mengisi kursi, lalu menyimpan booking.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="destinasi" class="py-20">
            <div class="page-shell">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <div class="text-sm font-semibold uppercase tracking-[0.22em] text-blue-600">Penerbangan</div>
                        <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Jadwal yang siap dipesan</h2>
                    </div>
                    <a href="{{ route('login') }}" class="secondary-button">Masuk untuk booking</a>
                </div>

                <div class="mt-8 grid gap-6 lg:grid-cols-3">
                    @foreach ($featuredFlights as $flight)
                        <div class="card-shell p-6">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <div class="text-sm font-medium text-slate-500">{{ $flight->airline->name }}</div>
                                    <div class="mt-2 text-2xl font-semibold text-slate-900">{{ $flight->flight_number }}</div>
                                </div>
                                <x-status-badge :value="$flight->status" />
                            </div>
                            <div class="mt-6 space-y-3 text-sm text-slate-600">
                                <div>
                                    <div class="font-semibold text-slate-900">Rute</div>
                                    <div class="mt-1">{{ $flight->origin }} → {{ $flight->destination }}</div>
                                </div>
                                <div>
                                    <div class="font-semibold text-slate-900">Jadwal</div>
                                    <div class="mt-1">{{ $flight->departure_date->format('d M Y') }} • {{ substr($flight->departure_time, 0, 5) }} WIB</div>
                                </div>
                                <div class="flex items-center justify-between">
                                <div>
                                    <div class="font-semibold text-slate-900">Kursi tersedia</div>
                                    <div class="mt-1">{{ $flight->available_seats }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="font-semibold text-slate-900">Harga</div>
                                        <div class="mt-1">Rp {{ number_format((float) $flight->price, 0, ',', '.') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
@endsection
