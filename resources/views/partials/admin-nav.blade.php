{{-- Navigasi ini khusus untuk area admin. --}}
@php
    $links = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard'],
        ['label' => 'User', 'route' => 'admin.users.index'],
        ['label' => 'Booking', 'route' => 'admin.bookings.index'],
        ['label' => 'Maskapai', 'route' => 'admin.airlines.index'],
        ['label' => 'Penerbangan', 'route' => 'admin.flights.index'],
    ];
@endphp

<nav class="hidden items-center gap-8 md:flex">
    @foreach ($links as $link)
        <a
            href="{{ route($link['route']) }}"
            @class([
                'text-sm transition hover:text-slate-900',
                'font-semibold text-slate-900' => request()->routeIs($link['route']) || request()->routeIs(str_replace('.index', '.*', $link['route'])),
                'text-slate-600' => ! (request()->routeIs($link['route']) || request()->routeIs(str_replace('.index', '.*', $link['route']))),
            ])
        >
            {{ $link['label'] }}
        </a>
    @endforeach
</nav>
