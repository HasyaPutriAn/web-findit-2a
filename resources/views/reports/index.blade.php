@extends('layouts.app')

@section('title', 'Laporan Kampus | FindIt Kampus')

@section('content')
<section class="feature-page">
    <header class="page-header">
        <div>
            <p class="eyebrow">RUANG KOMUNITAS <span class="eyebrow-dot"></span> UN PGRI KEDIRI</p>
            <h1>Laporan barang kampus</h1>
            <p>Pusat informasi barang hilang dan ditemukan untuk membantu komunitas kampus saling menemukan.</p>
        </div>
        <a class="button button-primary" href="{{ route('laporan.index') }}">Jelajahi laporan <span aria-hidden="true">→</span></a>
    </header>

    <section class="integration-panel" aria-label="Informasi halaman laporan">
        <span class="integration-illustration" aria-hidden="true">
            <svg viewBox="0 0 64 64" fill="none"><path d="M17 10h20l12 12v30a3 3 0 0 1-3 3H17a3 3 0 0 1-3-3V13a3 3 0 0 1 3-3Z"/><path d="M37 10v13h12m-25 8h16m-16 8h16m-16 8h10"/></svg>
        </span>
        <div class="integration-panel-copy">
            <span class="integration-badge">LAPORAN KOMUNITAS</span>
            <h2>Informasi terverifikasi, satu tempat</h2>
            <p>Gunakan halaman laporan untuk melihat informasi yang sudah diverifikasi, mencari berdasarkan lokasi, dan mengikuti perkembangan laporan milikmu.</p>
            <div class="integration-actions">
                <a class="button button-primary" href="{{ route('laporan.index') }}">Lihat laporan <span aria-hidden="true">→</span></a>
                <a class="button button-secondary" href="{{ route('laporan.create') }}">Buat laporan</a>
            </div>
        </div>
    </section>
</section>
@endsection
