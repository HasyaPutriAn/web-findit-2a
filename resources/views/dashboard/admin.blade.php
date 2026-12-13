@extends('layouts.app')

@section('title', 'Dashboard Admin | FINDIT-KAMPUS')

@section('content')
<style>
    .admin-dashboard { --admin-navy: #123b50; --admin-teal: #168276; --admin-muted: #60737e; max-width: 1000px; margin: 0 auto; }
    .admin-heading { margin-bottom: 30px; }
    .admin-heading .eyebrow { margin: 0; }
    .admin-heading-meta { display: flex; align-items: center; gap: 12px; }
    .admin-heading h1 { margin: 14px 0 8px; color: var(--admin-navy); }
    .admin-heading > p:last-child { max-width: 650px; margin: 0; color: var(--admin-muted); line-height: 1.65; }
    .admin-panel { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(240px, .65fr); gap: 28px; overflow: hidden; border: 1px solid #dce6e8; border-radius: 20px; padding: clamp(24px, 5vw, 48px); background: linear-gradient(125deg, #fff 58%, #eef7f6); box-shadow: 0 18px 48px rgb(18 59 80 / 8%); }
    .admin-panel-main { display: flex; flex-direction: column; align-items: flex-start; }
    .admin-panel-label { margin: 0 0 12px; color: var(--admin-teal); font-size: .76rem; font-weight: 800; letter-spacing: .12em; }
    .admin-panel h2 { max-width: 540px; margin: 0; color: var(--admin-navy); font-size: clamp(1.7rem, 3.5vw, 2.45rem); line-height: 1.12; letter-spacing: -.035em; }
    .admin-panel-copy { max-width: 520px; margin: 14px 0 24px; color: var(--admin-muted); line-height: 1.7; }
    .admin-panel-actions { display: flex; flex-wrap: wrap; gap: 10px; }
    .admin-action { display: inline-flex; min-height: 46px; align-items: center; justify-content: center; gap: 9px; border: 1px solid var(--admin-navy); border-radius: 10px; padding: 11px 16px; background: var(--admin-navy); color: #fff; font: inherit; font-size: .92rem; font-weight: 750; text-decoration: none; transition: background .16s ease, transform .16s ease; }
    .admin-action:hover { transform: translateY(-1px); background: #0c3041; }
    .admin-action--quiet { border-color: #dce6e8; background: #fff; color: var(--admin-navy); }
    .admin-action--quiet:hover { background: #f5f9fa; }
    .admin-action:focus-visible { outline: 3px solid #168276; outline-offset: 3px; }
    .admin-upload-icon { display: grid; width: 52px; height: 52px; place-items: center; margin-bottom: 20px; border-radius: 15px; background: #e5f3f1; color: var(--admin-teal); }
    .admin-upload-icon svg { width: 27px; height: 27px; }
    .admin-steps { align-self: stretch; padding: 22px; border: 1px solid #dce9e8; border-radius: 15px; background: rgb(255 255 255 / 78%); }
    .admin-steps h3 { margin: 0 0 18px; color: var(--admin-navy); font-size: 1rem; }
    .admin-steps ol { display: grid; gap: 16px; margin: 0; padding: 0; list-style: none; counter-reset: admin-step; }
    .admin-steps li { display: grid; grid-template-columns: 30px 1fr; align-items: start; gap: 10px; color: var(--admin-muted); font-size: .88rem; line-height: 1.5; counter-increment: admin-step; }
    .admin-steps li::before { display: grid; width: 28px; height: 28px; place-items: center; border-radius: 50%; background: #e5f3f1; color: var(--admin-teal); content: counter(admin-step, decimal-leading-zero); font-size: .69rem; font-weight: 800; }
    .admin-upload-note { margin: 20px 0 0; color: var(--admin-muted); font-size: .84rem; line-height: 1.6; }
    @media (max-width: 720px) { .admin-panel { grid-template-columns: 1fr; } }
    @media (max-width: 520px) { .admin-panel-actions { align-items: stretch; flex-direction: column; width: 100%; } .admin-action { width: 100%; } }
    @media (prefers-reduced-motion: reduce) { .admin-action { transition: none; } .admin-action:hover { transform: none; } }
</style>

<section class="admin-dashboard" aria-labelledby="admin-dashboard-title">
    <header class="admin-heading">
        <div class="admin-heading-meta">
            <p class="eyebrow">RUANG KERJA ADMIN</p>
            <span class="role-badge role-badge--admin">ADMIN</span>
        </div>
        <h1 id="admin-dashboard-title">Halo, {{ auth()->user()->name }}</h1>
        <p>Kelola barang temuan kampus dengan cepat. Tambahkan informasi dan foto agar barang mudah dikenali.</p>
    </header>

    <div class="admin-panel">
        <div class="admin-panel-main">
            <span class="admin-upload-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 16V4m0 0L7.5 8.5M12 4l4.5 4.5"></path>
                    <path d="M5 14.5v4A1.5 1.5 0 0 0 6.5 20h11a1.5 1.5 0 0 0 1.5-1.5v-4"></path>
                </svg>
            </span>
            <p class="admin-panel-label">AKSI UTAMA</p>
            <h2>Tambahkan barang dan unggah fotonya</h2>
            <p class="admin-panel-copy">Isi detail barang, pilih foto dari perangkat, lalu simpan ke katalog FINDIT-KAMPUS.</p>
            <div class="admin-panel-actions">
                <a class="admin-action" href="{{ route('items.create') }}">Tambah barang <span aria-hidden="true">→</span></a>
                <a class="admin-action admin-action--quiet" href="{{ route('items.index') }}">Lihat katalog</a>
            </div>
            <p class="admin-upload-note">Foto yang didukung: JPG, PNG, atau WEBP, maksimal 5 MB.</p>
        </div>

        <aside class="admin-steps" aria-label="Cara menambahkan barang">
            <h3>Alur singkat</h3>
            <ol>
                <li>Lengkapi nama, kategori, dan kondisi barang.</li>
                <li>Pilih foto barang pada kolom unggah foto.</li>
                <li>Simpan untuk menampilkan barang di katalog.</li>
            </ol>
        </aside>
    </div>
</section>
@endsection
