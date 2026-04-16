{{-- Layout guest dipakai halaman publik seperti landing, login, dan register. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head', ['title' => $title ?? 'E-Tiketing'])
</head>
<body class="@yield('body_class', 'bg-mist text-slate-800 antialiased')">
    @yield('content')
    @stack('scripts')
</body>
</html>
