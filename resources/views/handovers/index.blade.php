@extends('layouts.app')

@section('title', 'Serah Terima | FindIt Kampus')

@section('content')
<section class="feature-page handover-page">
    @include('items._messages')
    <header class="page-header">
        <div>
            <p class="eyebrow">ADMINISTRASI <span class="eyebrow-dot"></span> SERAH TERIMA</p>
            <h1>Riwayat serah terima</h1>
            <p>Dokumentasi pengembalian barang kepada pemilik, tersimpan rapi dalam berita acara.</p>
        </div>
        @if (auth()->check() && auth()->user()->role === 'admin')
            <button class="button button-primary" type="button" data-dialog-open="handover-dialog">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v14m-7-7h14"/></svg>
                Catat serah terima
            </button>
        @endif
    </header>

    <div class="handover-stat-grid" aria-label="Ringkasan serah terima">
        <article class="metric-card">
            <span class="metric-label">Total berita acara</span>
            <strong class="metric-value">{{ number_format($stats['total']) }}</strong>
            <span class="metric-foot">Catatan tersimpan</span>
        </article>
        <article class="metric-card">
            <span class="metric-icon metric-icon--green" aria-hidden="true">✓</span>
            <span class="metric-label">Selesai diserahkan</span>
            <strong class="metric-value">{{ number_format($stats['completed']) }}</strong>
            <span class="metric-foot">Barang telah diterima</span>
        </article>
        <article class="metric-card">
            <span class="metric-icon metric-icon--amber" aria-hidden="true">↺</span>
            <span class="metric-label">Dibatalkan</span>
            <strong class="metric-value">{{ number_format($stats['cancelled']) }}</strong>
            <span class="metric-foot">Tidak dilanjutkan</span>
        </article>
    </div>

    <section class="surface-panel records-panel" aria-labelledby="handover-list-title">
        <div class="panel-heading records-heading">
            <div>
                <p class="panel-kicker">ARSIP DIGITAL</p>
                <h2 id="handover-list-title">Berita acara</h2>
            </div>
            <form class="records-search" role="search" onsubmit="return false">
                <label class="sr-only" for="handover-search">Cari berita acara</label>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>
                <input id="handover-search" type="search" placeholder="Cari kode, barang, penerima…" data-record-search>
            </form>
        </div>

        <div class="record-filters" role="group" aria-label="Filter status serah terima">
            <button class="filter-chip is-selected" type="button" data-record-filter="all" aria-pressed="true">Semua</button>
            <button class="filter-chip" type="button" data-record-filter="completed" aria-pressed="false">Diserahkan</button>
            <button class="filter-chip" type="button" data-record-filter="cancelled" aria-pressed="false">Dibatalkan</button>
        </div>

        <div class="responsive-table-wrap">
            <table class="data-table handover-table">
                <thead>
                    <tr>
                        <th scope="col">Kode BAST</th>
                        <th scope="col">Barang</th>
                        <th scope="col">Penerima</th>
                        <th scope="col">Waktu &amp; lokasi</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="sr-only">Detail</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($handovers as $handover)
                        <tr data-record-row data-status="{{ $handover->status }}" data-search="{{ strtolower($handover->handover_code.' '.$handover->item_name.' '.$handover->recipient_name.' '.$handover->recipient_identity) }}">
                            <td data-label="Kode BAST">
                                <span class="table-primary">{{ $handover->handover_code }}</span>
                                <span class="table-secondary">Petugas: {{ $handover->officer?->name ?? 'Admin kampus' }}</span>
                            </td>
                            <td data-label="Barang"><span class="table-primary">{{ $handover->item_name }}</span></td>
                            <td data-label="Penerima">
                                <span class="table-primary">{{ $handover->recipient_name }}</span>
                                <span class="table-secondary">{{ $handover->recipient_identity }}{{ $handover->recipient_phone ? ' · '.$handover->recipient_phone : '' }}</span>
                            </td>
                            <td data-label="Waktu & lokasi">
                                <span class="table-primary">{{ $handover->handover_date->format('d M Y, H:i') }}</span>
                                <span class="table-secondary">{{ $handover->handover_location }}</span>
                            </td>
                            <td data-label="Status">
                                <span class="status-badge status-badge--{{ $handover->status }}">{{ $handover->status === 'completed' ? 'Diserahkan' : 'Dibatalkan' }}</span>
                            </td>
                            <td data-label="Detail">
                                <details class="bast-details">
                                    <summary class="button button-small button-secondary">Lihat BAST</summary>
                                    <article class="bast-sheet">
                                        <div class="bast-sheet-heading">
                                            <span class="brand-mark brand-mark--small" aria-hidden="true">F</span>
                                            <div><small>FINDIT KAMPUS · UN PGRI KEDIRI</small><h3>Berita Acara Serah Terima</h3></div>
                                        </div>
                                        <p class="bast-code">{{ $handover->handover_code }}</p>
                                        <dl class="bast-data">
                                            <div><dt>Barang</dt><dd>{{ $handover->item_name }}</dd></div>
                                            <div><dt>Penerima</dt><dd>{{ $handover->recipient_name }} · {{ $handover->recipient_identity }}</dd></div>
                                            <div><dt>Kontak</dt><dd>{{ $handover->recipient_phone ?: 'Tidak dicantumkan' }}</dd></div>
                                            <div><dt>Waktu</dt><dd>{{ $handover->handover_date->format('d M Y, H:i') }}</dd></div>
                                            <div><dt>Lokasi</dt><dd>{{ $handover->handover_location }}</dd></div>
                                            <div><dt>Petugas</dt><dd>{{ $handover->officer?->name ?? 'Admin kampus' }}</dd></div>
                                            <div><dt>Catatan</dt><dd>{{ $handover->notes ?: 'Tidak ada catatan tambahan.' }}</dd></div>
                                        </dl>
                                        <div class="bast-signatures">
                                            <div>Petugas penyerah<span></span><strong>{{ $handover->officer?->name ?? 'Admin kampus' }}</strong></div>
                                            <div>Penerima barang<span></span><strong>{{ $handover->recipient_name }}</strong></div>
                                        </div>
                                        <button class="button button-secondary bast-print-button" type="button" data-print-bast>Cetak berita acara</button>
                                    </article>
                                </details>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state empty-state--compact">
                                    <span class="empty-state-icon" aria-hidden="true">↗</span>
                                    <h3>Belum ada serah terima tersimpan</h3>
                                    <p>Berita acara yang dicatat admin akan tampil di sini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="empty-state empty-state--compact" data-record-empty hidden>
                <h3>Tidak ada hasil yang cocok</h3>
                <p>Coba ubah kata pencarian atau filter status.</p>
            </div>
        </div>
        @if ($handovers->hasPages())
            <div class="items-pagination">{{ $handovers->links() }}</div>
        @endif
    </section>
