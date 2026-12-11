@extends('layouts.app')

@section('title', 'Dashboard Admin | FINDIT-KAMPUS')

@section('content')
    <section class="role-dashboard">
        <header class="role-dashboard-heading">
            <p class="eyebrow">RUANG KERJA ADMIN</p>
            <span class="role-badge role-badge--admin">ADMIN</span>
            <h1>Halo, {{ auth()->user()->name }}</h1>
            <p>Kelola informasi barang dan pantau aktivitas layanan FindIt Kampus.</p>
        </header>

        <div class="module-grid" aria-label="Modul FindIt Kampus">
            <a class="module-card" href="{{ route('items.index') }}">
                <span class="module-number">01</span>
                <h2>Data Barang</h2>
                <p>Lihat dan kelola katalog barang.</p>
            </a>
            <a class="module-card" href="{{ route('laporan.index') }}">
                <span class="module-number">02</span>
                <h2>Laporan</h2>
                <p>Tinjau laporan kehilangan dan penemuan.</p>
            </a>
            <a class="module-card" href="{{ route('claims.index') }}">
                <span class="module-number">03</span>
                <h2>Klaim Barang</h2>
                <p>Buka modul pengajuan klaim.</p>
            </a>
            <a class="module-card" href="{{ route('handovers.index') }}">
                <span class="module-number">04</span>
                <h2>Serah Terima</h2>
                <p>Buka pencatatan serah terima.</p>
            </a>
        </div>
    </section>
@endsection
