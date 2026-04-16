@extends('layouts.admin')

{{-- Halaman admin untuk CRUD data penerbangan dan kapasitas kursinya. --}}
@php
    $editing = filled($editableFlight);
@endphp

@section('content')
    <div x-data="{ modalOpen: {{ $editing || $errors->any() ? 'true' : 'false' }} }" class="space-y-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="section-title">Kelola Penerbangan</h1>
                <p class="mt-2 text-slate-600">Atur jadwal, total kursi tersedia, harga dasar, dan status penerbangan yang muncul ke user.</p>
            </div>
            <button type="button" @click="modalOpen = true" class="primary-button">Tambah Penerbangan</button>
        </div>

        <div class="table-shell">
            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="text-xl font-semibold text-slate-900">Daftar Penerbangan</h2>
                <p class="mt-1 text-sm text-slate-500">Hanya status available yang tampil di dashboard user.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-left text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-medium">Flight</th>
                            <th class="px-6 py-4 font-medium">Rute</th>
                            <th class="px-6 py-4 font-medium">Jadwal</th>
                            <th class="px-6 py-4 font-medium">Kursi</th>
                            <th class="px-6 py-4 font-medium">Harga</th>
                            <th class="px-6 py-4 font-medium">Status</th>
                            <th class="px-6 py-4 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($flights as $flight)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-900">{{ $flight->flight_number }}</div>
                                    <div class="text-xs text-slate-500">{{ $flight->airline->name }}</div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $flight->origin }} -> {{ $flight->destination }}</td>
                                <td class="px-6 py-4 text-slate-600">
                                    <div>Berangkat: {{ $flight->departure_date->format('d M Y') }} | {{ substr($flight->departure_time, 0, 5) }}</div>
                                    <div class="text-xs text-slate-500">
                                        Tiba: {{ optional($flight->arrival_date)->format('d M Y') ?? '-' }} | {{ $flight->arrival_time ? substr($flight->arrival_time, 0, 5) : '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    <div>Total: {{ $flight->available_seats }}</div>
                                    <div class="text-xs text-slate-500">Sisa: {{ $flight->seatsRemaining() }}</div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">Rp {{ number_format((float) $flight->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4"><x-status-badge :value="$flight->status" /></td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('admin.flights.edit', $flight) }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Edit</a>
                                        <form method="POST" action="{{ route('admin.flights.destroy', $flight) }}" onsubmit="return confirm('Hapus penerbangan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm font-medium text-rose-600 hover:text-rose-700">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-slate-500">Belum ada data penerbangan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $flights->links() }}
            </div>
        </div>

        <div
            x-show="modalOpen"
            x-transition
            x-cloak
            class="modal-backdrop"
        >
            <div class="modal-shell">
                <div @click.outside="modalOpen = false" class="modal-panel max-w-3xl">
                    <div class="modal-body">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="text-sm font-semibold uppercase tracking-[0.18em] text-blue-600">
                                    {{ $editing ? 'Edit Penerbangan' : 'Tambah Penerbangan' }}
                                </div>
                                <h2 class="mt-3 text-2xl font-semibold text-slate-900">
                                    {{ $editing ? 'Perbarui jadwal' : 'Tambahkan jadwal baru' }}
                                </h2>
                            </div>
                            <button type="button" @click="modalOpen = false" class="rounded-full border border-slate-200 p-2 text-slate-500 hover:bg-slate-50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <form method="POST" action="{{ $editing ? route('admin.flights.update', $editableFlight) : route('admin.flights.store') }}" class="mt-6 space-y-4">
                            @csrf
                            @if ($editing)
                                @method('PUT')
                            @endif

                            <label class="block">
                                <span class="mb-2 block text-sm font-medium text-slate-700">Maskapai</span>
                                <select name="airline_id" class="form-field">
                                    @foreach ($airlines as $airline)
                                        <option value="{{ $airline->id }}" @selected((string) old('airline_id', $editableFlight->airline_id ?? '') === (string) $airline->id)>
                                            {{ $airline->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </label>

                            <label class="block">
                                <span class="mb-2 block text-sm font-medium text-slate-700">Nomor Penerbangan</span>
                                <input type="text" name="flight_number" value="{{ old('flight_number', $editableFlight->flight_number ?? '') }}" class="form-field uppercase">
                            </label>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <label class="block">
                                    <span class="mb-2 block text-sm font-medium text-slate-700">Origin</span>
                                    <input type="text" name="origin" value="{{ old('origin', $editableFlight->origin ?? '') }}" class="form-field">
                                </label>
                                <label class="block">
                                    <span class="mb-2 block text-sm font-medium text-slate-700">Destination</span>
                                    <input type="text" name="destination" value="{{ old('destination', $editableFlight->destination ?? '') }}" class="form-field">
                                </label>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <label class="block">
                                    <span class="mb-2 block text-sm font-medium text-slate-700">Tanggal Keberangkatan</span>
                                    <input type="date" name="departure_date" value="{{ old('departure_date', optional($editableFlight?->departure_date)->format('Y-m-d')) }}" class="form-field">
                                </label>
                                <label class="block">
                                    <span class="mb-2 block text-sm font-medium text-slate-700">Waktu Keberangkatan</span>
                                    <input type="time" name="departure_time" value="{{ old('departure_time', isset($editableFlight) ? substr($editableFlight->departure_time, 0, 5) : '') }}" class="form-field">
                                </label>
                                <label class="block">
                                    <span class="mb-2 block text-sm font-medium text-slate-700">Tanggal Tiba</span>
                                    <input type="date" name="arrival_date" value="{{ old('arrival_date', optional($editableFlight?->arrival_date)->format('Y-m-d')) }}" class="form-field">
                                </label>
                                <label class="block">
                                    <span class="mb-2 block text-sm font-medium text-slate-700">Waktu Tiba</span>
                                    <input type="time" name="arrival_time" value="{{ old('arrival_time', isset($editableFlight) && $editableFlight->arrival_time ? substr($editableFlight->arrival_time, 0, 5) : '') }}" class="form-field">
                                </label>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <label class="block">
                                    <span class="mb-2 block text-sm font-medium text-slate-700">Total Kursi Tersedia</span>
                                    <input type="number" min="1" name="available_seats" value="{{ old('available_seats', $editableFlight->available_seats ?? 1) }}" class="form-field">
                                    @if ($editing)
                                        <span class="mt-2 block text-xs text-slate-500">
                                            Minimal mengikuti jumlah booking aktif yang sudah masuk.
                                        </span>
                                    @endif
                                </label>
                                <label class="block">
                                    <span class="mb-2 block text-sm font-medium text-slate-700">Harga Dasar</span>
                                    <input type="number" min="0" step="0.01" name="price" value="{{ old('price', $editableFlight->price ?? '') }}" class="form-field">
                                </label>
                            </div>

                            <label class="block">
                                <span class="mb-2 block text-sm font-medium text-slate-700">Status</span>
                                <select name="status" class="form-field">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status }}" @selected(old('status', $editableFlight->status ?? 'available') === $status)>
                                            {{ \Illuminate\Support\Str::headline($status) }}
                                        </option>
                                    @endforeach
                                </select>
                            </label>

                            <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                                @if ($editing)
                                    <a href="{{ route('admin.flights.index') }}" class="flex-1 rounded-2xl border border-slate-200 px-4 py-3 text-center text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                        Batal
                                    </a>
                                @else
                                    <button type="button" @click="modalOpen = false" class="flex-1 rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                        Batal
                                    </button>
                                @endif
                                <button type="submit" class="flex-1 rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white shadow-[var(--shadow-soft)] transition hover:bg-slate-800">
                                    {{ $editing ? 'Simpan Perubahan' : 'Tambah Penerbangan' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
