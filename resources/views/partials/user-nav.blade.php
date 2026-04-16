{{-- Navigasi ini khusus untuk area user yang sudah login. --}}
<nav class="hidden items-center gap-8 md:flex">
    <a href="{{ route('user.dashboard') }}#overview" class="text-sm text-slate-600 transition hover:text-slate-900">Overview</a>
    <a href="{{ route('user.dashboard') }}#penerbangan" class="text-sm text-slate-600 transition hover:text-slate-900">Penerbangan</a>
    <a href="{{ route('user.dashboard') }}#pesanan" class="text-sm text-slate-600 transition hover:text-slate-900">Pesanan Saya</a>
</nav>
