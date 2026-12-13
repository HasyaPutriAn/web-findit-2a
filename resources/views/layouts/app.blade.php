<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f5f7fb">
    <title>@yield('title', 'FindIt Kampus')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/findit.css') }}">
    <script src="{{ asset('assets/js/findit.js') }}" defer></script>
</head>
<body>
<div class="app-shell" data-app-shell>
    <button class="sidebar-scrim" type="button" data-sidebar-close aria-label="Tutup menu"></button>

    <aside class="app-sidebar" id="app-sidebar">
        <a class="brand" href="{{ auth()->check() ? route('dashboard') : route('items.index') }}" aria-label="FindIt Kampus, beranda">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 32 32" fill="none">
                    <path d="M5 8.5A3.5 3.5 0 0 1 8.5 5h15A3.5 3.5 0 0 1 27 8.5v15a3.5 3.5 0 0 1-3.5 3.5h-15A3.5 3.5 0 0 1 5 23.5v-15Z" fill="currentColor" opacity=".16"/>
                    <path d="M20.5 21.5 24 25m-1.6-9.1a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0Z" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                    <path d="M12.4 16h4.8m-2.4-2.4v4.8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
            </span>
            <span class="brand-copy"><strong>FindIt</strong><small>KAMPUS</small></span>
        </a>

        <nav class="sidebar-nav" aria-label="Navigasi utama">
            @auth
                <p class="nav-section-label">Workspace</p>
                <a class="nav-link {{ request()->routeIs('dashboard', 'admin.dashboard', 'student.dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard', 'admin.dashboard', 'student.dashboard')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="5" rx="2"/><rect x="13" y="10" width="8" height="11" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/></svg>
                    <span>Dashboard</span>
                </a>
                <a class="nav-link {{ request()->routeIs('items.*') ? 'is-active' : '' }}" href="{{ route('items.index') }}" @if (request()->routeIs('items.*')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m12 3 8.5 4.5v9L12 21l-8.5-4.5v-9L12 3Z"/><path d="m3.8 7.5 8.2 4.4 8.2-4.4M12 12v9m-4-16.8 8.4 4.5"/></svg>
                    <span>Katalog barang</span>
                </a>
                <a class="nav-link {{ request()->routeIs('laporan.index', 'laporan.show', 'laporan.create', 'laporan.edit') ? 'is-active' : '' }}" href="{{ route('laporan.index') }}" @if (request()->routeIs('laporan.index', 'laporan.show', 'laporan.create', 'laporan.edit')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3.5h7l5 5v12H7a2 2 0 0 1-2-2v-13a2 2 0 0 1 2-2Z"/><path d="M14 3.5v5h5m-10 5h6m-6 4h6"/></svg>
                    <span>Laporan</span>
                </a>
                @if (auth()->user()->role === 'student')
                    <a class="nav-link {{ request()->routeIs('laporan.saya') ? 'is-active' : '' }}" href="{{ route('laporan.saya') }}" @if (request()->routeIs('laporan.saya')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20v-1.5a7 7 0 0 1 14 0V20H5Z"/></svg>
                        <span>Laporan saya</span>
                    </a>
                @endif
                <p class="nav-section-label nav-section-label--spaced">Layanan</p>
                <a class="nav-link {{ request()->routeIs('claims.*') ? 'is-active' : '' }}" href="{{ route('claims.index') }}" @if (request()->routeIs('claims.*')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 5.5A2.5 2.5 0 0 1 7.5 3h9A2.5 2.5 0 0 1 19 5.5v13a2.5 2.5 0 0 1-2.5 2.5h-9A2.5 2.5 0 0 1 5 18.5v-13Z"/><path d="m8.5 12 2.2 2.2 4.8-5"/></svg>
                    <span>Klaim barang</span>
                </a>
                @if (auth()->user()->role === 'admin')
                    <a class="nav-link {{ request()->routeIs('handovers.*') ? 'is-active' : '' }}" href="{{ route('handovers.index') }}" @if (request()->routeIs('handovers.*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16v13H4zM8 7V4h8v3m-12 5h16m-11 0v2m6-2v2"/></svg>
                        <span>Serah terima</span>
                    </a>
                @endif
            @else
                <p class="nav-section-label">Jelajahi</p>
                <a class="nav-link {{ request()->routeIs('items.*') ? 'is-active' : '' }}" href="{{ route('items.index') }}" @if (request()->routeIs('items.*')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m12 3 8.5 4.5v9L12 21l-8.5-4.5v-9L12 3Z"/><path d="m3.8 7.5 8.2 4.4 8.2-4.4M12 12v9m-4-16.8 8.4 4.5"/></svg>
                    <span>Katalog barang</span>
                </a>
                <a class="nav-link {{ request()->routeIs('laporan.index') ? 'is-active' : '' }}" href="{{ route('laporan.index') }}" @if (request()->routeIs('laporan.index')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3.5h7l5 5v12H7a2 2 0 0 1-2-2v-13a2 2 0 0 1 2-2Z"/><path d="M14 3.5v5h5m-10 5h6m-6 4h6"/></svg>
                    <span>Laporan kampus</span>
                </a>
                <p class="nav-section-label nav-section-label--spaced">Akun</p>
                <a class="nav-link {{ request()->routeIs('login') ? 'is-active' : '' }}" href="{{ route('login') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M10 4H5.5A1.5 1.5 0 0 0 4 5.5v13A1.5 1.5 0 0 0 5.5 20H10m4-4 4-4-4-4m4 4H9"/></svg>
                    <span>Masuk</span>
                </a>
                <a class="nav-link {{ request()->routeIs('register') ? 'is-active' : '' }}" href="{{ route('register') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20v-1.5a6.5 6.5 0 0 1 13 0V20h-13Zm16-12v7m-3.5-3.5h7"/></svg>
                    <span>Buat akun</span>
                </a>
            @endauth
        </nav>

        @auth
            <div class="sidebar-account">
                <span class="account-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="account-copy"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Mahasiswa' }}</small></span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="logout-button" type="submit" aria-label="Keluar dari akun">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M10 4H5.5A1.5 1.5 0 0 0 4 5.5v13A1.5 1.5 0 0 0 5.5 20H10m4-4 4-4-4-4m4 4H9"/></svg>
                    </button>
                </form>
            </div>
        @else
            <div class="sidebar-campus-note">
                <span class="campus-note-mark" aria-hidden="true">UN</span>
                <span><strong>UN PGRI Kediri</strong><small>Lost &amp; Found Campus</small></span>
            </div>
        @endauth
    </aside>

    <div class="app-main">
        <header class="app-topbar">
            <div class="topbar-leading">
                <button class="icon-button mobile-menu-button" type="button" data-sidebar-open aria-label="Buka menu" aria-controls="app-sidebar" aria-expanded="false">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <button class="icon-button desktop-collapse-button" type="button" data-sidebar-collapse aria-label="Ciutkan sidebar" aria-pressed="false">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16m5-11 2.5 3L14 15"/></svg>
                </button>
                <div class="topbar-context">
                    <span>UNIVERSITAS NUSANTARA PGRI KEDIRI</span>
                    <strong>FindIt Kampus</strong>
                </div>
            </div>
            <div class="topbar-status">
                <span class="status-pulse" aria-hidden="true"></span>
                <span>Layanan kampus</span>
                @auth
                    <span class="topbar-divider" aria-hidden="true"></span>
                    <span class="topbar-role">{{ auth()->user()->role === 'admin' ? 'Admin' : 'Mahasiswa' }}</span>
                @endauth
            </div>
        </header>

        <main class="page-content" id="main-content">
            @yield('content')
        </main>
        <footer class="site-footer">
            <span>FindIt Kampus <span aria-hidden="true">·</span> Universitas Nusantara PGRI Kediri</span>
            <span>A Smarter Way to Find What Matters.</span>
        </footer>
    </div>
</div>
</body>
</html>
