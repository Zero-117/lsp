@extends('layouts.admin')

{{-- Halaman admin untuk review booking dan menentukan approve atau reject. --}}
@section('content')
    <div class="space-y-8">
        <div>
            <h1 class="section-title">Review Booking</h1>
            <p class="mt-2 text-slate-600">Lihat bukti pembayaran user lalu konfirmasi booking dengan approve atau reject.</p>
        </div>

        <div class="table-shell">
            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="text-xl font-semibold text-slate-900">Antrian Booking</h2>
                <p class="mt-1 text-sm text-slate-500">Saat admin approve atau reject, status pembayaran dan tanggal konfirmasi ikut diperbarui.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-left text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-medium">Kode</th>
                            <th class="px-6 py-4 font-medium">Penumpang</th>
                            <th class="px-6 py-4 font-medium">Penerbangan</th>
                            <th class="px-6 py-4 font-medium">Detail</th>
                            <th class="px-6 py-4 font-medium">Pembayaran</th>
                            <th class="px-6 py-4 font-medium">Bukti</th>
                            <th class="px-6 py-4 font-medium">Status</th>
                            <th class="px-6 py-4 font-medium text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($bookings as $booking)
                            <tr>
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $booking->booking_code }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-slate-900">{{ $booking->passenger_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $booking->email }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-slate-900">{{ $booking->flight->airline->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $booking->flight->flight_number }}</div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    <div>{{ $booking->flight->origin }} → {{ $booking->flight->destination }}</div>
                                    <div class="text-xs text-slate-500">{{ $booking->flight->departure_date->format('d M Y') }} • Seat {{ $booking->seat_number }}</div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    <div class="font-medium text-slate-900">{{ \Illuminate\Support\Str::headline(str_replace('_', ' ', $booking->payment_method ?? '-')) }}</div>
                                    <div class="mt-1 text-xs text-slate-500">{{ $booking->selectedPaymentOption()['label'] ?? '-' }}</div>
                                    <div class="mt-1 text-xs text-slate-500">{{ $booking->payment_destination_number ?? '-' }}</div>
                                    <div class="mt-1"><x-status-badge :value="$booking->payment_status" /></div>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($booking->payment_proof)
                                        <a href="{{ $booking->paymentProofUrl() }}" target="_blank" rel="noreferrer" class="block overflow-hidden rounded-2xl border border-slate-200">
                                            <img src="{{ $booking->paymentProofUrl() }}" alt="Bukti pembayaran {{ $booking->booking_code }}" class="h-20 w-28 object-cover">
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400">Belum upload</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4"><x-status-badge :value="$booking->status" /></td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-end">
                                        <div class="w-full max-w-xs space-y-3 text-right">
                                            <a href="{{ route('admin.bookings.show', $booking) }}" class="inline-flex rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                                                Lihat Detail
                                            </a>

                                            @if ($booking->status === \App\Models\Booking::STATUS_PENDING)
                                                <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="space-y-3">
                                                    @csrf
                                                    @method('PATCH')
                                                    <textarea name="admin_note" rows="3" class="form-field text-sm" placeholder="Catatan admin, misalnya valid, buram, atau perlu upload ulang."></textarea>
                                                    <div class="flex flex-col gap-2 sm:flex-row sm:justify-end">
                                                        <button type="submit" name="status" value="approved" @disabled(blank($booking->payment_proof)) @class([
                                                            'rounded-full px-4 py-2 text-xs font-semibold text-white transition',
                                                            'bg-emerald-600 hover:bg-emerald-700' => filled($booking->payment_proof),
                                                            'cursor-not-allowed bg-slate-300 text-slate-500' => blank($booking->payment_proof),
                                                        ])>
                                                            Approve
                                                        </button>
                                                        <button type="submit" name="status" value="rejected" class="rounded-full bg-rose-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-rose-700">
                                                            Reject
                                                        </button>
                                                    </div>
                                                    @if (blank($booking->payment_proof))
                                                        <div class="text-xs text-slate-400">Approve aktif setelah user upload bukti.</div>
                                                    @endif
                                                </form>
                                            @else
                                                <div class="text-xs text-slate-500">
                                                    <div>Sudah diproses</div>
                                                    @if ($booking->admin_note)
                                                        <div class="mt-2 rounded-2xl border border-slate-200 bg-mist px-3 py-2 text-left text-slate-600">
                                                            {{ $booking->admin_note }}
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-10 text-center text-slate-500">Belum ada booking masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-6 py-4">
                {{ $bookings->links() }}
            </div>
        </div>
    </div>
@endsection
