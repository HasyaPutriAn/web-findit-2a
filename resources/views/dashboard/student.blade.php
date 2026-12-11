@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa | FINDIT-KAMPUS')

@section('content')
    <section class="role-dashboard">
        <header class="role-dashboard-heading">
            <p class="eyebrow">RUANG MAHASISWA</p>
            <span class="role-badge">MAHASISWA</span>
            <h1>Halo, {{ auth()->user()->name }}</h1>
            <p>Temukan barang, sampaikan laporan, dan ikuti proses klaim melalui FindIt Kampus.</p>
        </header>

        <div class="module-grid" aria-label="Layanan FindIt Kampus">
            <a class="module-card" href="{{ route('items.index') }}">
                <span class="module-number">01</span>
                <h2>Data Barang</h2>
                <p>Jelajahi daftar barang di lingkungan kampus.</p>
            </a>
            <a class="module-card" href="{{ route('laporan.index') }}">
                <span class="module-number">02</span>
                <h2>Laporan</h2>
                <p>Lihat laporan kehilangan dan penemuan.</p>
            </a>
            <a class="module-card" href="{{ route('claims.index') }}">
                <span class="module-number">03</span>
                <h2>Klaim Barang</h2>
                <p>Buka modul pengajuan klaim.</p>
            </a>
        </div>
    </section>
@endsection
