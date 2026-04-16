@extends('layouts.admin')

{{-- Halaman detail satu booking untuk admin. --}}
@section('content')
    <div class="space-y-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="section-title">Detail Booking</h1>
                <p class="mt-2 text-slate-600">Tinjau informasi lengkap penumpang, penerbangan, dan bukti pembayaran sebelum memberi keputusan.</p>
            </div>
            <a href="{{ route('admin.bookings.index') }}" class="secondary-button">Kembali ke Review Booking</a>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
            <div class="card-shell p-8">
                <div class="flex flex-col gap-4 border-b border-slate-100 pb-6 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <div class="text-sm font-medium text-slate-500">Kode Booking</div>
                        <div class="mt-2 text-3xl font-semibold text-slate-900">{{ $booking->booking_code }}</div>
                        <div class="mt-2 text-sm text-slate-500">Dibuat {{ $booking->created_at->format('d M Y H:i') }} WIB</div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <x-status-badge :value="$booking->payment_status" />
                        <x-status-badge :value="$booking->status" />
                    </div>
                </div>

                <div class="mt-6 grid gap-6 sm:grid-cols-2">
                    <div>
                        <div class="text-xs uppercase tracking-[0.18em] text-slate-400">Akun Pemesan</div>
                        <div class="mt-2 text-lg font-semibold text-slate-900">{{ $booking->user->name }}</div>
                        <div class="mt-2 text-sm text-slate-600">{{ $booking->user->email }}</div>
                    </div>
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
                        <div class="mt-1 text-sm text-slate-600">{{ $booking->flight->origin }} -> {{ $booking->flight->destination }}</div>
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
                        <div class="text-xs uppercase tracking-[0.18em] text-slate-400">Class dan Kursi</div>
                        <div class="mt-2 text-lg font-semibold text-slate-900">{{ \Illuminate\Support\Str::headline($booking->class) }}</div>
                        <div class="mt-1 text-sm text-slate-600">Seat {{ $booking->seat_number }}</div>
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-[0.18em] text-slate-400">Pembayaran</div>
                        <div class="mt-2 text-lg font-semibold text-slate-900">{{ \Illuminate\Support\Str::headline(str_replace('_', ' ', $booking->payment_method ?? '-')) }}</div>
                        <div class="mt-1 text-sm text-slate-600">{{ $booking->selectedPaymentOption()['label'] ?? '-' }}</div>
                        <div class="mt-1 text-sm text-slate-600">{{ $booking->payment_destination_name ?? '-' }}</div>
                        <div class="mt-1 text-sm text-slate-600">{{ $booking->payment_destination_number ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <div class="rounded-[28px] border border-slate-200 bg-mist p-6 shadow-[var(--shadow-soft)]">
                <div class="text-sm font-medium text-slate-500">Ringkasan Review</div>
                <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="flex items-center justify-between text-sm text-slate-600">
                        <span>Total Harga</span>
                        <span class="font-semibold text-slate-900">Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="mt-4 flex items-center justify-between text-sm text-slate-600">
                        <span>Status Pembayaran</span>
                        <x-status-badge :value="$booking->payment_status" />
                    </div>
                    <div class="mt-4 flex items-center justify-between text-sm text-slate-600">
                        <span>Status Booking</span>
                        <x-status-badge :value="$booking->status" />
                    </div>
                    <div class="mt-4 flex items-center justify-between text-sm text-slate-600">
                        <span>Tanggal Konfirmasi</span>
                        <span class="font-medium text-slate-900">{{ optional($booking->paid_at)->format('d M Y H:i') ?? '-' }}</span>
                    </div>
                </div>

                <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="flex items-center justify-between gap-4">
                        <div class="text-sm font-semibold text-slate-900">Bukti Pembayaran</div>
                        @if ($booking->payment_proof)
                            <a href="{{ $booking->paymentProofUrl() }}" target="_blank" rel="noreferrer" class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                                Buka Gambar
                            </a>
                        @endif
                    </div>

                    @if ($booking->payment_proof)
                        <a href="{{ $booking->paymentProofUrl() }}" target="_blank" rel="noreferrer" class="mt-4 block overflow-hidden rounded-2xl border border-slate-200">
                            <img src="{{ $booking->paymentProofUrl() }}" alt="Bukti pembayaran {{ $booking->booking_code }}" class="h-72 w-full object-cover">
                        </a>
                    @else
                        <div class="mt-4 rounded-2xl border border-dashed border-slate-300 px-4 py-8 text-center text-sm text-slate-500">
                            User belum mengunggah bukti pembayaran.
                        </div>
                    @endif
                </div>

                <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="text-sm font-semibold text-slate-900">Keputusan Admin</div>

                    @if ($booking->status === \App\Models\Booking::STATUS_PENDING)
                        <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="mt-4 space-y-4">
                            @csrf
                            @method('PATCH')
                            <label class="block">
                                <span class="mb-2 block text-sm font-medium text-slate-700">Catatan Admin</span>
                                <textarea name="admin_note" rows="4" class="form-field text-sm" placeholder="Contoh: bukti valid, nominal sesuai, atau mohon upload ulang foto yang lebih jelas.">{{ old('admin_note', $booking->admin_note) }}</textarea>
                            </label>
                            @if (blank($booking->payment_proof))
                                <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                                    Approve baru bisa dilakukan setelah user mengunggah bukti pembayaran.
                                </div>
                            @endif
                            <div class="flex flex-col gap-3 sm:flex-row">
                                <button type="submit" name="status" value="approved" @disabled(blank($booking->payment_proof)) @class([
                                    'flex-1 rounded-full px-4 py-3 text-sm font-semibold text-white transition',
                                    'bg-emerald-600 hover:bg-emerald-700' => filled($booking->payment_proof),
                                    'cursor-not-allowed bg-slate-300 text-slate-500' => blank($booking->payment_proof),
                                ])>
                                    Approve Booking
                                </button>
                                <button type="submit" name="status" value="rejected" class="flex-1 rounded-full bg-rose-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-rose-700">
                                    Reject Booking
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="mt-4 rounded-2xl border border-slate-200 bg-mist px-4 py-4 text-sm text-slate-700">
                            <div class="font-semibold text-slate-900">Booking sudah diproses</div>
                            <div class="mt-2">Keputusan akhir sudah disimpan. Anda masih bisa meninjau data booking dan bukti pembayaran dari halaman ini.</div>
                        </div>
                    @endif

                    @if ($booking->admin_note)
                        <div class="mt-4 rounded-2xl border border-slate-200 bg-mist px-4 py-4 text-sm text-slate-700">
                            <div class="font-semibold text-slate-900">Catatan Tersimpan</div>
                            <div class="mt-2">{{ $booking->admin_note }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
