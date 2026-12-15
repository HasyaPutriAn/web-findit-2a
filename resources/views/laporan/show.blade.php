@extends('layouts.app')

@section('title', 'Detail Laporan | FINDIT-KAMPUS')

@section('content')
<style>
    .lpr-page { --lpr-navy: #123D52; --lpr-teal: #0F8B7D; --lpr-text-teal: #0A7569; --lpr-ink: #203b48; --lpr-muted: #566F7B; --lpr-line: #dce7eb; --lpr-surface: #F4F7F9; color: var(--lpr-ink); background: var(--lpr-surface); }
    .lpr-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 24px; margin-bottom: 26px; }
    .lpr-eyebrow { margin: 0 0 10px; color: var(--lpr-text-teal); font-size: .75rem; font-weight: 800; letter-spacing: .14em; }
    .lpr-title { margin: 0 0 10px; color: var(--lpr-navy); font-size: clamp(2rem, 4vw, 3rem); line-height: 1.05; letter-spacing: -.04em; }
    .lpr-intro { max-width: 620px; margin: 0; color: var(--lpr-muted); line-height: 1.65; }
    .lpr-top-link { display: inline-flex; margin-bottom: 17px; color: var(--lpr-text-teal); font-size: .87rem; font-weight: 800; text-decoration: none; }
    .lpr-top-link:hover { text-decoration: underline; text-underline-offset: 3px; }
    .lpr-button { display: inline-flex; min-height: 42px; align-items: center; justify-content: center; gap: 8px; border: 1px solid var(--lpr-navy); border-radius: 10px; padding: 9px 15px; background: var(--lpr-navy); color: #fff; font: inherit; font-size: .88rem; font-weight: 750; text-decoration: none; cursor: pointer; transition: background .16s ease, transform .16s ease, box-shadow .16s ease; }
    .lpr-button:hover { transform: translateY(-1px); background: #0c3041; box-shadow: 0 8px 18px rgb(18 61 82 / 15%); }
    .lpr-button:focus-visible, .lpr-top-link:focus-visible { outline: 3px solid var(--lpr-teal); outline-offset: 3px; box-shadow: 0 0 0 3px rgb(15 139 125 / 60%); }
    .lpr-button--light { border-color: var(--lpr-line); background: #fff; color: var(--lpr-navy); }
    .lpr-button--light:hover { background: #f3f8f9; }
    .lpr-button--danger { border-color: #bc514c; background: #fff; color: #a63d38; }
    .lpr-button--danger:hover { background: #fff3f2; }
    .lpr-notice { margin: 0 0 22px; border: 1px solid #bce3d6; border-radius: 12px; padding: 13px 16px; background: #effaf5; color: #17644c; }
    .lpr-notice--error { border-color: #efc3c0; background: #fff3f2; color: #8e302b; }
    .lpr-notice--warning { border-color: #f0d79a; background: #fff9e9; color: #73510b; }
    .lpr-layout { display: grid; grid-template-columns: minmax(0, 1.55fr) minmax(260px, .85fr); align-items: start; gap: 18px; }
    .lpr-panel { border: 1px solid var(--lpr-line); border-radius: 16px; padding: clamp(20px, 3vw, 28px); background: #fff; box-shadow: 0 9px 24px rgb(18 61 82 / 5%); }
    .lpr-main-panel { grid-row: span 2; }
    .lpr-badges { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
    .lpr-badge { display: inline-flex; align-items: center; border-radius: 999px; padding: 6px 10px; font-size: .75rem; font-weight: 800; line-height: 1.2; }
    .lpr-badge--type { background: #e7f3f2; color: #12675e; }
    .lpr-badge--pending { background: #fff3d4; color: #805a0b; }
    .lpr-badge--approved { background: #e2f5eb; color: #176344; }
    .lpr-badge--rejected { background: #fde9e8; color: #9c3d39; }
    .lpr-location { margin: 0 0 7px; color: var(--lpr-navy); font-size: clamp(1.5rem, 3vw, 2rem); line-height: 1.2; letter-spacing: -.025em; }
    .lpr-date { margin: 0 0 25px; color: var(--lpr-muted); font-size: .9rem; }
    .lpr-section-title { margin: 0 0 10px; color: var(--lpr-navy); font-size: .82rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
    .lpr-description { margin: 0; color: #46616c; line-height: 1.75; white-space: pre-line; }
    .lpr-photo-frame { display: block; position: relative; margin: 0 0 16px; overflow: hidden; border: 1px solid #cbdde2; border-radius: 14px; background: #edf4f5; box-shadow: 0 10px 24px rgb(18 61 82 / 8%); }
    .lpr-photo { display: block; width: 100%; max-height: 420px; aspect-ratio: 16 / 9; border: 0; object-fit: cover; background: #edf4f5; }
    .lpr-photo-link { display: inline-flex; min-height: 38px; align-items: center; gap: 7px; margin: 0 0 24px; border: 1px solid #cadbdf; border-radius: 9px; padding: 8px 12px; background: #fff; color: var(--lpr-text-teal); font-size: .86rem; font-weight: 800; text-decoration: none; transition: border-color .16s ease, background .16s ease, transform .16s ease; }
    .lpr-photo-link::after { content: "↗"; font-size: 1rem; line-height: 1; }
    .lpr-photo-link:hover { border-color: var(--lpr-teal); background: #f1f8f7; text-decoration: underline; text-underline-offset: 3px; transform: translateY(-1px); }
    .lpr-photo-link:focus-visible { outline: 3px solid var(--lpr-teal); outline-offset: 3px; box-shadow: 0 0 0 3px rgb(15 139 125 / 60%); }
    .lpr-photo-placeholder { display: grid; min-height: 220px; place-content: center; gap: 10px; margin: 0 0 24px; border: 1px dashed #bdd2d6; border-radius: 12px; background: linear-gradient(135deg, #e7f3f2, #f4f7f9); text-align: center; }
    .lpr-photo-frame .lpr-photo-placeholder { margin: 0; border: 0; border-radius: 0; }
    .lpr-photo-placeholder-icon { display: grid; width: 48px; height: 48px; margin: 0 auto; place-items: center; border-radius: 50%; background: #fff; color: var(--lpr-navy); font-size: 1.25rem; font-weight: 800; box-shadow: 0 5px 14px rgb(18 61 82 / 7%); }
    .lpr-photo-placeholder p { margin: 0; color: var(--lpr-muted); font-size: .88rem; font-weight: 700; }
    .lpr-page [hidden] { display: none !important; }
    .lpr-rule { height: 1px; border: 0; margin: 24px 0; background: #e8eef0; }
    .lpr-meta { display: grid; gap: 15px; margin: 0; }
    .lpr-meta-row { display: grid; gap: 5px; }
    .lpr-meta dt { color: var(--lpr-muted); font-size: .76rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; }
    .lpr-meta dd { margin: 0; color: var(--lpr-ink); font-size: .92rem; line-height: 1.55; white-space: pre-line; }
    .lpr-actions { display: flex; flex-wrap: wrap; gap: 9px; margin-top: 22px; }
    .lpr-delete-form { display: inline-flex; }
    .lpr-verify-form { display: grid; gap: 15px; }
    .lpr-radio-list { display: grid; gap: 9px; }
    .lpr-radio-option { display: flex; align-items: center; gap: 9px; color: #355361; font-size: .9rem; }
    .lpr-radio-option input { width: 17px; height: 17px; accent-color: var(--lpr-teal); }
    .lpr-radio-option input:focus-visible { outline: 3px solid var(--lpr-teal); outline-offset: 3px; box-shadow: 0 0 0 3px rgb(15 139 125 / 60%); }
    .lpr-label { color: #355361; font-size: .84rem; font-weight: 750; }
    .lpr-textarea { width: 100%; min-height: 98px; border: 1px solid #cbd9df; border-radius: 9px; padding: 10px 12px; color: var(--lpr-ink); font: inherit; font-size: .9rem; line-height: 1.5; resize: vertical; }
    .lpr-textarea:focus-visible { border-color: var(--lpr-teal); outline: 3px solid var(--lpr-teal); outline-offset: 3px; box-shadow: 0 0 0 3px rgb(15 139 125 / 60%); }
    .lpr-help { margin: -7px 0 0; color: var(--lpr-muted); font-size: .78rem; line-height: 1.45; }
    .lpr-error { margin: -7px 0 0; color: #a63d38; font-size: .82rem; }
    @media (max-width: 760px) { .lpr-heading { align-items: flex-start; flex-direction: column; } .lpr-layout { grid-template-columns: 1fr; } .lpr-main-panel { grid-row: auto; } }
    @media (max-width: 480px) { .lpr-actions { align-items: stretch; flex-direction: column; } .lpr-actions .lpr-button, .lpr-delete-form, .lpr-delete-form .lpr-button { width: 100%; } }
    @media (prefers-reduced-motion: reduce) { .lpr-button { transition: none; } .lpr-button:hover { transform: none; } }
</style>

@php
    $typeLabel = $laporan->type === 'lost' ? 'Hilang' : 'Ditemukan';
    $statusLabel = ['pending' => 'Menunggu Verifikasi', 'approved' => 'Terverifikasi', 'rejected' => 'Ditolak'][$laporan->status] ?? 'Menunggu Verifikasi';
    $statusClass = ['pending' => 'pending', 'approved' => 'approved', 'rejected' => 'rejected'][$laporan->status] ?? 'pending';
@endphp

<section class="lpr-page" aria-labelledby="lpr-page-title">
    <a class="lpr-top-link" href="{{ route('laporan.index') }}">← Kembali ke semua laporan</a>
    <header class="lpr-heading">
        <div>
            <p class="lpr-eyebrow">MODUL LAPORAN</p>
            <h1 class="lpr-title" id="lpr-page-title">Detail laporan</h1>
            <p class="lpr-intro">Informasi laporan barang untuk membantu proses pencarian dan verifikasi.</p>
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

    <div class="lpr-layout">
        <article class="lpr-panel lpr-main-panel">
            <div class="lpr-badges">
                <span class="lpr-badge lpr-badge--type">{{ $typeLabel }}</span>
                <span class="lpr-badge lpr-badge--{{ $statusClass }}">{{ $statusLabel }}</span>
            </div>
            <h2 class="lpr-location">{{ $laporan->location }}</h2>
            <p class="lpr-date">Tanggal kejadian · {{ $laporan->incident_date->format('d M Y') }}</p>

            @if ($laporan->photo_url)
                <figure class="lpr-photo-frame">
                    <img class="lpr-photo" src="{{ $laporan->photo_url }}" alt="Foto lokasi laporan di {{ $laporan->location }}" loading="lazy" referrerpolicy="no-referrer" onerror="this.hidden=true;this.nextElementSibling.hidden=false;">
                    <div class="lpr-photo-placeholder" hidden>
                        <span class="lpr-photo-placeholder-icon" aria-hidden="true">⌖</span>
                        <p>Foto lokasi tidak dapat dimuat</p>
                    </div>
                </figure>
                <a class="lpr-photo-link" href="{{ $laporan->photo_url }}" target="_blank" rel="noopener noreferrer">Buka foto ukuran penuh</a>
            @else
                <div class="lpr-photo-placeholder">
                    <span class="lpr-photo-placeholder-icon" aria-hidden="true">⌖</span>
                    <p>Foto lokasi belum ditambahkan. Tambahkan tautan melalui Edit Laporan.</p>
                </div>
            @endif

            <h3 class="lpr-section-title">Deskripsi</h3>
            <p class="lpr-description">{{ $laporan->description ?: 'Tidak ada deskripsi tambahan untuk laporan ini.' }}</p>

            <div class="lpr-actions">
                <a class="lpr-button" href="{{ route('laporan.edit', $laporan->id) }}">Edit Laporan</a>
                <form class="lpr-delete-form" action="{{ route('laporan.destroy', $laporan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
                    @csrf
                    @method('DELETE')
                    <button class="lpr-button lpr-button--danger" type="submit">Hapus Laporan</button>
                </form>
            </div>
        </article>

        <aside class="lpr-panel" aria-label="Informasi verifikasi">
            <h2 class="lpr-section-title">Informasi verifikasi</h2>
            <dl class="lpr-meta">
                <div class="lpr-meta-row">
                    <dt>Catatan admin</dt>
                    <dd>{{ $laporan->admin_note ?: 'Belum ada catatan.' }}</dd>
                </div>
                @if ($laporan->verifier)
                    <div class="lpr-meta-row">
                        <dt>Diverifikasi oleh</dt>
                        <dd>{{ $laporan->verifier->name }}</dd>
                    </div>
                @endif
                @if ($laporan->verified_at)
                    <div class="lpr-meta-row">
                        <dt>Waktu verifikasi</dt>
                        <dd>{{ $laporan->verified_at->format('d M Y, H:i') }}</dd>
                    </div>
                @endif
            </dl>
        </aside>

        @if (app()->isLocal() || (auth()->check() && auth()->user()->role === 'admin'))
            <section class="lpr-panel" aria-labelledby="lpr-verify-title">
                <h2 class="lpr-section-title" id="lpr-verify-title">Tinjau laporan</h2>
                <form class="lpr-verify-form" action="{{ route('laporan.verifikasi', $laporan->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <span class="lpr-label">Keputusan verifikasi</span>
                    <div class="lpr-radio-list">
                        <label class="lpr-radio-option"><input type="radio" name="status" value="approved" {{ old('status') === 'approved' ? 'checked' : '' }} required> Setujui laporan</label>
                        <label class="lpr-radio-option"><input type="radio" name="status" value="rejected" {{ old('status') === 'rejected' ? 'checked' : '' }} required> Tolak laporan</label>
                    </div>
                    @error('status') <span class="lpr-error" role="alert">{{ $message }}</span> @enderror
                    <label class="lpr-field" for="lpr-admin-note">
                        <span class="lpr-label">Catatan admin</span>
                        <textarea class="lpr-textarea" id="lpr-admin-note" name="admin_note" rows="3" placeholder="Tambahkan alasan atau informasi untuk pelapor…">{{ old('admin_note') }}</textarea>
                    </label>
                    @error('admin_note') <span class="lpr-error" role="alert">{{ $message }}</span> @enderror
                    <p class="lpr-help">Catatan wajib diisi jika laporan ditolak.</p>
                    <button class="lpr-button" type="submit">Simpan Verifikasi</button>
                </form>
            </section>
        @endif
    </div>
</section>
@endsection
