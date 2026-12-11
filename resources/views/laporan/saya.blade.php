@extends('layouts.app')

@section('title', 'Laporan Saya | FINDIT-KAMPUS')

@section('content')
<style>
    .lpr-page { --lpr-navy: #123D52; --lpr-teal: #0F8B7D; --lpr-text-teal: #0A7569; --lpr-ink: #203b48; --lpr-muted: #566F7B; --lpr-line: #dce7eb; --lpr-surface: #F4F7F9; color: var(--lpr-ink); background: var(--lpr-surface); }
    .lpr-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 24px; margin-bottom: 30px; }
    .lpr-eyebrow { margin: 0 0 10px; color: var(--lpr-text-teal); font-size: .75rem; font-weight: 800; letter-spacing: .14em; }
    .lpr-title { margin: 0 0 10px; color: var(--lpr-navy); font-size: clamp(2rem, 4vw, 3rem); line-height: 1.05; letter-spacing: -.04em; }
    .lpr-intro { max-width: 610px; margin: 0; color: var(--lpr-muted); line-height: 1.65; }
    .lpr-button { display: inline-flex; min-height: 44px; align-items: center; justify-content: center; gap: 8px; border: 1px solid var(--lpr-navy); border-radius: 10px; padding: 10px 16px; background: var(--lpr-navy); color: #fff; font: inherit; font-size: .92rem; font-weight: 750; text-decoration: none; cursor: pointer; transition: background .16s ease, transform .16s ease, box-shadow .16s ease; }
    .lpr-button:hover { transform: translateY(-1px); background: #0c3041; box-shadow: 0 8px 18px rgb(18 61 82 / 15%); }
    .lpr-button:focus-visible, .lpr-link:focus-visible, .lpr-pagination a:focus-visible { outline: 3px solid var(--lpr-teal); outline-offset: 3px; box-shadow: 0 0 0 3px rgb(15 139 125 / 60%); }
    .lpr-button--small { min-height: 36px; border-color: #cbd9df; padding: 7px 11px; background: #fff; color: var(--lpr-navy); font-size: .82rem; }
    .lpr-button--small:hover { border-color: var(--lpr-teal); background: #f1f8f7; }
    .lpr-notice { margin: 0 0 22px; border: 1px solid #bce3d6; border-radius: 12px; padding: 13px 16px; background: #effaf5; color: #17644c; }
    .lpr-table-wrap { overflow-x: auto; border: 1px solid var(--lpr-line); border-radius: 16px; background: #fff; box-shadow: 0 9px 24px rgb(18 61 82 / 5%); }
    .lpr-table { width: 100%; border-collapse: collapse; text-align: left; }
    .lpr-table th { padding: 15px 17px; background: #edf4f5; color: #4a646f; font-size: .75rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
    .lpr-table td { border-top: 1px solid #e8eef0; padding: 16px 17px; color: #304c58; font-size: .9rem; vertical-align: middle; }
    .lpr-table tbody tr:hover { background: #f7fbfb; }
    .lpr-location { color: var(--lpr-navy); font-weight: 750; }
    .lpr-secondary { display: block; max-width: 260px; margin-top: 5px; color: var(--lpr-muted); font-size: .82rem; line-height: 1.45; }
    .lpr-photo-link { display: inline-grid; justify-items: start; gap: 7px; color: var(--lpr-text-teal); font-size: .8rem; font-weight: 750; text-decoration: none; }
    .lpr-photo-link:hover { text-decoration: underline; text-underline-offset: 3px; }
    .lpr-photo-link:hover .lpr-photo { border-color: var(--lpr-teal); box-shadow: 0 7px 16px rgb(18 61 82 / 14%); transform: scale(1.015); }
    .lpr-photo-link:focus-visible .lpr-photo { border-color: var(--lpr-teal); }
    .lpr-photo { display: block; width: 112px; height: 72px; border: 3px solid #fff; border-radius: 10px; outline: 1px solid #cbdde2; object-fit: cover; background: #edf4f5; box-shadow: 0 5px 12px rgb(18 61 82 / 8%); transition: border-color .16s ease, box-shadow .16s ease, transform .16s ease; }
    .lpr-photo-fallback { display: grid; min-height: 72px; width: 112px; place-items: center; border: 1px dashed #bfd0d7; border-radius: 10px; background: #f4f7f9; color: var(--lpr-muted); font-size: .78rem; line-height: 1.35; text-align: center; }
    .lpr-photo-open { display: inline-flex; align-items: center; gap: 5px; }
    .lpr-photo-open::after { content: "↗"; font-size: .95rem; line-height: 1; }
    .lpr-no-photo { display: inline-flex; min-height: 72px; min-width: 112px; align-items: center; justify-content: center; border: 1px dashed #bfd0d7; border-radius: 10px; background: #f7f9fa; color: var(--lpr-muted); font-size: .78rem; text-align: center; }
    .lpr-page [hidden] { display: none !important; }
    .lpr-badge { display: inline-flex; align-items: center; border-radius: 999px; padding: 6px 10px; font-size: .75rem; font-weight: 800; line-height: 1.2; white-space: nowrap; }
    .lpr-badge--type { background: #e7f3f2; color: #12675e; }
    .lpr-badge--pending { background: #fff3d4; color: #805a0b; }
    .lpr-badge--approved { background: #e2f5eb; color: #176344; }
    .lpr-badge--rejected { background: #fde9e8; color: #9c3d39; }
    .lpr-actions { display: flex; align-items: center; gap: 8px; white-space: nowrap; }
    .lpr-link { color: var(--lpr-text-teal); font-size: .84rem; font-weight: 800; text-decoration: none; }
    .lpr-link:hover { text-decoration: underline; text-underline-offset: 3px; }
    .lpr-empty { border: 1px dashed #bfd0d7; border-radius: 16px; padding: 42px 24px; background: #fff; text-align: center; }
    .lpr-empty h2 { margin: 0 0 7px; color: var(--lpr-navy); font-size: 1.15rem; }
    .lpr-empty p { margin: 0 0 18px; color: var(--lpr-muted); }
    .lpr-pagination { display: flex; justify-content: center; margin-top: 26px; }
    .lpr-pagination nav { display: flex; justify-content: center; }
    .lpr-pagination nav > div:first-child { display: none; }
    .lpr-pagination nav > div:last-child > span, .lpr-pagination nav > div:last-child > a { display: inline-flex; min-width: 38px; min-height: 38px; align-items: center; justify-content: center; border: 1px solid var(--lpr-line); padding: 7px 11px; background: #fff; color: var(--lpr-navy); font-size: .86rem; text-decoration: none; }
    .lpr-pagination nav > div:last-child > span[aria-current="page"] { border-color: var(--lpr-navy); background: var(--lpr-navy); color: #fff; }
    .lpr-pagination nav > div:last-child > a:hover { background: #edf6f6; }
    @media (max-width: 760px) {
        .lpr-heading { align-items: flex-start; flex-direction: column; }
        .lpr-table-wrap { overflow: visible; border: 0; background: transparent; box-shadow: none; }
        .lpr-table { min-width: 0; border-collapse: separate; border-spacing: 0 12px; }
        .lpr-table thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0, 0, 0, 0); clip-path: inset(50%); white-space: nowrap; }
        .lpr-table tbody tr { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px 18px; border: 1px solid var(--lpr-line); border-radius: 14px; padding: 16px; background: #fff; box-shadow: 0 8px 20px rgb(18 61 82 / 5%); }
        .lpr-table td { display: grid; min-width: 0; gap: 5px; border: 0; padding: 0; overflow-wrap: anywhere; }
        .lpr-table td::before { content: attr(data-label); color: var(--lpr-muted); font-size: .68rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; }
        .lpr-actions { flex-wrap: wrap; white-space: normal; }
    }
    @media (max-width: 480px) { .lpr-table tbody tr { grid-template-columns: 1fr; } }
    @media (prefers-reduced-motion: reduce) { .lpr-button { transition: none; } .lpr-button:hover { transform: none; } }
</style>

<section class="lpr-page" aria-labelledby="lpr-page-title">
    <header class="lpr-heading">
        <div>
            <p class="lpr-eyebrow">MODUL LAPORAN</p>
            <h1 class="lpr-title" id="lpr-page-title">Laporan saya</h1>
            <p class="lpr-intro">Pantau perkembangan laporan yang sudah kamu kirim dan periksa catatan dari tim verifikasi.</p>
        </div>
        <a class="lpr-button" href="{{ route('laporan.create') }}"><span aria-hidden="true">+</span> Buat Laporan</a>
    </header>

    @if (session('success'))
        <p class="lpr-notice" role="status">{{ session('success') }}</p>
    @endif

    @if ($laporan->count())
        <div class="lpr-table-wrap">
            <table class="lpr-table">
                <thead>
                    <tr>
                        <th scope="col">Lokasi</th>
                        <th scope="col">Foto</th>
                        <th scope="col">Jenis</th>
                        <th scope="col">Tanggal kejadian</th>
                        <th scope="col">Status</th>
                        <th scope="col">Catatan admin</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($laporan as $item)
                        @php
                            $statusLabel = ['pending' => 'Menunggu Verifikasi', 'approved' => 'Terverifikasi', 'rejected' => 'Ditolak'][$item->status] ?? 'Menunggu Verifikasi';
                            $statusClass = ['pending' => 'pending', 'approved' => 'approved', 'rejected' => 'rejected'][$item->status] ?? 'pending';
                        @endphp
                        <tr>
                            <td data-label="Lokasi"><span class="lpr-location">{{ $item->location }}</span></td>
                            <td data-label="Foto">
                                @if ($item->photo_url)
                                    <a class="lpr-photo-link" href="{{ $item->photo_url }}" target="_blank" rel="noopener noreferrer" aria-label="Buka foto laporan {{ $item->location }}">
                                        <img class="lpr-photo" src="{{ $item->photo_url }}" alt="Foto laporan {{ $item->location }}" loading="lazy" referrerpolicy="no-referrer" onerror="this.hidden=true;this.parentElement.querySelector('.lpr-photo-open').hidden=true;this.parentElement.querySelector('.lpr-photo-fallback').hidden=false;">
                                        <span class="lpr-photo-open">Buka foto</span>
                                        <span class="lpr-photo-fallback" hidden>Foto tidak dapat dimuat</span>
                                    </a>
                                @else
                                    <span class="lpr-no-photo">Belum ada foto</span>
                                @endif
                            </td>
                            <td data-label="Jenis"><span class="lpr-badge lpr-badge--type">{{ $item->type === 'lost' ? 'Hilang' : 'Ditemukan' }}</span></td>
                            <td data-label="Tanggal kejadian">{{ $item->incident_date->format('d M Y') }}</td>
                            <td data-label="Status"><span class="lpr-badge lpr-badge--{{ $statusClass }}">{{ $statusLabel }}</span></td>
                            <td data-label="Catatan admin">
                                @if ($item->admin_note)
                                    <span class="lpr-secondary">{{ $item->admin_note }}</span>
                                @else
                                    <span class="lpr-secondary">Belum ada catatan</span>
                                @endif
                            </td>
                            <td data-label="Aksi">
                                <span class="lpr-actions">
                                    <a class="lpr-link" href="{{ route('laporan.show', $item->id) }}">Detail</a>
                                    <a class="lpr-button lpr-button--small" href="{{ route('laporan.edit', $item->id) }}">Edit</a>
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="lpr-empty">
            <h2>Belum ada laporan</h2>
            <p>Laporan yang kamu buat akan muncul di sini untuk memudahkan pemantauan.</p>
            <a class="lpr-button" href="{{ route('laporan.create') }}">Buat Laporan</a>
        </div>
    @endif

    @if ($laporan->hasPages())
        <div class="lpr-pagination">{{ $laporan->links() }}</div>
    @endif
</section>
@endsection
