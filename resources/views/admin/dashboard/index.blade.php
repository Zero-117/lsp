@extends('layouts.admin')

{{-- Halaman dashboard admin yang merangkum statistik utama aplikasi. --}}
@section('content')
    <div class="space-y-8">
        <div>
            <h1 class="section-title">Dashboard Admin</h1>
            <p class="mt-2 text-slate-600">Pantau ringkasan user, maskapai, penerbangan, dan booking terbaru dari satu tempat.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="card-shell p-6">
                <div class="text-sm font-medium text-slate-500">Total Pengguna</div>
                <div class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['users'] }}</div>
                <div class="mt-1 text-xs text-emerald-600">Akun aktif di platform</div>
            </div>
            <div class="card-shell p-6">
                <div class="text-sm font-medium text-slate-500">Maskapai Aktif</div>
                <div class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['airlines'] }}</div>
                <div class="mt-1 text-xs text-blue-600">Mitra yang sedang berjalan</div>
            </div>
            <div class="card-shell p-6">
                <div class="text-sm font-medium text-slate-500">Penerbangan Tersedia</div>
                <div class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['flights'] }}</div>
                <div class="mt-1 text-xs text-sky-600">Jadwal aktif untuk pemesanan</div>
            </div>
            <div class="card-shell p-6">
                <div class="text-sm font-medium text-slate-500">Booking Pending</div>
                <div class="mt-3 text-3xl font-semibold text-slate-900">{{ $stats['pendingBookings'] }}</div>
                <div class="mt-1 text-xs text-amber-600">Menunggu persetujuan admin</div>
            </div>
        </div>

        <div class="card-shell overflow-hidden">
            <div class="flex flex-col gap-4 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold tracking-tight text-slate-900">Booking Terbaru</h2>
                    <p class="mt-1 text-sm text-slate-500">Pantau pesanan terakhir yang masuk ke sistem.</p>
                </div>
                <a href="{{ route('admin.bookings.index') }}" class="secondary-button">Lihat Semua</a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($recentBookings as $booking)
                    <div class="flex flex-col gap-4 px-6 py-5 lg:flex-row lg:items-center lg:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <div class="text-sm font-semibold text-slate-900">{{ $booking->booking_code }}</div>
                                <x-status-badge :value="$booking->status" />
                            </div>
                            <div class="mt-2 text-sm text-slate-700">
                                <span class="font-medium">{{ $booking->user->name }}</span>
                                <span class="text-slate-400">/</span>
                                <span>{{ $booking->flight->airline->name }}</span>
                                <span class="text-slate-400">/</span>
                                <span>{{ $booking->flight->flight_number }}</span>
                            </div>
                            <div class="mt-1 text-sm text-slate-500">{{ $booking->flight->origin }} - {{ $booking->flight->destination }}</div>
                        </div>
                        <div class="flex flex-col gap-2 text-sm lg:items-end">
                            <div class="font-semibold text-slate-900">Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</div>
                            <div class="text-slate-500">{{ $booking->created_at->format('d M Y, H:i') }}</div>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-10 text-sm text-slate-500">Belum ada booking terbaru.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
