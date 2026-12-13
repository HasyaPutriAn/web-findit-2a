@extends('layouts.app')

@section('title', 'FindIt Kampus | Temukan yang berarti')

@section('content')
<section class="landing-page">
    <div class="landing-hero">
        <div class="landing-copy">
            <p class="eyebrow">UNIVERSITAS NUSANTARA PGRI KEDIRI</p>
            <h1>A Smarter Way to <span>Find What Matters.</span></h1>
            <p>Ruang bersama untuk menemukan barang hilang, membagikan temuan, dan membantu informasi sampai kepada pemiliknya.</p>
            <div class="landing-actions">
                <a class="button button-primary" href="{{ route('items.index') }}">Jelajahi katalog <span aria-hidden="true">→</span></a>
                @auth
                    <a class="button button-secondary" href="{{ route('dashboard') }}">Buka dashboard</a>
                @else
                    <a class="button button-secondary" href="{{ route('login') }}">Masuk ke FindIt</a>
                @endauth
            </div>
            <div class="landing-trust"><span aria-hidden="true">●</span> Layanan barang hilang &amp; temuan kampus</div>
        </div>
        <div class="landing-art" aria-hidden="true">
            <span class="landing-art-ring landing-art-ring--one"></span>
            <span class="landing-art-ring landing-art-ring--two"></span>
            <span class="landing-art-core"><span>F</span></span>
            <span class="landing-art-chip landing-art-chip--top">Temuan terbaru <b>↗</b></span>
            <span class="landing-art-chip landing-art-chip--bottom"><b>✓</b> Kembali ke pemilik</span>
        </div>
    </div>

    <div class="landing-feature-grid">
        <a class="landing-feature" href="{{ route('items.index') }}">
            <span class="landing-feature-icon" aria-hidden="true">⌕</span>
            <span><strong>Jelajahi barang</strong><small>Telusuri katalog barang hilang dan temuan.</small></span>
            <span class="landing-feature-arrow" aria-hidden="true">↗</span>
        </a>
        <a class="landing-feature" href="{{ route('laporan.index') }}">
            <span class="landing-feature-icon landing-feature-icon--cyan" aria-hidden="true">◎</span>
            <span><strong>Lihat laporan kampus</strong><small>Temukan informasi terbaru dari komunitas.</small></span>
            <span class="landing-feature-arrow" aria-hidden="true">↗</span>
        </a>
        <a class="landing-feature" href="{{ auth()->check() ? route('dashboard') : route('register') }}">
            <span class="landing-feature-icon landing-feature-icon--violet" aria-hidden="true">+</span>
            <span><strong>{{ auth()->check() ? 'Ruang akun' : 'Gabung komunitas' }}</strong><small>{{ auth()->check() ? 'Kembali ke ruang akunmu.' : 'Buat akun untuk mengirim dan memantau laporan.' }}</small></span>
            <span class="landing-feature-arrow" aria-hidden="true">↗</span>
        </a>
    </div>
</section>
@endsection
