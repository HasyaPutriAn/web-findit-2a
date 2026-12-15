@extends('layouts.app')

@section('title', 'Klaim Barang | FindIt Kampus')

@section('content')
@php
    $defaultClaims = [
        [
            'id' => 'KLM-2026-001',
            'item_name' => 'Dompet Kulit Cokelat (Berisi KTM & STNK)',
            'found_location' => 'Gedung Kuliah Bersama Lt. 2',
            'claimant_name' => 'Rizky Pratama',
            'claimant_identity' => '2513020041',
            'claimant_phone' => '081234567890',
            'claim_date' => '10 Des 2026, 13:20',
            'proof_description' => 'Di dalam dompet terdapat KTM atas nama Rizky Pratama Prodi Sistem Informasi dan gantungan kunci kecil warna biru.',
            'status' => 'approved',
        ],
        [
            'id' => 'KLM-2026-002',
            'item_name' => 'Charger Laptop ASUS Type-C 65W',
            'found_location' => 'Perpustakaan Pusat · Meja Baca Timur',
            'claimant_name' => 'Nadia Putri Lestari',
            'claimant_identity' => '2513020019',
            'claimant_phone' => '085712349876',
            'claim_date' => '11 Des 2026, 09:15',
            'proof_description' => 'Ada stiker nama kecil di bagian adaptor dekat kabel colokan.',
            'status' => 'pending',
        ],
        [
            'id' => 'KLM-2026-003',
            'item_name' => 'Tumbler Stainless Hitam 500ml',
            'found_location' => 'Kantin Teknik',
            'claimant_name' => 'Dimas Saputra',
            'claimant_identity' => '2513020088',
            'claimant_phone' => '082198765432',
            'claim_date' => '09 Des 2026, 16:05',
            'proof_description' => 'Tutup botol tergores di sisi kanan, namun ciri warna tidak sesuai dengan barang temuan.',
            'status' => 'rejected',
        ],
    ];

    $claimsList = collect($claims ?? $defaultClaims)->map(function ($row) {
        return (object) (is_array($row) ? $row : $row->toArray());
    });
@endphp

