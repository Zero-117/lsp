{{-- Komponen kecil ini dipakai berulang untuk menampilkan badge status dengan warna yang konsisten. --}}
@props(['value'])

@php
    $normalized = strtolower((string) $value);
    $classes = match ($normalized) {
        'approved', 'active', 'available', 'paid' => 'bg-emerald-100 text-emerald-700',
        'rejected', 'inactive' => 'bg-rose-100 text-rose-700',
        'pending', 'full' => 'bg-amber-100 text-amber-700',
        default => 'bg-slate-100 text-slate-700',
    };
@endphp

<span {{ $attributes->class("inline-flex rounded-full px-3 py-1 text-xs font-medium $classes") }}>
    {{ \Illuminate\Support\Str::headline($value) }}
</span>
