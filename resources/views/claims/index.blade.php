@extends('layouts.app')

@section('title', 'Klaim Barang | FindIt Kampus')

@section('content')
<section class="feature-page">
    <header class="page-header">
        <div>
            <p class="eyebrow">LAYANAN FINDIT <span class="eyebrow-dot"></span> KLAIM BARANG</p>
            <h1>Pengajuan klaim</h1>
            <p>Informasi pengajuan dan status klaim barang temuan kampus.</p>
        </div>
    </header>

    <section class="integration-panel" aria-labelledby="claims-status-title">
        <span class="integration-illustration" aria-hidden="true">
            <svg viewBox="0 0 64 64" fill="none"><rect x="13" y="9" width="38" height="46" rx="8"/><path d="M24 24h16m-16 8h16m-16 8h8"/><path d="m38 43 4 4 8-9"/></svg>
        </span>
        <div class="integration-panel-copy">
            <span class="integration-badge">MODUL BELUM TERHUBUNG</span>
            <h2 id="claims-status-title">Pengajuan klaim belum tersimpan di sistem</h2>
            <p>Versi aplikasi ini belum memiliki penyimpanan klaim. Kami tidak menampilkan contoh klaim agar status yang kamu lihat tetap akurat. Saat integrasi tersedia, pengajuan dan riwayat klaim akan muncul di halaman ini.</p>
            <div class="integration-actions">
                <a class="button button-primary" href="{{ route('items.index', ['jenis' => 'found']) }}">Lihat barang temuan <span aria-hidden="true">→</span></a>
                @auth
                    <a class="button button-secondary" href="{{ route('laporan.saya') }}">Lihat laporan saya</a>
                @else
                    <a class="button button-secondary" href="{{ route('login') }}">Masuk ke akun</a>
                @endauth
            </div>
        </div>
    </section>

    <div class="feature-note">
        <span class="feature-note-icon" aria-hidden="true">i</span>
        <p>Untuk membantu verifikasi, siapkan ciri khusus barang yang hanya diketahui pemiliknya. Jangan bagikan informasi identitas atau bukti kepemilikan di ruang publik.</p>
    </div>
</section>
@endsection