<style>
    .clm-header { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 16px; margin-bottom: 28px; }
    .clm-btn { display: inline-flex; align-items: center; gap: 8px; padding: 11px 18px; border-radius: 10px; font-size: 0.9rem; font-weight: 600; text-decoration: none; border: 1px solid transparent; cursor: pointer; transition: 150ms ease; }
    .clm-btn-primary { background: #168276; color: #fff; }
    .clm-btn-primary:hover { background: #126b61; }
    .clm-btn-outline { background: #fff; color: #172b3a; border-color: #dce6e8; }
    .clm-btn-outline:hover { border-color: #168276; color: #168276; }
    .clm-btn-sm { padding: 7px 12px; font-size: 0.82rem; }
    .clm-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-bottom: 24px; }
    .clm-stat { background: #fff; border: 1px solid #dce6e8; border-radius: 14px; padding: 20px; box-shadow: 0 8px 24px rgb(18 59 80 / 4%); }
    .clm-stat-label { font-size: 0.82rem; color: #60737e; font-weight: 600; }
    .clm-stat-val { font-size: 1.85rem; font-weight: 800; color: #123b50; margin-top: 6px; }
    .clm-toolbar { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px; }
    .clm-tabs { display: flex; flex-wrap: wrap; gap: 8px; }
    .clm-tab { padding: 8px 14px; border-radius: 999px; border: 1px solid #dce6e8; background: #fff; color: #60737e; font-size: 0.85rem; font-weight: 600; cursor: pointer; }
    .clm-tab.active { background: #123b50; color: #fff; border-color: #123b50; }
    .clm-search { padding: 10px 14px; border: 1px solid #dce6e8; border-radius: 10px; font-size: 0.9rem; background: #fff; color: #172b3a; min-width: 260px; }
    .clm-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
    .clm-card { background: #fff; border: 1px solid #dce6e8; border-radius: 14px; padding: 22px; box-shadow: 0 8px 24px rgb(18 59 80 / 4%); display: flex; flex-direction: column; justify-content: space-between; gap: 16px; }
    .clm-card-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; }
    .clm-code { font-family: ui-monospace, monospace; font-size: 0.82rem; font-weight: 700; color: #60737e; }
    .clm-badge { display: inline-block; padding: 4px 11px; border-radius: 999px; font-size: 0.78rem; font-weight: 700; white-space: nowrap; }
    .clm-badge-pending { background: #fef3c7; color: #92400e; }
    .clm-badge-approved { background: #d1fae5; color: #065f46; }
    .clm-badge-rejected { background: #fee2e2; color: #991b1b; }
    .clm-title { margin: 8px 0 4px; font-size: 1.12rem; color: #123b50; }
    .clm-meta { font-size: 0.85rem; color: #60737e; margin: 0; }
    .clm-proof-box { background: #f8fafb; border: 1px solid #e6eef0; border-radius: 10px; padding: 12px 14px; font-size: 0.88rem; color: #172b3a; line-height: 1.5; }
    .clm-claimant { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px; font-size: 0.84rem; color: #60737e; border-top: 1px solid #eef3f4; padding-top: 12px; }
    .clm-actions { display: flex; flex-wrap: wrap; gap: 8px; }
    .clm-empty { display: none; text-align: center; padding: 36px 20px; background: #fff; border: 1px solid #dce6e8; border-radius: 14px; color: #60737e; margin-top: 18px; }
    .clm-modal-backdrop { position: fixed; inset: 0; background: rgb(18 59 80 / 50%); display: none; align-items: center; justify-content: center; padding: 20px; z-index: 50; }
    .clm-modal-backdrop.open { display: flex; }
    .clm-modal { background: #fff; border-radius: 16px; max-width: 540px; width: 100%; padding: 26px; border: 1px solid #dce6e8; box-shadow: 0 20px 40px rgb(18 59 80 / 20%); }
    .clm-modal-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
    .clm-modal-head h3 { margin: 0; font-size: 1.2rem; color: #123b50; }
    .clm-close { background: none; border: none; font-size: 1.4rem; color: #60737e; cursor: pointer; }
    .clm-field, .clm-textarea { width: 100%; padding: 10px 12px; border: 1px solid #dce6e8; border-radius: 10px; font-size: 0.9rem; font-family: inherit; box-sizing: border-box; margin-top: 5px; margin-bottom: 14px; }
    .clm-label { font-size: 0.84rem; font-weight: 700; color: #172b3a; }
    @media (max-width: 768px) { .clm-stats, .clm-grid { grid-template-columns: 1fr; } .clm-search { width: 100%; } }
</style>

<div class="clm-header">
    <section class="page-heading" style="margin-bottom: 0;">
        <p class="eyebrow">MODUL KLAIM BARANG</p>
        <h1>Pengajuan &amp; Verifikasi Klaim</h1>
        <p>Daftar klaim kepemilikan barang temuan kampus beserta status verifikasi sebelum proses serah terima.</p>
    </section>
    <button type="button" class="clm-btn clm-btn-primary" onclick="openClaimForm()">+ Ajukan Klaim Barang</button>
</div>

<div class="clm-stats">
    <div class="clm-stat">
        <div class="clm-stat-label">Menunggu Verifikasi</div>
        <div class="clm-stat-val" id="statPending">{{ $claimsList->where('status', 'pending')->count() }}</div>
    </div>
    <div class="clm-stat">
        <div class="clm-stat-label">Disetujui (Siap Serah Terima)</div>
        <div class="clm-stat-val" id="statApproved">{{ $claimsList->where('status', 'approved')->count() }}</div>
    </div>
    <div class="clm-stat">
        <div class="clm-stat-label">Ditolak</div>
        <div class="clm-stat-val" id="statRejected">{{ $claimsList->where('status', 'rejected')->count() }}</div>
    </div>
</div>

<div class="clm-toolbar">
    <div class="clm-tabs">
        <button type="button" class="clm-tab active" data-filter="all" onclick="filterClaims('all', this)">Semua Klaim</button>
        <button type="button" class="clm-tab" data-filter="pending" onclick="filterClaims('pending', this)">Menunggu Verifikasi</button>
        <button type="button" class="clm-tab" data-filter="approved" onclick="filterClaims('approved', this)">Disetujui</button>
        <button type="button" class="clm-tab" data-filter="rejected" onclick="filterClaims('rejected', this)">Ditolak</button>
    </div>
    <input type="text" id="claimSearch" class="clm-search" placeholder="Cari barang, pengklaim, atau NIM..." oninput="searchClaims()">
</div>

<div class="clm-grid" id="claimsGrid">
    @foreach ($claimsList as $claim)
        <article
            class="clm-card"
            data-status="{{ $claim->status }}"
            data-search="{{ strtolower($claim->id . ' ' . $claim->item_name . ' ' . $claim->claimant_name . ' ' . $claim->claimant_identity) }}"
        >
            <div>
                <div class="clm-card-top">
                    <span class="clm-code">{{ $claim->id }} · {{ $claim->claim_date }}</span>
                    @if ($claim->status === 'approved')
                        <span class="clm-badge clm-badge-approved">Disetujui</span>
                    @elseif ($claim->status === 'rejected')
                        <span class="clm-badge clm-badge-rejected">Ditolak</span>
                    @else
                        <span class="clm-badge clm-badge-pending">Menunggu Verifikasi</span>
                    @endif
                </div>

                <h2 class="clm-title">{{ $claim->item_name }}</h2>
                <p class="clm-meta">Lokasi ditemukan: <strong>{{ $claim->found_location }}</strong></p>

                <div class="clm-proof-box" style="margin-top: 12px;">
                    <strong>Ciri / Bukti Kepemilikan:</strong><br>
                    {{ $claim->proof_description }}
                </div>
            </div>

            <div>
                <div class="clm-claimant">
                    <span>Pengklaim: <strong>{{ $claim->claimant_name }}</strong> ({{ $claim->claimant_identity }})</span>
                    <span>{{ $claim->claimant_phone }}</span>
                </div>

                <div class="clm-actions" style="margin-top: 12px;">
                    <button
                        type="button"
                        class="clm-btn clm-btn-outline clm-btn-sm"
                        onclick='showClaimDetail(@json($claim))'
                    >
                        Detail Klaim
                    </button>

                    @if ($claim->status === 'approved')
                        <a href="{{ route('handovers.index') }}" class="clm-btn clm-btn-primary clm-btn-sm">
                            Lanjut Serah Terima &rarr;
                        </a>
                    @endif
                </div>
            </div>
        </article>
    @endforeach
</div>

<div class="clm-empty" id="claimEmpty">
    Tidak ada data klaim yang sesuai dengan filter atau kata kunci pencarian.
</div>

{{-- Modal Detail Klaim --}}
<div class="clm-modal-backdrop" id="detailModal" onclick="if(event.target===this) closeModal('detailModal')">
    <div class="clm-modal">
        <div class="clm-modal-head">
            <h3 id="modalTitle">Detail Klaim</h3>
            <button type="button" class="clm-close" onclick="closeModal('detailModal')">&times;</button>
        </div>
        <div id="modalBody" style="font-size: 0.92rem; line-height: 1.6; color: #172b3a;"></div>
    </div>
</div>

{{-- Modal Form Pengajuan Klaim --}}
<div class="clm-modal-backdrop" id="formModal" onclick="if(event.target===this) closeModal('formModal')">
    <div class="clm-modal">
        <div class="clm-modal-head">
            <h3>Form Pengajuan Klaim Barang</h3>
            <button type="button" class="clm-close" onclick="closeModal('formModal')">&times;</button>
        </div>
        <form onsubmit="submitDemoClaim(event)">
            <label class="clm-label">Nama Barang yang Diklaim *</label>
            <input type="text" id="newItemName" class="clm-field" placeholder="Contoh: Kunci Motor Honda + Gantungan" required>

            <label class="clm-label">Nama Lengkap Pengklaim *</label>
            <input type="text" id="newClaimantName" class="clm-field" placeholder="Nama lengkap mahasiswa/staf" required>

            <label class="clm-label">NIM / NIP / NIK *</label>
            <input type="text" id="newClaimantId" class="clm-field" placeholder="Contoh: 2513020013" required>

            <label class="clm-label">Nomor WhatsApp *</label>
            <input type="text" id="newClaimantPhone" class="clm-field" placeholder="08xxxxxxxxxx" required>

            <label class="clm-label">Ciri Khusus / Bukti Kepemilikan *</label>
            <textarea id="newProofDesc" rows="3" class="clm-textarea" placeholder="Jelaskan ciri spesifik barang atau isi di dalamnya..." required></textarea>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="clm-btn clm-btn-outline" onclick="closeModal('formModal')">Batal</button>
                <button type="submit" class="clm-btn clm-btn-primary">Kirim Pengajuan Klaim</button>
            </div>
        </form>
    </div>
</div>

<script>
    let activeStatus = 'all';

    function applyClaimFilters() {
        const keyword = document.getElementById('claimSearch').value.toLowerCase().trim();
        const cards = document.querySelectorAll('#claimsGrid .clm-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const matchStatus = activeStatus === 'all' || card.dataset.status === activeStatus;
            const matchSearch = !keyword || card.dataset.search.includes(keyword);
            const show = matchStatus && matchSearch;
            card.style.display = show ? 'flex' : 'none';
            if (show) visibleCount++;
        });

        document.getElementById('claimEmpty').style.display = visibleCount === 0 ? 'block' : 'none';
    }

    function filterClaims(status, btn) {
        activeStatus = status;
        document.querySelectorAll('.clm-tab').forEach(t => t.classList.remove('active'));
        btn.classList.add('active');
        applyClaimFilters();
    }

    function searchClaims() {
        applyClaimFilters();
    }

    function showClaimDetail(claim) {
        const statusText = {
            approved: 'Disetujui (Siap Serah Terima)',
            rejected: 'Ditolak',
            pending: 'Menunggu Verifikasi Petugas'
        }[claim.status] || claim.status;

        document.getElementById('modalTitle').textContent = claim.id + ' · Detail Klaim';
        document.getElementById('modalBody').innerHTML = `
            <p><strong>Barang:</strong> ${claim.item_name}</p>
            <p><strong>Lokasi Temuan:</strong> ${claim.found_location}</p>
            <p><strong>Pengklaim:</strong> ${claim.claimant_name} (${claim.claimant_identity})</p>
            <p><strong>Kontak:</strong> ${claim.claimant_phone || '-'}</p>
            <p><strong>Status:</strong> ${statusText}</p>
            <div class="clm-proof-box"><strong>Bukti Kepemilikan:</strong><br>${claim.proof_description}</div>
        `;
        document.getElementById('detailModal').classList.add('open');
    }

    function openClaimForm() {
        document.getElementById('formModal').classList.add('open');
    }

    function closeModal(id) {
        document.getElementById(id).classList.remove('open');
    }

    function submitDemoClaim(e) {
        e.preventDefault();
        const item = document.getElementById('newItemName').value;
        const name = document.getElementById('newClaimantName').value;
        const nim = document.getElementById('newClaimantId').value;
        const phone = document.getElementById('newClaimantPhone').value;
        const proof = document.getElementById('newProofDesc').value;
        const code = 'KLM-2026-' + String(Math.floor(100 + Math.random() * 900));

        const card = document.createElement('article');
        card.className = 'clm-card';
        card.dataset.status = 'pending';
        card.dataset.search = `${code} ${item} ${name} ${nim}`.toLowerCase();
        card.innerHTML = `
            <div>
                <div class="clm-card-top">
                    <span class="clm-code">${code} · Baru saja</span>
                    <span class="clm-badge clm-badge-pending">Menunggu Verifikasi</span>
                </div>
                <h2 class="clm-title">${item}</h2>
                <p class="clm-meta">Lokasi ditemukan: <strong>Pos Keamanan Kampus</strong></p>
                <div class="clm-proof-box" style="margin-top: 12px;">
                    <strong>Ciri / Bukti Kepemilikan:</strong><br>${proof}
                </div>
            </div>
            <div>
                <div class="clm-claimant">
                    <span>Pengklaim: <strong>${name}</strong> (${nim})</span>
                    <span>${phone}</span>
                </div>
            </div>
        `;

        document.getElementById('claimsGrid').prepend(card);
        const pendingEl = document.getElementById('statPending');
        pendingEl.textContent = parseInt(pendingEl.textContent || '0', 10) + 1;
        e.target.reset();
        closeModal('formModal');
        applyClaimFilters();
    }
</script>
@endsection