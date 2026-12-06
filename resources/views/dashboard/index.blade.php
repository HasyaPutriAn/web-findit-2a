@extends('layouts.app')

@section('title', 'Dashboard | FINDIT-KAMPUS')

@section('content')
    <section class="page-heading">
        <p class="eyebrow">PORTAL BARANG TEMUAN KAMPUS</p>
        <h1>Dashboard</h1>
        <p>Kerangka awal untuk mengelola barang hilang dan temuan di lingkungan kampus.</p>
    </section>

    <section class="module-grid" aria-label="Modul FINDIT-KAMPUS">
        <a class="module-card" href="{{ route('items.index') }}">
            <span class="module-number">01</span>
            <h2>Data Barang</h2>
            <p>Modul HASYA</p>
        </a>
        <a class="module-card" href="{{ route('laporan.index') }}">
            <span class="module-number">02</span>
            <h2>Laporan</h2>
            <p>Modul DHEA</p>
        </a>
        <a class="module-card" href="{{ route('claims.index') }}">
            <span class="module-number">03</span>
            <h2>Klaim Barang</h2>
            <p>Modul KISI</p>
        </a>
        <a class="module-card" href="{{ route('handovers.index') }}">
            <span class="module-number">04</span>
            <h2>Serah Terima</h2>
            <p>Modul SEVA</p>
        </a>
    </section>
@endsection
