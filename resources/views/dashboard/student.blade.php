@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa | FindIt Kampus')

@section('content')
<section class="dashboard-page student-dashboard">
    <header class="page-header">
        <div>
            <p class="eyebrow">RUANG MAHASISWA <span class="eyebrow-dot"></span> UN PGRI KEDIRI</p>
            <h1>Halo, {{ auth()->user()->name }} <span class="greeting-wave" aria-hidden="true">✦</span></h1>
            <p>Barang penting layak ditemukan kembali. Kami bantu mulai dari sini.</p>
        </div>
        <a class="button button-primary" href="{{ route('laporan.create') }}">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v14m-7-7h14"/></svg>
            Buat laporan
        </a>
    </header>

    <section class="student-hero" aria-label="Aksi cepat FindIt">
        <div class="student-hero-copy">
            <span class="hero-overline"><span class="hero-live-dot" aria-hidden="true"></span> RUANG TEMUAN KAMPUS</span>
            <h2>Temukan. Laporkan.<br><span>Kembalikan.</span></h2>
            <p>Laporkan barang yang hilang atau ditemukan, lalu pantau prosesnya langsung dari akunmu.</p>
            <div class="hero-actions">
                <a class="button button-light" href="{{ route('laporan.create') }}">Laporkan barang <span aria-hidden="true">→</span></a>
                <a class="hero-text-link" href="{{ route('items.index') }}">Jelajahi katalog <span aria-hidden="true">↗</span></a>
            </div>
        </div>
        <div class="hero-visual" aria-hidden="true">
            <span class="hero-orbit hero-orbit--one"></span>
            <span class="hero-orbit hero-orbit--two"></span>
            <span class="hero-orbit hero-orbit--three"></span>
            <span class="hero-pin hero-pin--one">⌕</span>
            <span class="hero-pin hero-pin--two">✦</span>
            <span class="hero-campus-card"><span class="campus-card-mark">F</span><span><strong>FindIt Kampus</strong><small>Komunitas saling bantu</small></span><span class="campus-card-check">✓</span></span>
        </div>
    </section>

    <section class="student-overview" aria-label="Ringkasan laporan saya">
        <article class="overview-card overview-card--primary">
            <span class="overview-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M7 3.5h7l5 5v12H7a2 2 0 0 1-2-2v-13a2 2 0 0 1 2-2Z"/><path d="M14 3.5v5h5m-10 5h6m-6 4h4"/></svg>
            </span>
            <span class="overview-label">Semua laporan</span>
            <strong>{{ number_format($stats['reports']) }}</strong>
            <span class="overview-foot">yang pernah kamu kirim</span>
        </article>
        <article class="overview-card">
            <span class="overview-icon overview-icon--amber" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3.5 2"/></svg>
            </span>
            <span class="overview-label">Menunggu tinjauan</span>
            <strong>{{ number_format($stats['pendingReports']) }}</strong>
            <span class="overview-foot">sedang diproses admin</span>
        </article>
        <article class="overview-card">
            <span class="overview-icon overview-icon--green" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
            </span>
            <span class="overview-label">Terverifikasi</span>
            <strong>{{ number_format($stats['approvedReports']) }}</strong>
            <span class="overview-foot">sudah tampil di laporan kampus</span>
        </article>
    </section>

    <div class="student-content-grid">
        <section class="surface-panel student-reports-panel" aria-labelledby="student-reports-title">
            <div class="panel-heading">
                <div>
                    <p class="panel-kicker">PERKEMBANGAN</p>
                    <h2 id="student-reports-title">Laporan saya</h2>
                </div>
                <a class="text-link" href="{{ route('laporan.saya') }}">Riwayat lengkap <span aria-hidden="true">→</span></a>
            </div>

            @if ($recentReports->isNotEmpty())
                <div class="student-report-list">
                    @foreach ($recentReports as $report)
                        @php
                            $statusLabel = ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$report->status] ?? ucfirst($report->status);
                        @endphp
                        <a class="student-report-row" href="{{ route('laporan.show', $report) }}">
                            <span class="report-type-mark report-type-mark--{{ $report->type }}" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none"><path d="M12 3.5v17m-8.5-8.5h17"/></svg>
                            </span>
                            <span class="student-report-copy">
                                <strong>{{ $report->location }}</strong>
                                <small>{{ $report->type === 'lost' ? 'Barang hilang' : 'Barang ditemukan' }} · {{ $report->created_at->format('d M Y') }}</small>
                            </span>
                            <span class="status-badge status-badge--{{ $report->status }}">{{ $statusLabel }}</span>
                            <span class="row-arrow" aria-hidden="true">→</span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="empty-state empty-state--compact">
                    <span class="empty-state-icon" aria-hidden="true">⌕</span>
                    <h3>Belum ada laporan darimu</h3>
                    <p>Mulai dengan melaporkan barang hilang atau temuan di area kampus.</p>
                    <a class="button button-secondary" href="{{ route('laporan.create') }}">Buat laporan pertama</a>
                </div>
            @endif
        </section>

        <aside class="surface-panel claim-status-panel" aria-labelledby="claim-status-title">
            <div class="panel-heading">
                <div>
                    <p class="panel-kicker">KLAIM BARANG</p>
                    <h2 id="claim-status-title">Status klaim</h2>
                </div>
                <span class="panel-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M5 5.5A2.5 2.5 0 0 1 7.5 3h9A2.5 2.5 0 0 1 19 5.5v13a2.5 2.5 0 0 1-2.5 2.5h-9A2.5 2.5 0 0 1 5 18.5v-13Z"/><path d="m8.5 12 2.2 2.2 4.8-5"/></svg>
                </span>
            </div>
            @if ($latestClaim)
                <span class="status-badge status-badge--{{ $latestClaim->status }}">{{ ucfirst($latestClaim->status) }}</span>
                <p class="claim-status-copy">Pengajuan terakhir diperbarui {{ $latestClaim->created_at->format('d M Y') }}.</p>
                <a class="text-link" href="{{ route('claims.index') }}">Lihat modul klaim <span aria-hidden="true">→</span></a>
            @elseif ($claimStatusAvailable)
                <div class="empty-state empty-state--mini">
                    <h3>Belum ada pengajuan</h3>
                    <p>Pengajuan klaim yang terkait dengan akunmu akan tampil di sini.</p>
                </div>
                <a class="text-link" href="{{ route('claims.index') }}">Buka modul klaim <span aria-hidden="true">→</span></a>
            @else
                <div class="integration-note">
                    <span class="integration-note-icon" aria-hidden="true">i</span>
                    <p>Fitur klaim belum tersambung ke database aplikasi. Informasi akan tampil di sini setelah modul tersedia.</p>
                </div>
            @endif
        </aside>
    </div>

    <section class="surface-panel finds-panel" aria-labelledby="latest-finds-title">
        <div class="panel-heading">
            <div>
                <p class="panel-kicker">BARANG DI SEKITARMU</p>
                <h2 id="latest-finds-title">Temuan terbaru</h2>
            </div>
            <a class="text-link" href="{{ route('items.index', ['jenis' => 'found']) }}">Lihat katalog <span aria-hidden="true">→</span></a>
        </div>
        @if ($latestFinds->isNotEmpty())
            <div class="finds-grid">
                @foreach ($latestFinds as $item)
                    <a class="find-card" href="{{ route('items.show', $item) }}">
                        <span class="find-card-image">
                            @if ($item->foto_url)
                                <img src="{{ $item->foto_url }}" alt="" loading="lazy">
                            @else
                                <span class="find-image-placeholder" aria-hidden="true">F</span>
                            @endif
                            <span class="find-card-tag">Ditemukan</span>
                        </span>
                        <span class="find-card-body">
                            <small>{{ $item->kategori }}</small>
                            <strong>{{ $item->nama_barang }}</strong>
                            <span>{{ \Illuminate\Support\Str::limit($item->deskripsi, 66) }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-state empty-state--compact">
                <span class="empty-state-icon" aria-hidden="true">⌕</span>
                <h3>Belum ada barang temuan terbaru</h3>
                <p>Barang yang sudah dicatat admin akan muncul di katalog ini.</p>
            </div>
        @endif
    </section>
</section>
@endsection
