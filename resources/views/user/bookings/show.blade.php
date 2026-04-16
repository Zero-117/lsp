@extends('layouts.user')

{{-- Halaman detail satu booking milik user. --}}
@section('content')
    <div class="space-y-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="section-title">Detail Pesanan</h1>
                <p class="mt-2 text-slate-600">Informasi lengkap booking Anda beserta status review admin.</p>
            </div>
            <a href="{{ route('user.dashboard') }}#pesanan" class="secondary-button">Kembali ke Dashboard</a>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
            <div class="card-shell p-8">
                <div class="flex flex-col gap-4 border-b border-slate-100 pb-6 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <div class="text-sm font-medium text-slate-500">Kode Booking</div>
                        <div class="mt-2 text-3xl font-semibold text-slate-900">{{ $booking->booking_code }}</div>
                    </div>
                    <div class="flex gap-2">
                        <x-status-badge :value="$booking->payment_status" />
                        <x-status-badge :value="$booking->status" />
                    </div>
                </div>

                <div class="mt-6 grid gap-6 sm:grid-cols-2">
                    <div>
                        <div class="text-xs uppercase tracking-[0.18em] text-slate-400">Penumpang</div>
                        <div class="mt-2 text-lg font-semibold text-slate-900">{{ $booking->passenger_name }}</div>
                        <div class="mt-2 text-sm text-slate-600">{{ $booking->email }}</div>
                        <div class="mt-1 text-sm text-slate-600">{{ $booking->phone }}</div>
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-[0.18em] text-slate-400">Penerbangan</div>
                        <div class="mt-2 text-lg font-semibold text-slate-900">{{ $booking->flight->airline->name }}</div>
                        <div class="mt-2 text-sm text-slate-600">{{ $booking->flight->flight_number }}</div>
                        <div class="mt-1 text-sm text-slate-600">{{ $booking->flight->origin }} → {{ $booking->flight->destination }}</div>
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-[0.18em] text-slate-400">Jadwal</div>
                        <div class="mt-2 text-sm font-semibold text-slate-900">Berangkat</div>
                        <div class="mt-1 text-slate-600">{{ $booking->flight->departure_date->format('d M Y') }}</div>
                        <div class="mt-1 text-sm text-slate-600">{{ substr($booking->flight->departure_time, 0, 5) }} WIB</div>
                        <div class="mt-3 text-sm font-semibold text-slate-900">Tiba</div>
                        <div class="mt-1 text-slate-600">{{ $booking->flight->arrival_date->format('d M Y') }}</div>
                        <div class="mt-1 text-sm text-slate-600">{{ substr($booking->flight->arrival_time, 0, 5) }} WIB</div>
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-[0.18em] text-slate-400">Class & Kursi</div>
                        <div class="mt-2 text-lg font-semibold text-slate-900">{{ \Illuminate\Support\Str::headline($booking->class) }}</div>
                        <div class="mt-1 text-sm text-slate-600">Seat {{ $booking->seat_number }}</div>
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-[0.18em] text-slate-400">Metode Pembayaran</div>
                        <div class="mt-2 text-lg font-semibold text-slate-900">{{ \Illuminate\Support\Str::headline(str_replace('_', ' ', $booking->payment_method ?? '-')) }}</div>
                        <div class="mt-1 text-sm text-slate-600">{{ $booking->selectedPaymentOption()['label'] ?? '-' }}</div>
                        <div class="mt-1 text-sm text-slate-600">
                            {{ $booking->payment_destination_name ?? '-' }} • {{ $booking->payment_destination_number ?? '-' }}
                        </div>
                        <div class="mt-2 text-sm text-slate-600">Gunakan panel kanan untuk upload bukti pembayaran.</div>
                    </div>
                </div>
            </div>

            <div class="rounded-[28px] border border-slate-200 bg-mist p-6 shadow-[var(--shadow-soft)]">
                <div class="text-sm font-medium text-slate-500">Ringkasan Harga</div>
                <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="flex items-center justify-between text-sm text-slate-600">
                        <span>Harga Total</span>
                        <span class="font-semibold text-slate-900">Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="mt-4 flex items-center justify-between text-sm text-slate-600">
                        <span>Payment Status</span>
                        <x-status-badge :value="$booking->payment_status" />
                    </div>
                    <div class="mt-4 flex items-center justify-between text-sm text-slate-600">
                        <span>Booking Status</span>
                        <x-status-badge :value="$booking->status" />
                    </div>
                    <div class="mt-4 flex items-center justify-between text-sm text-slate-600">
                        <span>Tanggal Konfirmasi Admin</span>
                        <span class="font-medium text-slate-900">{{ optional($booking->paid_at)->format('d M Y H:i') ?? '-' }}</span>
                    </div>
                </div>

                <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="text-sm font-semibold text-slate-900">Bukti Pembayaran</div>

                    @if ($booking->payment_proof)
                        <a href="{{ $booking->paymentProofUrl() }}" target="_blank" rel="noreferrer" class="mt-4 block overflow-hidden rounded-2xl border border-slate-200">
                            <img src="{{ $booking->paymentProofUrl() }}" alt="Bukti pembayaran {{ $booking->booking_code }}" class="h-64 w-full object-cover">
                        </a>
                    @else
                        <div class="mt-4 rounded-2xl border border-dashed border-slate-300 px-4 py-8 text-center text-sm text-slate-500">
                            Belum ada foto bukti pembayaran yang diunggah.
                        </div>
                    @endif

                    @if ($booking->status === \App\Models\Booking::STATUS_PENDING && ! $booking->payment_proof)
                        <form method="POST" action="{{ route('user.bookings.payment-proof', $booking) }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                            @csrf
                            <label class="block">
                                <span class="mb-2 block text-sm font-medium text-slate-700">Upload Bukti Pembayaran</span>
                                <input type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.webp,image/*" class="form-field">
                            </label>
                            <p class="text-xs leading-6 text-slate-500">
                                Upload foto transfer, screenshot atau e-wallet, agar admin bisa memverifikasi pembayaran Anda.
                            </p>
                            <button type="submit" class="primary-button w-full justify-center">
                                Upload Bukti Pembayaran
                            </button>
                        </form>
                    @elseif ($booking->payment_proof)
                        <div class="mt-4 rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-4 text-sm text-emerald-900">
                            Bukti pembayaran sudah terkirim. Untuk menjaga kejelasan review admin, file ini tidak bisa diganti lagi.
                        </div>
                    @endif
                </div>

                <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="text-sm font-semibold text-slate-900">Catatan</div>
                    <p class="mt-3 text-sm leading-7 text-slate-600">
                        Booking baru selalu masuk dengan status <span class="font-semibold">pending</span>. Setelah Anda upload bukti pembayaran satu kali, admin bisa meninjau foto tersebut lalu melakukan approve atau reject.
                    </p>

                    @if ($booking->admin_note)
                        <div class="mt-4 rounded-2xl border border-slate-200 bg-mist px-4 py-3 text-sm text-slate-700">
                            <div class="font-semibold text-slate-900">Catatan Admin</div>
                            <div class="mt-2">{{ $booking->admin_note }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
