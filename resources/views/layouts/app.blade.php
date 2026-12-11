<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FINDIT-KAMPUS')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/findit.css') }}">
    <script src="{{ asset('assets/js/findit.js') }}" defer></script>
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('dashboard') }}">FINDIT-KAMPUS</a>
        <nav class="site-nav" aria-label="Navigasi utama">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('items.index') }}">Barang</a>
            <a href="{{ route('laporan.index') }}">Laporan</a>
            <a href="{{ route('claims.index') }}">Klaim</a>
            <a href="{{ route('handovers.index') }}">Serah Terima</a>
            @auth
                <span class="nav-user">{{ auth()->user()->name }} · {{ auth()->user()->role === 'admin' ? 'Admin' : 'Mahasiswa' }}</span>
                <form class="nav-logout" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}">Daftar</a>
            @endauth
        </nav>
    </header>
    <main class="page-content">
        @yield('content')
    </main>
    <footer class="site-footer">FINDIT-KAMPUS &middot; Sistem informasi barang temuan kampus</footer>
</body>
</html>
