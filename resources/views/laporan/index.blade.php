@extends('layouts.app')

@section('title', 'Laporan Barang | FINDIT-KAMPUS')

@section('content')
<style>
    .lpr-page { --lpr-navy: #123D52; --lpr-teal: #0F8B7D; --lpr-text-teal: #0A7569; --lpr-ink: #203b48; --lpr-muted: #566F7B; --lpr-line: #dce7eb; --lpr-surface: #F4F7F9; color: var(--lpr-ink); background: var(--lpr-surface); }
    .lpr-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 24px; margin-bottom: 30px; }
    .lpr-eyebrow { margin: 0 0 10px; color: var(--lpr-text-teal); font-size: .75rem; font-weight: 800; letter-spacing: .14em; }
    .lpr-title { margin: 0 0 10px; color: var(--lpr-navy); font-size: clamp(2rem, 4vw, 3rem); line-height: 1.05; letter-spacing: -.04em; }
    .lpr-intro { max-width: 610px; margin: 0; color: var(--lpr-muted); line-height: 1.65; }
    .lpr-button { display: inline-flex; min-height: 44px; align-items: center; justify-content: center; gap: 8px; border: 1px solid var(--lpr-navy); border-radius: 10px; padding: 10px 16px; background: var(--lpr-navy); color: #fff; font: inherit; font-size: .92rem; font-weight: 750; text-decoration: none; cursor: pointer; transition: background .16s ease, transform .16s ease, box-shadow .16s ease; }
    .lpr-button:hover { transform: translateY(-1px); background: #0c3041; box-shadow: 0 8px 18px rgb(18 61 82 / 15%); }
    .lpr-button:focus-visible, .lpr-link:focus-visible, .lpr-control:focus-visible, .lpr-select:focus-visible, .lpr-pagination a:focus-visible { outline: 3px solid var(--lpr-teal); outline-offset: 3px; box-shadow: 0 0 0 3px rgb(15 139 125 / 60%); }
    .lpr-button--light { border-color: var(--lpr-line); background: #fff; color: var(--lpr-navy); }
    .lpr-button--light:hover { background: #f3f8f9; }
    .lpr-notice { margin: 0 0 22px; border: 1px solid #bce3d6; border-radius: 12px; padding: 13px 16px; background: #effaf5; color: #17644c; }
    .lpr-notice--error { border-color: #efc3c0; background: #fff3f2; color: #8e302b; }
    .lpr-notice--warning { border-color: #f0d79a; background: #fff9e9; color: #73510b; }
    .lpr-search { display: grid; grid-template-columns: minmax(200px, 1fr) minmax(160px, 220px) auto auto; align-items: end; gap: 12px; margin: 0 0 24px; border: 1px solid var(--lpr-line); border-radius: 16px; padding: 18px; background: #fff; box-shadow: 0 8px 22px rgb(18 61 82 / 4%); }
    .lpr-field { display: grid; gap: 7px; }
    .lpr-label { color: #355361; font-size: .84rem; font-weight: 750; }
    .lpr-control, .lpr-select { width: 100%; min-height: 43px; border: 1px solid #cbd9df; border-radius: 9px; padding: 10px 12px; background: #fff; color: var(--lpr-ink); font: inherit; font-size: .92rem; transition: border-color .15s ease, box-shadow .15s ease; }
    .lpr-control:hover, .lpr-select:hover { border-color: #a9c4c9; }
    .lpr-control:focus, .lpr-select:focus { border-color: var(--lpr-teal); outline: none; box-shadow: 0 0 0 3px rgb(15 139 125 / 60%); }
    .lpr-control::placeholder { color: #617780; }
    .lpr-card-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 17px; }
    .lpr-card { position: relative; display: flex; min-width: 0; flex-direction: column; border: 1px solid var(--lpr-line); border-radius: 16px; padding: 20px; background: #fff; box-shadow: 0 9px 24px rgb(18 61 82 / 5%); transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease; }
    .lpr-card:hover { transform: translateY(-2px); border-color: #bdd2d6; box-shadow: 0 14px 28px rgb(18 61 82 / 9%); }
    .lpr-card-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 20px; }
    .lpr-photo { display: block; width: 100%; aspect-ratio: 16 / 9; margin: 0 0 18px; border-radius: 12px; object-fit: cover; background: #edf4f5; }
    .lpr-photo-placeholder { display: flex; min-height: 170px; align-items: center; justify-content: center; flex-direction: column; gap: 9px; margin: 0 0 18px; border: 1px dashed #bdd2d6; border-radius: 12px; background: linear-gradient(135deg, #e7f3f2, #f4f7f9); text-align: center; }
    .lpr-photo-placeholder-icon { display: grid; width: 42px; height: 42px; place-items: center; border-radius: 50%; background: #fff; color: var(--lpr-navy); font-size: 1.15rem; font-weight: 800; box-shadow: 0 5px 14px rgb(18 61 82 / 7%); }
    .lpr-photo-placeholder p { margin: 0; color: var(--lpr-muted); font-size: .84rem; font-weight: 700; }
    .lpr-page [hidden] { display: none !important; }
    .lpr-badge { display: inline-flex; align-items: center; border-radius: 999px; padding: 6px 10px; font-size: .75rem; font-weight: 800; line-height: 1.2; }
    .lpr-badge--type { background: #e7f3f2; color: #12675e; }
    .lpr-badge--pending { background: #fff3d4; color: #805a0b; }
    .lpr-badge--approved { background: #e2f5eb; color: #176344; }
    .lpr-badge--rejected { background: #fde9e8; color: #9c3d39; }
    .lpr-card h2 { margin: 0 0 7px; color: var(--lpr-navy); font-size: 1.15rem; line-height: 1.35; }
    .lpr-date { margin: 0 0 13px; color: var(--lpr-muted); font-size: .84rem; }
    .lpr-excerpt { flex: 1; margin: 0 0 18px; color: #516a75; font-size: .91rem; line-height: 1.6; }
    .lpr-card-foot { display: flex; align-items: center; justify-content: space-between; gap: 10px; border-top: 1px solid #edf1f3; padding-top: 14px; }
    .lpr-reporter { display: flex; min-width: 0; align-items: center; gap: 9px; color: #49616c; font-size: .82rem; }
    .lpr-avatar { display: grid; width: 32px; height: 32px; flex: 0 0 32px; place-items: center; border-radius: 50%; background: #e6f0f3; color: var(--lpr-navy); font-size: .75rem; font-weight: 800; }
    .lpr-link { color: var(--lpr-text-teal); font-size: .86rem; font-weight: 800; text-decoration: none; white-space: nowrap; }
    .lpr-link:hover { text-decoration: underline; text-underline-offset: 3px; }
    .lpr-empty { grid-column: 1 / -1; border: 1px dashed #bfd0d7; border-radius: 16px; padding: 42px 24px; background: #fff; text-align: center; }
    .lpr-empty-mark { display: grid; width: 48px; height: 48px; margin: 0 auto 13px; place-items: center; border-radius: 15px; background: #e7f3f2; color: var(--lpr-teal); font-size: 1.3rem; font-weight: 800; }
    .lpr-empty h2 { margin: 0 0 7px; color: var(--lpr-navy); font-size: 1.15rem; }
    .lpr-empty p { margin: 0; color: var(--lpr-muted); }
    .lpr-pagination { display: flex; justify-content: center; margin-top: 26px; }
    .lpr-pagination nav { display: flex; justify-content: center; }
    .lpr-pagination nav > div:first-child { display: none; }
    .lpr-pagination nav > div:last-child > span, .lpr-pagination nav > div:last-child > a { display: inline-flex; min-width: 38px; min-height: 38px; align-items: center; justify-content: center; border: 1px solid var(--lpr-line); padding: 7px 11px; background: #fff; color: var(--lpr-navy); font-size: .86rem; text-decoration: none; }
    .lpr-pagination nav > div:last-child > span[aria-current="page"] { border-color: var(--lpr-navy); background: var(--lpr-navy); color: #fff; }
    .lpr-pagination nav > div:last-child > a:hover { background: #edf6f6; }
    @media (max-width: 920px) { .lpr-card-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 700px) { .lpr-heading { align-items: flex-start; flex-direction: column; } .lpr-search { grid-template-columns: 1fr 1fr; } .lpr-search .lpr-field:first-child { grid-column: 1 / -1; } }
    @media (max-width: 540px) { .lpr-card-grid, .lpr-search { grid-template-columns: 1fr; } .lpr-search .lpr-field:first-child { grid-column: auto; } .lpr-card-foot { align-items: flex-start; flex-direction: column; } }
    @media (prefers-reduced-motion: reduce) { .lpr-button, .lpr-card { transition: none; } .lpr-button:hover, .lpr-card:hover { transform: none; } }
</style>

<section class="lpr-page" aria-labelledby="lpr-page-title">
    <header class="lpr-heading">
        <div>
            <p class="lpr-eyebrow">MODUL LAPORAN</p>
            <h1 class="lpr-title" id="lpr-page-title">Laporan barang kampus</h1>
            <p class="lpr-intro">Temukan kabar barang hilang dan temuan terbaru di lingkungan kampus, atau bantu komunitas dengan membuat laporan.</p>
        </div>
        <a class="lpr-button" href="{{ route('laporan.create') }}"><span aria-hidden="true">+</span> Buat Laporan</a>
    </header>

    @if (session('success'))
        <p class="lpr-notice" role="status">{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p class="lpr-notice lpr-notice--error" role="alert">{{ session('error') }}</p>
    @endif
    @if (session('warning'))
        <p class="lpr-notice lpr-notice--warning" role="status">{{ session('warning') }}</p>
    @endif

    <form class="lpr-search" method="GET" action="{{ route('laporan.index') }}" role="search" aria-label="Cari laporan">
        <label class="lpr-field">
            <span class="lpr-label">Kata kunci</span>
            <input class="lpr-control" type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari lokasi atau deskripsi…" aria-label="Kata kunci pencarian">
        </label>
        <label class="lpr-field">
            <span class="lpr-label">Jenis laporan</span>
            <select class="lpr-select" name="type">
                <option value="" {{ request('type') === null || request('type') === '' ? 'selected' : '' }}>Semua jenis</option>
                <option value="lost" {{ request('type') === 'lost' ? 'selected' : '' }}>Barang hilang</option>
                <option value="found" {{ request('type') === 'found' ? 'selected' : '' }}>Barang ditemukan</option>
            </select>
        </label>
        <button class="lpr-button" type="submit">Cari</button>
        <a class="lpr-button lpr-button--light" href="{{ route('laporan.index') }}">Reset</a>
    </form>

    <div class="lpr-card-grid">
        @forelse ($laporan as $item)
            @php
                $typeLabel = $item->type === 'lost' ? 'Hilang' : 'Ditemukan';
                $statusLabel = ['pending' => 'Menunggu Verifikasi', 'approved' => 'Terverifikasi', 'rejected' => 'Ditolak'][$item->status] ?? 'Menunggu Verifikasi';
                $statusClass = ['pending' => 'pending', 'approved' => 'approved', 'rejected' => 'rejected'][$item->status] ?? 'pending';
                $reporterName = $item->user->name ?? 'Pengguna';
                $initial = mb_strtoupper(mb_substr($reporterName, 0, 1));
            @endphp
            <article class="lpr-card">
                @if ($item->photo_url)
                    <img class="lpr-photo" src="{{ $item->photo_url }}" alt="Foto lokasi laporan di {{ $item->location }}" loading="lazy" referrerpolicy="no-referrer" onerror="this.hidden=true;this.nextElementSibling.hidden=false;">
                    <div class="lpr-photo-placeholder" hidden>
                        <span class="lpr-photo-placeholder-icon" aria-hidden="true">⌖</span>
                        <p>Foto lokasi tidak dapat dimuat</p>
                    </div>
                @else
                    <div class="lpr-photo-placeholder">
                        <span class="lpr-photo-placeholder-icon" aria-hidden="true">⌖</span>
                        <p>Foto lokasi belum ditambahkan</p>
                    </div>
                @endif
                <div class="lpr-card-top">
                    <span class="lpr-badge lpr-badge--type">{{ $typeLabel }}</span>
                    <span class="lpr-badge lpr-badge--{{ $statusClass }}">{{ $statusLabel }}</span>
                </div>
                <h2>{{ $item->location }}</h2>
                <p class="lpr-date">{{ $item->incident_date->format('d M Y') }}</p>
                <p class="lpr-excerpt">{{ \Illuminate\Support\Str::limit($item->description ?: 'Tidak ada deskripsi tambahan.', 135) }}</p>
                <div class="lpr-card-foot">
                    <span class="lpr-reporter"><span class="lpr-avatar" aria-hidden="true">{{ $initial }}</span><span>{{ $reporterName }}</span></span>
                    <a class="lpr-link" href="{{ route('laporan.show', $item->id) }}">Lihat Detail <span aria-hidden="true">→</span></a>
                </div>
            </article>
        @empty
            <div class="lpr-empty">
                <span class="lpr-empty-mark" aria-hidden="true">⌕</span>
                <h2>Belum ada laporan</h2>
                <p>Belum ada laporan yang cocok. Coba kata kunci lain atau buat laporan baru.</p>
            </div>
        @endforelse
    </div>

    @if ($laporan->hasPages())
        <div class="lpr-pagination">{{ $laporan->withQueryString()->links() }}</div>
    @endif
</section>
@endsection
