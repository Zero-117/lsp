@extends('layouts.guest')

{{-- Halaman register untuk membuat akun user baru. --}}
@section('content')
    <div class="min-h-screen flex items-center justify-center p-6">
        <section class="w-full max-w-6xl overflow-hidden rounded-[32px] border border-slate-200 bg-white shadow-[var(--shadow-float)]">
            <div class="grid min-h-[720px] lg:grid-cols-[1fr_1fr]">
                <div class="relative hidden bg-slate-900 p-8 text-white lg:block">
                    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1540339832862-474599807836?auto=format&fit=crop&w=1200&q=80')] bg-cover bg-center opacity-20"></div>
                    <div class="absolute inset-0 bg-gradient-to-b from-sky-500/20 via-slate-950/50 to-slate-950/80"></div>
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
                                    <div class="text-xs text-slate-300">Create your travel profile</div>
                                </div>
                            </div>
                            <div class="mt-12 inline-flex rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-medium text-slate-100 backdrop-blur">
                                Mulai dari akun user
                            </div>
                            <h3 class="mt-6 text-3xl font-semibold leading-tight">
                                Daftar untuk memesan penerbangan langsung dari dashboard Anda.
                            </h3>
                            <p class="mt-4 max-w-sm text-sm leading-7 text-slate-300">
                                Setelah registrasi, Anda langsung masuk sebagai user dan bisa mulai melihat daftar penerbangan yang tersedia.
                            </p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur">
                            <div class="text-sm font-medium text-white">Yang Anda dapatkan</div>
                            <ul class="mt-4 space-y-3 text-sm text-slate-200">
                                <li>Riwayat booking tersusun otomatis</li>
                                <li>Form booking modal yang cepat</li>
                                <li>Detail pesanan dan status review admin</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="flex items-center p-6 sm:p-10" x-data="{ showPassword: false, showPasswordConfirmation: false }">
                    <div class="mx-auto w-full max-w-md">
                        @include('partials.flash')
                        <div class="mb-8">
                            <div class="text-sm font-semibold uppercase tracking-[0.18em] text-blue-600">Register</div>
                            <h3 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">Buat akun baru</h3>
                            <p class="mt-3 text-sm leading-7 text-slate-500">Isi data singkat di bawah ini untuk mulai booking penerbangan.</p>
                        </div>

                        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                            @csrf
                            <label class="block">
                                <span class="mb-2 block text-sm font-medium text-slate-700">Nama Lengkap</span>
                                <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama Anda" class="form-field">
                            </label>

                            <label class="block">
                                <span class="mb-2 block text-sm font-medium text-slate-700">Email</span>
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" class="form-field">
                            </label>

                            <label class="block">
                                <span class="mb-2 block text-sm font-medium text-slate-700">Password</span>
                                <div class="flex items-center rounded-2xl border border-slate-200 px-4 py-3 transition focus-within:border-slate-400">
                                    <input :type="showPassword ? 'text' : 'password'" name="password" placeholder="Buat password" class="w-full border-0 bg-transparent p-0 text-sm text-slate-900 outline-none">
                                    <button type="button" @click="showPassword = !showPassword" class="ml-3 text-xs font-medium text-slate-500 hover:text-slate-700" x-text="showPassword ? 'Sembunyikan' : 'Lihat'"></button>
                                </div>
                            </label>

                            <label class="block">
                                <span class="mb-2 block text-sm font-medium text-slate-700">Konfirmasi Password</span>
                                <div class="flex items-center rounded-2xl border border-slate-200 px-4 py-3 transition focus-within:border-slate-400">
                                    <input :type="showPasswordConfirmation ? 'text' : 'password'" name="password_confirmation" placeholder="Ulangi password" class="w-full border-0 bg-transparent p-0 text-sm text-slate-900 outline-none">
                                    <button type="button" @click="showPasswordConfirmation = !showPasswordConfirmation" class="ml-3 text-xs font-medium text-slate-500 hover:text-slate-700" x-text="showPasswordConfirmation ? 'Sembunyikan' : 'Lihat'"></button>
                                </div>
                            </label>

                            <button type="submit" class="w-full rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white shadow-[var(--shadow-soft)] transition hover:bg-slate-800">
                                Buat Akun
                            </button>
                        </form>

                        <p class="mt-6 text-sm text-slate-500">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700">Masuk di sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