</section>

@if (auth()->check() && auth()->user()->role === 'admin')
    <dialog class="app-dialog" id="handover-dialog" aria-labelledby="handover-dialog-title" @if ($errors->any()) data-auto-open @endif>
        <form class="dialog-card" action="{{ route('handovers.store') }}" method="POST">
            @csrf
            <div class="dialog-heading">
                <div><p class="panel-kicker">ARSIP DIGITAL</p><h2 id="handover-dialog-title">Catat serah terima</h2></div>
                <button class="icon-button" type="button" data-dialog-close aria-label="Tutup form">&times;</button>
            </div>
            <p class="dialog-intro">Catat identitas barang dan penerima. Nomor berita acara dibuat otomatis saat disimpan.</p>
            <div class="form-grid">
                <label class="form-field form-field--wide">
                    <span>Nama barang <b>*</b></span>
                    <input type="text" name="item_name" value="{{ old('item_name') }}" maxlength="255" placeholder="Contoh: Dompet kulit cokelat" required>
                    @error('item_name') <small>{{ $message }}</small> @enderror
                </label>
                <label class="form-field">
                    <span>Nama penerima <b>*</b></span>
                    <input type="text" name="recipient_name" value="{{ old('recipient_name') }}" maxlength="255" required>
                    @error('recipient_name') <small>{{ $message }}</small> @enderror
                </label>
                <label class="form-field">
                    <span>NIM / NIP / NIK <b>*</b></span>
                    <input type="text" name="recipient_identity" value="{{ old('recipient_identity') }}" maxlength="255" required>
                    @error('recipient_identity') <small>{{ $message }}</small> @enderror
                </label>
                <label class="form-field">
                    <span>Nomor telepon</span>
                    <input type="tel" name="recipient_phone" value="{{ old('recipient_phone') }}" maxlength="30" placeholder="Opsional">
                    @error('recipient_phone') <small>{{ $message }}</small> @enderror
                </label>
                <label class="form-field">
                    <span>Lokasi serah terima <b>*</b></span>
                    <input type="text" name="handover_location" value="{{ old('handover_location', 'Pos Keamanan Utama Kampus') }}" maxlength="255" required>
                    @error('handover_location') <small>{{ $message }}</small> @enderror
                </label>
                <label class="form-field form-field--wide">
                    <span>Catatan kondisi / kelengkapan</span>
                    <textarea name="notes" rows="3" placeholder="Informasi tambahan saat barang diserahkan">{{ old('notes') }}</textarea>
                    @error('notes') <small>{{ $message }}</small> @enderror
                </label>
            </div>
            <div class="dialog-actions">
                <button class="button button-secondary" type="button" data-dialog-close>Batal</button>
                <button class="button button-primary" type="submit">Simpan berita acara</button>
            </div>
        </form>
    </dialog>
@endif
@endsection
