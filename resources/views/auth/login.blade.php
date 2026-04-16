@extends('layouts.guest')

{{-- Halaman login untuk user atau admin yang sudah punya akun. --}}
@section('content')
    <div class="min-h-screen flex items-center justify-center p-6">
        <section class="w-full max-w-6xl overflow-hidden rounded-[32px] border border-slate-200 bg-white shadow-[var(--shadow-float)]">
            <div class="grid min-h-[720px] lg:grid-cols-[0.95fr_1.05fr]">
                <div class="relative hidden bg-slate-900 p-8 text-white lg:block">
                    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1200&q=80')] bg-cover bg-center opacity-20"></div>
                    <div class="absolute inset-0 bg-gradient-to-b from-blue-500/20 via-slate-950/50 to-slate-950/80"></div>
                    <div class="relative flex h-full flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-slate-900 shadow-[var(--shadow-soft)]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 19.5 21 12 2.5 4.5l3 7.5-3 7.5Z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-lg font-semibold">E-Tiketing</div>
                                    <div class="text-xs text-slate-300">Welcome back aboard</div>
                                </div>
                            </div>
                            <div class="mt-12 inline-flex rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-medium text-slate-100 backdrop-blur">
                                Akses cepat ke tiket dan perjalanan Anda
                            </div>
                            <h3 class="mt-6 text-3xl font-semibold leading-tight">
                                Masuk untuk melanjutkan perjalanan yang sudah Anda rencanakan.
                            </h3>
                            <p class="mt-4 max-w-sm text-sm leading-7 text-slate-300">
                                Kelola booking, lihat detail pesanan, dan pantau status approval admin dalam satu dashboard.
                            </p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur">
                            <div class="text-sm font-medium text-white">Akun demo</div>
                            <div class="mt-4 space-y-2 text-sm text-slate-200">
                                <div><span class="font-semibold">Admin:</span> admin@gmail.com / password</div>
                                <div><span class="font-semibold">User:</span> user@gmail.com / password</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center p-6 sm:p-10" x-data="{ showPassword: false }">
                    <div class="mx-auto w-full max-w-md">
                        @include('partials.flash')
                        <div class="mb-8">
                            <div class="text-sm font-semibold uppercase tracking-[0.18em] text-blue-600">Login</div>
                            <h3 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">Selamat datang kembali</h3>
                            <p class="mt-3 text-sm leading-7 text-slate-500">
                                Masuk ke akun Anda untuk mengakses pemesanan, promo eksklusif, dan detail perjalanan.
                            </p>
                        </div>

                        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                            @csrf
                            <label class="block">
                                <span class="mb-2 block text-sm font-medium text-slate-700">Email</span>
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" class="form-field">
                            </label>

                            <label class="block">
                                <div class="mb-2 flex items-center justify-between">
                                    <span class="text-sm font-medium text-slate-700">Password</span>
                                </div>
                                <div class="flex items-center rounded-2xl border border-slate-200 px-4 py-3 transition focus-within:border-slate-400">
                                    <input :type="showPassword ? 'text' : 'password'" name="password" placeholder="Masukkan password" class="w-full border-0 bg-transparent p-0 text-sm text-slate-900 outline-none">
                                    <button type="button" @click="showPassword = !showPassword" class="ml-3 text-xs font-medium text-slate-500 hover:text-slate-700" x-text="showPassword ? 'Sembunyikan' : 'Lihat'"></button>
                                </div>
                            </label>

                            <label class="flex items-center gap-2 text-sm text-slate-600">
                                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300" @checked(old('remember'))>
                                <span>Ingat saya</span>
                            </label>

                            <button type="submit" class="w-full rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white shadow-[var(--shadow-soft)] transition hover:bg-slate-800">
                                Masuk
                            </button>
                        </form>

                        <div class="my-6 flex items-center gap-4">
                            <div class="h-px flex-1 bg-slate-200"></div>
                            <div class="text-xs font-medium uppercase tracking-[0.18em] text-slate-400">atau</div>
                            <div class="h-px flex-1 bg-slate-200"></div>
                        </div>

                        <p class="text-sm text-slate-500">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700">Daftar sekarang</a>
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
