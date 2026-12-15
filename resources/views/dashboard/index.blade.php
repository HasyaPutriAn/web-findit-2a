@extends('layouts.app')

@section('title', 'Dashboard | FindIt Kampus')

@section('content')
<section class="dashboard-page">
    <header class="page-header">
        <div>
            <p class="eyebrow">RUANG FINDIT <span class="eyebrow-dot"></span> UN PGRI KEDIRI</p>
            <h1>Halo, {{ auth()->user()->name }}</h1>
            <p>Pilih layanan yang ingin kamu buka. Semua informasi barang kampus dalam satu ruang.</p>
        </div>
    </header>

    <section class="landing-hero landing-hero--compact">
        <div class="landing-copy">
            <p class="hero-overline"><span class="hero-live-dot" aria-hidden="true"></span> FINDIT KAMPUS</p>
            <h2>Informasi yang tepat,<br><span>barang kembali.</span></h2>
            <p>Temukan katalog barang, kirim laporan, dan ikuti prosesnya melalui layanan kampus.</p>
            <div class="landing-actions">
                <a class="button button-light" href="{{ route('laporan.create') }}">Buat laporan <span aria-hidden="true">→</span></a>
                <a class="hero-text-link" href="{{ route('items.index') }}">Jelajahi katalog <span aria-hidden="true">↗</span></a>
            </div>
        </div>
        <div class="landing-art" aria-hidden="true">
            <span class="landing-art-ring landing-art-ring--one"></span>
            <span class="landing-art-ring landing-art-ring--two"></span>
            <span class="landing-art-core"><span>F</span></span>
        </div>
    </section>

    <div class="landing-feature-grid">
        <a class="landing-feature" href="{{ route('items.index') }}">
            <span class="landing-feature-icon" aria-hidden="true">⌕</span>
            <span><strong>Katalog barang</strong><small>Telusuri daftar barang hilang dan temuan.</small></span>
            <span class="landing-feature-arrow" aria-hidden="true">↗</span>
        </a>
        <a class="landing-feature" href="{{ route('laporan.index') }}">
            <span class="landing-feature-icon landing-feature-icon--cyan" aria-hidden="true">◎</span>
            <span><strong>Laporan kampus</strong><small>Lihat kabar barang dari komunitas.</small></span>
            <span class="landing-feature-arrow" aria-hidden="true">↗</span>
        </a>
        <a class="landing-feature" href="{{ route('claims.index') }}">
            <span class="landing-feature-icon landing-feature-icon--violet" aria-hidden="true">✓</span>
            <span><strong>Klaim barang</strong><small>Ajukan klaim barang temuan dan pantau statusnya.</small></span>
            <span class="landing-feature-arrow" aria-hidden="true">↗</span>
        </a>
    </div>
</section>
@endsection
