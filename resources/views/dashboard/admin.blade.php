@extends('layouts.app')

@section('title', 'Dashboard Admin | FindIt Kampus')

@section('content')
<section class="dashboard-page">
    <header class="page-header">
        <div>
            <p class="eyebrow">ADMIN OVERVIEW <span class="eyebrow-dot"></span> {{ now()->format('d/m/Y') }}</p>
            <h1>Selamat datang, {{ auth()->user()->name }}</h1>
            <p>Pantau aktivitas layanan dan tindak lanjuti laporan komunitas kampus.</p>
        </div>
        <a class="button button-primary" href="{{ route('items.create') }}">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v14m-7-7h14"/></svg>
            Tambah barang
        </a>
    </header>

    <div class="admin-stat-grid" aria-label="Ringkasan sistem">
        <article class="metric-card metric-card--navy">
            <span class="metric-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20v-1.5a6.5 6.5 0 0 1 13 0V20h-13Zm14-11a3.5 3.5 0 0 1 0 6.8m2 1.3a5 5 0 0 1 3 4.4"/></svg>
            </span>
            <span class="metric-label">Mahasiswa terdaftar</span>
            <strong class="metric-value">{{ number_format($stats['students']) }}</strong>
            <span class="metric-foot">Akun aktif di FindIt</span>
        </article>
        <article class="metric-card">
            <span class="metric-icon metric-icon--blue" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M7 3.5h7l5 5v12H7a2 2 0 0 1-2-2v-13a2 2 0 0 1 2-2Z"/><path d="M14 3.5v5h5m-10 5h6m-6 4h6"/></svg>
            </span>
            <span class="metric-label">Total laporan</span>
            <strong class="metric-value">{{ number_format($stats['reports']) }}</strong>
            <span class="metric-foot">Semua status verifikasi</span>
        </article>
        <article class="metric-card">
            <span class="metric-icon metric-icon--amber" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3.5 2"/></svg>
            </span>
            <span class="metric-label">Perlu diverifikasi</span>
            <strong class="metric-value">{{ number_format($stats['pendingReports']) }}</strong>
            <a class="metric-link" href="{{ route('laporan.index', ['status' => 'pending']) }}">Tinjau laporan <span aria-hidden="true">→</span></a>
        </article>
        <article class="metric-card">
            <span class="metric-icon metric-icon--violet" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M5 5.5A2.5 2.5 0 0 1 7.5 3h9A2.5 2.5 0 0 1 19 5.5v13a2.5 2.5 0 0 1-2.5 2.5h-9A2.5 2.5 0 0 1 5 18.5v-13Z"/><path d="m8.5 12 2.2 2.2 4.8-5"/></svg>
            </span>
            <span class="metric-label">Klaim menunggu</span>
            @if ($claimStatusAvailable)
                <strong class="metric-value">{{ number_format($stats['pendingClaims']) }}</strong>
                <a class="metric-link" href="{{ route('claims.index') }}">Buka modul klaim <span aria-hidden="true">→</span></a>
            @else
                <strong class="metric-value metric-value--unavailable">—</strong>
                <span class="metric-foot">Modul klaim belum tersambung ke database</span>
            @endif
        </article>
    </div>

    <div class="dashboard-content-grid">
        <section class="surface-panel activity-panel" aria-labelledby="report-activity-title">
            <div class="panel-heading">
                <div>
                    <p class="panel-kicker">AKTIVITAS</p>
                    <h2 id="report-activity-title">Laporan masuk</h2>
                </div>
                <span class="panel-period">7 hari terakhir</span>
            </div>
            <div class="activity-chart" role="img" aria-label="Jumlah laporan harian selama tujuh hari terakhir">
                @foreach ($reportActivity as $day)
                    @php
                        $barHeight = $day['count'] > 0
                            ? max(10, (int) round($day['count'] / $reportActivityMax * 100))
                            : 4;
                    @endphp
                    <div class="chart-column" aria-label="{{ $day['date'] }}: {{ $day['count'] }} laporan">
                        <span class="chart-count">{{ $day['count'] ?: '' }}</span>
                        <span class="chart-track"><span class="chart-bar {{ $day['count'] ? '' : 'chart-bar--empty' }}" style="--bar-height: {{ $barHeight }}%"></span></span>
                        <span class="chart-day">{{ $day['label'] }}</span>
                        <span class="chart-date">{{ $day['date'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <aside class="surface-panel attention-panel" aria-labelledby="attention-title">
            <div class="panel-heading">
                <div>
                    <p class="panel-kicker">TINDAKAN</p>
                    <h2 id="attention-title">Yang perlu diperhatikan</h2>
                </div>
                <span class="attention-indicator" aria-hidden="true"></span>
            </div>
            <a class="attention-row" href="{{ route('laporan.index', ['status' => 'pending']) }}">
                <span class="attention-icon attention-icon--amber" aria-hidden="true">!</span>
                <span><strong>{{ $stats['pendingReports'] }} laporan</strong><small>menunggu verifikasi admin</small></span>
                <span class="attention-arrow" aria-hidden="true">→</span>
            </a>
            <div class="attention-row attention-row--muted">
                <span class="attention-icon attention-icon--blue" aria-hidden="true">i</span>
                <span><strong>Klaim barang</strong><small>{{ $claimStatusAvailable ? 'Periksa antrean pada modul klaim' : 'Belum tersedia dalam penyimpanan aplikasi' }}</small></span>
            </div>
            <a class="attention-footer" href="{{ route('items.index') }}">Katalog berisi {{ number_format($stats['items']) }} barang <span aria-hidden="true">↗</span></a>
        </aside>
    </div>

    <section class="surface-panel recent-panel" aria-labelledby="recent-reports-title">
        <div class="panel-heading">
            <div>
                <p class="panel-kicker">PEMANTAUAN TERBARU</p>
                <h2 id="recent-reports-title">Laporan terbaru</h2>
            </div>
            <a class="text-link" href="{{ route('laporan.index') }}">Lihat semua <span aria-hidden="true">→</span></a>
        </div>

        @if ($recentReports->isNotEmpty())
            <div class="responsive-table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Laporan</th>
                            <th scope="col">Pelapor</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Status</th>
                            <th scope="col"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentReports as $report)
                            @php
                                $statusLabel = ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$report->status] ?? ucfirst($report->status);
                            @endphp
                            <tr>
                                <td data-label="Laporan">
                                    <span class="table-primary">{{ $report->type === 'lost' ? 'Barang hilang' : 'Barang ditemukan' }}</span>
                                    <span class="table-secondary">{{ $report->location }}</span>
                                </td>
                                <td data-label="Pelapor">{{ $report->user?->name ?? 'Pengguna' }}</td>
                                <td data-label="Tanggal">{{ $report->created_at->format('d M Y') }}</td>
                                <td data-label="Status"><span class="status-badge status-badge--{{ $report->status }}">{{ $statusLabel }}</span></td>
                                <td data-label="Aksi"><a class="table-link" href="{{ route('laporan.show', $report) }}">Detail <span aria-hidden="true">↗</span></a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state empty-state--compact">
                <span class="empty-state-icon" aria-hidden="true">⌕</span>
                <h3>Belum ada laporan masuk</h3>
                <p>Laporan terbaru dari komunitas akan muncul di sini.</p>
            </div>
        @endif
    </section>
</section>
@endsection
