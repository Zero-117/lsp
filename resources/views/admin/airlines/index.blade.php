@extends('layouts.admin')

{{-- Halaman admin untuk CRUD data maskapai. --}}
@php
    $editing = filled($editableAirline);
@endphp

@section('content')
    <div x-data="{ modalOpen: {{ $editing || $errors->any() ? 'true' : 'false' }} }" class="space-y-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="section-title">Kelola Maskapai</h1>
                <p class="mt-2 text-slate-600">Atur identitas maskapai dan status operasionalnya dengan struktur data yang tetap sederhana.</p>
            </div>
            <button type="button" @click="modalOpen = true" class="primary-button">Tambah Maskapai</button>
        </div>

        <div class="table-shell">
            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="text-xl font-semibold text-slate-900">Daftar Maskapai</h2>
                <p class="mt-1 text-sm text-slate-500">Kode maskapai harus unik untuk setiap mitra.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-left text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-medium">Maskapai</th>
                            <th class="px-6 py-4 font-medium">Negara</th>
                            <th class="px-6 py-4 font-medium">Email</th>
                            <th class="px-6 py-4 font-medium">Flight</th>
                            <th class="px-6 py-4 font-medium">Status</th>
                            <th class="px-6 py-4 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($airlines as $airline)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-900">{{ $airline->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $airline->code }}</div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $airline->country }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $airline->email }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $airline->flights_count }}</td>
                                <td class="px-6 py-4"><x-status-badge :value="$airline->status" /></td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('admin.airlines.edit', $airline) }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Edit</a>
                                        <form method="POST" action="{{ route('admin.airlines.destroy', $airline) }}" onsubmit="return confirm('Hapus maskapai ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm font-medium text-rose-600 hover:text-rose-700">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-500">Belum ada maskapai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $airlines->links() }}
            </div>
        </div>

        <div
            x-show="modalOpen"
            x-transition
            x-cloak
            class="modal-backdrop"
        >
            <div class="modal-shell">
                <div @click.outside="modalOpen = false" class="modal-panel max-w-2xl">
                    <div class="modal-body">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="text-sm font-semibold uppercase tracking-[0.18em] text-blue-600">
                                    {{ $editing ? 'Edit Maskapai' : 'Tambah Maskapai' }}
                                </div>
                                <h2 class="mt-3 text-2xl font-semibold text-slate-900">
                                    {{ $editing ? 'Perbarui data maskapai' : 'Tambah mitra baru' }}
                                </h2>
                            </div>
                            <button type="button" @click="modalOpen = false" class="rounded-full border border-slate-200 p-2 text-slate-500 hover:bg-slate-50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <form method="POST" action="{{ $editing ? route('admin.airlines.update', $editableAirline) : route('admin.airlines.store') }}" class="mt-6 space-y-4">
                            @csrf
                            @if ($editing)
                                @method('PUT')
                            @endif

                            <label class="block">
                                <span class="mb-2 block text-sm font-medium text-slate-700">Nama</span>
                                <input type="text" name="name" value="{{ old('name', $editableAirline->name ?? '') }}" class="form-field">
                            </label>

                            <label class="block">
                                <span class="mb-2 block text-sm font-medium text-slate-700">Kode</span>
                                <input type="text" name="code" value="{{ old('code', $editableAirline->code ?? '') }}" class="form-field uppercase">
                            </label>

                            <label class="block">
                                <span class="mb-2 block text-sm font-medium text-slate-700">Negara</span>
                                <input type="text" name="country" value="{{ old('country', $editableAirline->country ?? '') }}" class="form-field">
                            </label>

                            <label class="block">
                                <span class="mb-2 block text-sm font-medium text-slate-700">Email</span>
                                <input type="email" name="email" value="{{ old('email', $editableAirline->email ?? '') }}" class="form-field">
                            </label>

                            <label class="block">
                                <span class="mb-2 block text-sm font-medium text-slate-700">Status</span>
                                <select name="status" class="form-field">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status }}" @selected(old('status', $editableAirline->status ?? 'active') === $status)>
                                            {{ \Illuminate\Support\Str::headline($status) }}
                                        </option>
                                    @endforeach
                                </select>
                            </label>

                            <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                                @if ($editing)
                                    <a href="{{ route('admin.airlines.index') }}" class="flex-1 rounded-2xl border border-slate-200 px-4 py-3 text-center text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                        Batal
                                    </a>
                                @else
                                    <button type="button" @click="modalOpen = false" class="flex-1 rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                        Batal
                                    </button>
                                @endif
                                <button type="submit" class="flex-1 rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white shadow-[var(--shadow-soft)] transition hover:bg-slate-800">
                                    {{ $editing ? 'Simpan Perubahan' : 'Tambah Maskapai' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
