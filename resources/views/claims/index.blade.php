@extends('layouts.app')

@section('title', $isAdmin ? 'Antrean Klaim | FindIt Kampus' : 'Klaim Barang Temuan | FindIt Kampus')

@section('content')
<style>
    .claims-page .page-header { margin-bottom: 24px; }
    .claims-stat-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin-bottom: 24px; }
    .claims-stat-card, .claim-review-card, .claim-history-card { border: 1px solid var(--fi-border); border-radius: 15px; padding: 18px; background: #fff; box-shadow: var(--fi-shadow-card); }
    .claims-stat-card { display: grid; gap: 5px; }
    .claims-stat-card span, .claim-muted { color: var(--fi-muted); font-size: .78rem; }
    .claims-stat-card strong { color: var(--fi-navy); font-size: 1.6rem; }
    .claims-list { display: grid; gap: 15px; }
    .claim-review-card { display: grid; grid-template-columns: minmax(0, 1fr) minmax(230px, .75fr); gap: 22px; }
    .claim-review-card h3, .claim-history-card h3 { margin: 0 0 7px; color: var(--fi-navy); }
    .claim-proof { margin: 12px 0 0; border-left: 3px solid #8da7ff; padding: 8px 12px; background: #f7f9ff; color: var(--fi-ink); line-height: 1.6; white-space: pre-line; }
    .claim-review-form { display: grid; align-content: start; gap: 9px; }
    .claim-review-form label { display: grid; gap: 6px; color: var(--fi-navy); font-size: .78rem; font-weight: 700; }
    .claim-review-form textarea { width: 100%; min-height: 80px; resize: vertical; border: 1px solid #dce2ed; border-radius: 9px; padding: 9px 11px; color: var(--fi-ink); font: inherit; }
    .claim-review-actions { display: flex; flex-wrap: wrap; gap: 8px; }
    .claim-history-list { display: grid; gap: 12px; margin-bottom: 25px; }
    .claim-history-card { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; }
    .claim-history-card p { margin: 5px 0 0; color: var(--fi-muted); font-size: .8rem; line-height: 1.6; }
    .claim-item-card .items-tag { align-self: flex-start; }
    .claim-item-card .items-card-actions { justify-content: flex-end; }
    .claim-status { display: inline-flex; border-radius: 999px; padding: 5px 9px; background: #fff4d6; color: #825a08; font-size: .68rem; font-weight: 800; }
    .claim-status--approved { background: #e6f7ee; color: #176344; }
    .claim-status--rejected { background: #fde9e8; color: #9c3d39; }
    .claim-notice { margin: 0 0 14px; color: var(--fi-muted); font-size: .78rem; line-height: 1.6; }
    @media (max-width: 760px) { .claims-stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } .claim-review-card { grid-template-columns: 1fr; } }
    @media (max-width: 480px) { .claim-history-card { flex-direction: column; } }
</style>

<section class="feature-page claims-page">
    @include('items._messages')

    <header class="page-header">
        <div>
            <p class="eyebrow">LAYANAN FINDIT <span class="eyebrow-dot"></span> KLAIM BARANG</p>
            <h1>{{ $isAdmin ? 'Antrean pengajuan klaim' : 'Klaim barang temuan' }}</h1>
            <p>{{ $isAdmin ? 'Periksa bukti kepemilikan dan tindak lanjuti pengajuan mahasiswa.' : 'Temukan barang yang cocok, ajukan bukti kepemilikan, lalu pantau statusnya di sini.' }}</p>
        </div>
    </header>

    @if ($isAdmin)
        <div class="claims-stat-grid" aria-label="Ringkasan klaim">
            <article class="claims-stat-card"><span>Total klaim</span><strong>{{ number_format($stats['total']) }}</strong></article>
            <article class="claims-stat-card"><span>Menunggu pemeriksaan</span><strong>{{ number_format($stats['pending']) }}</strong></article>
            <article class="claims-stat-card"><span>Disetujui</span><strong>{{ number_format($stats['approved']) }}</strong></article>
            <article class="claims-stat-card"><span>Ditolak</span><strong>{{ number_format($stats['rejected']) }}</strong></article>
        </div>

        <section class="claims-list" aria-label="Daftar pengajuan klaim">
            @forelse ($claims as $claim)
                <article class="claim-review-card">
                    <div>
                        <p class="panel-kicker">KLAIM #{{ $claim->id }} · {{ $claim->created_at->format('d M Y, H:i') }}</p>
                        <h3>{{ $claim->item->nama_barang }}</h3>
                        <p class="claim-muted">Pelapor: {{ $claim->user->name }} · NIM {{ $claim->user->nim ?: 'tidak tersedia' }}</p>
                        @if ($claim->contact_phone)
                            <p class="claim-muted">Kontak: {{ $claim->contact_phone }}</p>
                        @endif
                        <p class="claim-proof">{{ $claim->proof_description }}</p>
                        @if ($claim->status !== 'pending')
                            <p><span class="claim-status claim-status--{{ $claim->status }}">{{ ['approved' => 'Disetujui', 'rejected' => 'Ditolak'][$claim->status] }}</span></p>
                            @if ($claim->admin_note)
                                <p class="claim-muted">Catatan admin: {{ $claim->admin_note }}</p>
                            @endif
                            <p class="claim-muted">Ditinjau {{ $claim->reviewed_at?->format('d M Y, H:i') }} oleh {{ $claim->reviewer?->name ?? 'Admin' }}</p>
                        @endif
                    </div>

                    @if ($claim->status === 'pending')
                        <form class="claim-review-form" action="{{ route('claims.review', $claim) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <label>
                                Catatan untuk pemohon
                                <textarea name="admin_note" maxlength="1000" placeholder="Wajib diisi jika klaim ditolak">{{ old('admin_note') }}</textarea>
                            </label>
                            @error('admin_note') <span class="claim-muted" role="alert">{{ $message }}</span> @enderror
                            <div class="claim-review-actions">
                                <button class="button button-primary" type="submit" name="status" value="approved">Setujui klaim</button>
                                <button class="button button-secondary" type="submit" name="status" value="rejected">Tolak klaim</button>
                            </div>
                        </form>
                    @endif
                </article>
            @empty
                <div class="items-empty-state">
                    <span aria-hidden="true">✓</span>
                    <h2>Belum ada pengajuan klaim</h2>
                    <p>Klaim dari mahasiswa akan muncul di halaman ini.</p>
                </div>
            @endforelse
        </section>

        @if ($claims->hasPages())
            <nav class="items-pagination" aria-label="Halaman klaim">{{ $claims->links() }}</nav>
        @endif
    @else
        @auth
            @if ($claims->isNotEmpty())
                <section class="claim-history-list" aria-labelledby="claim-history-title">
                    <h2 id="claim-history-title">Pengajuan saya</h2>
                    @foreach ($claims as $claim)
                        @php
                            $claimStatusLabel = ['pending' => 'Menunggu pemeriksaan', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$claim->status];
                        @endphp
                        <article class="claim-history-card">
                            <div>
                                <h3>{{ $claim->item->nama_barang }}</h3>
                                <span class="claim-status claim-status--{{ $claim->status }}">{{ $claimStatusLabel }}</span>
                                <p>{{ $claim->admin_note ? 'Catatan admin: '.$claim->admin_note : 'Diajukan '.$claim->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </article>
                    @endforeach
                </section>
            @endif
        @else
            <div class="feature-note">
                <span class="feature-note-icon" aria-hidden="true">i</span>
                <p>Masuk sebagai mahasiswa untuk mengajukan klaim dan melihat status pengajuanmu.</p>
                <a class="button button-secondary" href="{{ route('login') }}">Masuk</a>
            </div>
        @endauth

        <div class="items-results-heading">
            <h2>Barang temuan kampus</h2>
            <span>{{ $items->total() }} barang</span>
        </div>

        @if ($items->isNotEmpty())
            <div class="items-grid">
                @foreach ($items as $item)
                    @php $alreadyClaimed = in_array($item->id, $claimedItemIds, true); @endphp
                    <article class="items-card claim-item-card">
                        <a class="items-card-image" href="{{ route('items.show', $item) }}" aria-label="Lihat {{ $item->nama_barang }}">
                            @if ($item->foto_url)
                                <img src="{{ $item->foto_url }}" alt="" loading="lazy">
                            @else
                                <span aria-hidden="true">F</span>
                            @endif
                            <span class="items-tag items-tag--found">Ditemukan</span>
                        </a>
                        <div class="items-card-body">
                            <span class="items-category">{{ $item->kategori }}</span>
                            <h3><a href="{{ route('items.show', $item) }}">{{ $item->nama_barang }}</a></h3>
                            <p>{{ \Illuminate\Support\Str::limit($item->deskripsi, 105) }}</p>
                            <div class="items-card-footer">
                                <span>{{ $item->created_at->format('d M Y') }}</span>
                                @auth
                                    @if (auth()->user()->role === 'student' && $alreadyClaimed)
                                        <span class="claim-status">Sudah diajukan</span>
                                    @elseif (auth()->user()->role === 'student')
                                        <a class="button button-primary" href="{{ route('claims.create', $item) }}">Ajukan klaim</a>
                                    @endif
                                @else
                                    <a class="button button-secondary" href="{{ route('login') }}">Masuk untuk klaim</a>
                                @endauth
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($items->hasPages())
                <nav class="items-pagination" aria-label="Halaman barang temuan">{{ $items->links() }}</nav>
            @endif
        @else
            <div class="items-empty-state">
                <span aria-hidden="true">⌕</span>
                <h2>Belum ada barang temuan</h2>
                <p>Barang temuan yang bisa diklaim akan muncul di sini setelah dicatat admin.</p>
            </div>
        @endif

        <div class="feature-note">
            <span class="feature-note-icon" aria-hidden="true">i</span>
            <p>Jelaskan ciri khusus yang tidak tercantum di halaman barang. Bukti klaim hanya dapat dilihat admin dan tidak ditampilkan kepada pengguna lain.</p>
        </div>
    @endif
</section>
@endsection
