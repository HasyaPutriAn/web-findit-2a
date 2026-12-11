@extends('layouts.app')

@section('title', 'Serah Terima | FINDIT-KAMPUS')

@section('content')
@php
    $defaultHandovers = [
        [
            'handover_code' => 'BAST-20261210-A8K2',
            'item_name' => 'Dompet Kulit Cokelat (Berisi KTM & STNK)',
            'recipient_name' => 'Rizky Pratama',
            'recipient_identity' => '2513020041',
            'recipient_phone' => '081234567890',
            'handover_location' => 'Pos Keamanan Utama Kampus',
            'handover_date' => '10 Des 2026, 14:15',
            'officer_name' => 'Petugas Keamanan Kampus',
            'notes' => 'Barang diterima lengkap beserta KTM dan STNK setelah verifikasi identitas.',
            'status' => 'completed',
        ],
        [
            'handover_code' => 'BAST-20261209-F4M9',
            'item_name' => 'Kunci Motor Honda + Gantungan Biru',
            'recipient_name' => 'Aulia Rahman',
            'recipient_identity' => '2513020027',
            'recipient_phone' => '085643218765',
            'handover_location' => 'Ruang Layanan Kemahasiswaan',
            'handover_date' => '09 Des 2026, 11:30',
            'officer_name' => 'Admin FINDIT',
            'notes' => 'Diserahkan langsung kepada pemilik setelah menunjukkan STNK motor.',
            'status' => 'completed',
        ],
        [
            'handover_code' => 'BAST-20261208-C1P7',
            'item_name' => 'Flashdisk SanDisk 32GB Hitam',
            'recipient_name' => 'Bagas Prakoso',
            'recipient_identity' => '2513020063',
            'recipient_phone' => '082211334455',
            'handover_location' => 'Pos Keamanan Utama Kampus',
            'handover_date' => '08 Des 2026, 16:00',
            'officer_name' => 'Petugas Keamanan Kampus',
            'notes' => 'Dibatalkan karena penerima salah mengidentifikasi isi folder.',
            'status' => 'cancelled',
        ],
    ];

    $rawItems = ($handovers ?? null) instanceof \Illuminate\Contracts\Pagination\Paginator
        ? $handovers->items()
        : ($handovers ?? $defaultHandovers);

    $handoverList = collect($rawItems)->map(function ($row) {
        $isModel = is_object($row) && method_exists($row, 'toArray');
        $data = is_array($row) ? $row : ($isModel ? $row->toArray() : (array) $row);

        if ($isModel && isset($row->officer)) {
            $data['officer_name'] = $row->officer->name;
        }
        if ($isModel && isset($row->handover_date) && $row->handover_date instanceof \Carbon\CarbonInterface) {
            $data['handover_date'] = $row->handover_date->format('d M Y, H:i');
        }

        return (object) $data;
    });
@endphp

<style>
    .hnd-header { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 16px; margin-bottom: 28px; }
    .hnd-btn { display: inline-flex; align-items: center; gap: 8px; padding: 11px 18px; border-radius: 10px; font-size: 0.9rem; font-weight: 600; text-decoration: none; border: 1px solid transparent; cursor: pointer; transition: 150ms ease; }
    .hnd-btn-primary { background: #168276; color: #fff; }
    .hnd-btn-primary:hover { background: #126b61; }
    .hnd-btn-outline { background: #fff; color: #172b3a; border-color: #dce6e8; }
    .hnd-btn-outline:hover { border-color: #168276; color: #168276; }
    .hnd-btn-sm { padding: 7px 12px; font-size: 0.82rem; }
    .hnd-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-bottom: 24px; }
    .hnd-stat { background: #fff; border: 1px solid #dce6e8; border-radius: 14px; padding: 20px; box-shadow: 0 8px 24px rgb(18 59 80 / 4%); }
    .hnd-stat-label { font-size: 0.82rem; color: #60737e; font-weight: 600; }
    .hnd-stat-val { font-size: 1.85rem; font-weight: 800; color: #123b50; margin-top: 6px; }
    .hnd-toolbar { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px; }
    .hnd-tabs { display: flex; flex-wrap: wrap; gap: 8px; }
    .hnd-tab { padding: 8px 14px; border-radius: 999px; border: 1px solid #dce6e8; background: #fff; color: #60737e; font-size: 0.85rem; font-weight: 600; cursor: pointer; }
    .hnd-tab.active { background: #123b50; color: #fff; border-color: #123b50; }
    .hnd-search { padding: 10px 14px; border: 1px solid #dce6e8; border-radius: 10px; font-size: 0.9rem; background: #fff; color: #172b3a; min-width: 260px; }
    .hnd-card { background: #fff; border: 1px solid #dce6e8; border-radius: 14px; overflow: hidden; box-shadow: 0 8px 24px rgb(18 59 80 / 4%); }
    .hnd-table-wrap { overflow-x: auto; }
    .hnd-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem; }
    .hnd-table th { background: #f8fafb; color: #60737e; font-weight: 700; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.05em; padding: 14px 16px; border-bottom: 1px solid #dce6e8; }
    .hnd-table td { padding: 14px 16px; border-bottom: 1px solid #eef3f4; vertical-align: middle; }
    .hnd-table tr:last-child td { border-bottom: none; }
    .hnd-code { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-weight: 700; color: #123b50; font-size: 0.84rem; }
    .hnd-sub { display: block; font-size: 0.8rem; color: #60737e; margin-top: 2px; }
    .hnd-badge { display: inline-block; padding: 4px 11px; border-radius: 999px; font-size: 0.78rem; font-weight: 700; white-space: nowrap; }
    .hnd-badge-completed { background: #d1fae5; color: #065f46; }
    .hnd-badge-cancelled { background: #fee2e2; color: #991b1b; }
    .hnd-modal-backdrop { position: fixed; inset: 0; background: rgb(18 59 80 / 50%); display: none; align-items: center; justify-content: center; padding: 20px; z-index: 50; }
    .hnd-modal-backdrop.open { display: flex; }
    .hnd-modal { background: #fff; border-radius: 16px; max-width: 620px; width: 100%; max-height: 90vh; overflow-y: auto; padding: 26px; border: 1px solid #dce6e8; box-shadow: 0 20px 40px rgb(18 59 80 / 20%); }
    .hnd-modal-head { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eef3f4; padding-bottom: 14px; margin-bottom: 18px; }
    .hnd-modal-head h3 { margin: 0; font-size: 1.2rem; color: #123b50; }
    .hnd-close { background: none; border: none; font-size: 1.5rem; color: #60737e; cursor: pointer; line-height: 1; }
    .hnd-form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .hnd-full { grid-column: 1 / -1; }
    .hnd-label { display: block; font-size: 0.84rem; font-weight: 700; color: #172b3a; margin-bottom: 5px; }
    .hnd-field, .hnd-textarea { width: 100%; padding: 10px 12px; border: 1px solid #dce6e8; border-radius: 10px; font-size: 0.9rem; font-family: inherit; box-sizing: border-box; }
    .hnd-field:focus, .hnd-textarea:focus { outline: none; border-color: #168276; }
    .hnd-bast-box { background: #f8fafb; border: 1px solid #e6eef0; border-radius: 12px; padding: 16px; margin-bottom: 14px; font-size: 0.9rem; line-height: 1.6; }
    .hnd-sign { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-top: 24px; text-align: center; font-size: 0.88rem; }
    .hnd-sign-space { height: 54px; }
    @media (max-width: 768px) {
        .hnd-stats, .hnd-form-grid, .hnd-sign { grid-template-columns: 1fr; }
        .hnd-search { width: 100%; }
    }
    @media print {
        body * { visibility: hidden; }
        #bastModal, #bastModal * { visibility: visible; }
        #bastModal { position: absolute; inset: 0; background: #fff; padding: 0; }
        #bastModal .hnd-no-print { display: none !important; }
        #bastModal .hnd-modal { box-shadow: none; border: none; max-width: 100%; }
    }
</style>

<div class="hnd-header">
    <section class="page-heading" style="margin-bottom: 0;">
        <p class="eyebrow">MODUL SEVA</p>
        <h1>Serah Terima Barang</h1>
        <p>Pencatatan proses penyerahan barang temuan kampus dan arsip Berita Acara Serah Terima (BAST).</p>
    </section>
    <button type="button" class="hnd-btn hnd-btn-primary" onclick="openModal('createHandoverModal')">+ Catat Serah Terima</button>
</div>

<div class="hnd-stats">
    <div class="hnd-stat">
        <div class="hnd-stat-label">Total Berita Acara</div>
        <div class="hnd-stat-val" id="statTotal">{{ $handoverList->count() }}</div>
    </div>
    <div class="hnd-stat">
        <div class="hnd-stat-label">Sudah Diserahkan</div>
        <div class="hnd-stat-val" id="statCompleted">{{ $handoverList->where('status', 'completed')->count() }}</div>
    </div>
    <div class="hnd-stat">
        <div class="hnd-stat-label">Dibatalkan</div>
        <div class="hnd-stat-val" id="statCancelled">{{ $handoverList->where('status', 'cancelled')->count() }}</div>
    </div>
</div>

<div class="hnd-toolbar">
    <div class="hnd-tabs">
        <button type="button" class="hnd-tab active" onclick="filterHandovers('all', this)">Semua</button>
        <button type="button" class="hnd-tab" onclick="filterHandovers('completed', this)">Diserahkan</button>
        <button type="button" class="hnd-tab" onclick="filterHandovers('cancelled', this)">Dibatalkan</button>
    </div>
    <input type="text" id="handoverSearch" class="hnd-search" placeholder="Cari kode BAST, barang, penerima, atau NIM..." oninput="applyHandoverFilters()">
</div>

<div class="hnd-card">
    <div class="hnd-table-wrap">
        <table class="hnd-table">
            <thead>
                <tr>
                    <th>Kode BAST</th>
                    <th>Barang</th>
                    <th>Penerima</th>
                    <th>Waktu &amp; Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="handoverTableBody">
                @foreach ($handoverList as $item)
                    <tr
                        data-status="{{ $item->status }}"
                        data-search="{{ strtolower(($item->handover_code ?? '') . ' ' . ($item->item_name ?? '') . ' ' . ($item->recipient_name ?? '') . ' ' . ($item->recipient_identity ?? '')) }}"
                    >
                        <td>
                            <span class="hnd-code">{{ $item->handover_code }}</span>
                            <span class="hnd-sub">Petugas: {{ $item->officer_name ?? 'Admin Kampus' }}</span>
                        </td>
                        <td>
                            <strong>{{ $item->item_name }}</strong>
                        </td>
                        <td>
                            <strong>{{ $item->recipient_name }}</strong>
                            <span class="hnd-sub">ID: {{ $item->recipient_identity }} {{ !empty($item->recipient_phone) ? '· ' . $item->recipient_phone : '' }}</span>
                        </td>
                        <td>
                            {{ $item->handover_date }}
                            <span class="hnd-sub">{{ $item->handover_location }}</span>
                        </td>
                        <td>
                            @if ($item->status === 'completed')
                                <span class="hnd-badge hnd-badge-completed">Diserahkan</span>
                            @else
                                <span class="hnd-badge hnd-badge-cancelled">Dibatalkan</span>
                            @endif
                        </td>
                        <td>
                            <button
                                type="button"
                                class="hnd-btn hnd-btn-outline hnd-btn-sm"
                                onclick='showBastDetail(@json($item))'
                            >
                                Lihat BAST
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="empty-state" id="handoverEmpty" style="display: none; margin-top: 16px;">
    Tidak ada data serah terima yang sesuai dengan filter atau kata kunci pencarian.
</div>

{{-- Modal Detail & Cetak Berita Acara Serah Terima --}}
<div class="hnd-modal-backdrop" id="bastModal" onclick="if(event.target===this) closeModal('bastModal')">
    <div class="hnd-modal">
        <div class="hnd-modal-head">
            <div>
                <span class="eyebrow">FINDIT-KAMPUS</span>
                <h3 id="bastTitle">Berita Acara Serah Terima</h3>
            </div>
            <button type="button" class="hnd-close hnd-no-print" onclick="closeModal('bastModal')">&times;</button>
        </div>

        <div id="bastBody"></div>

        <div class="hnd-no-print" style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px;">
            <button type="button" class="hnd-btn hnd-btn-outline" onclick="closeModal('bastModal')">Tutup</button>
            <button type="button" class="hnd-btn hnd-btn-primary" onclick="window.print()">Cetak Berita Acara</button>
        </div>
    </div>
</div>

{{-- Modal Form Catat Serah Terima Baru --}}
<div class="hnd-modal-backdrop" id="createHandoverModal" onclick="if(event.target===this) closeModal('createHandoverModal')">
    <div class="hnd-modal">
        <div class="hnd-modal-head">
            <h3>Form Pencatatan Serah Terima</h3>
            <button type="button" class="hnd-close" onclick="closeModal('createHandoverModal')">&times;</button>
        </div>

        <form onsubmit="submitHandoverPreview(event)">
            <div class="hnd-form-grid">
                <div class="hnd-full">
                    <label class="hnd-label" for="hndItemName">Nama / Deskripsi Barang *</label>
                    <input type="text" id="hndItemName" class="hnd-field" placeholder="Contoh: Dompet kulit cokelat berisi KTM" required>
                </div>

                <div>
                    <label class="hnd-label" for="hndRecipientName">Nama Lengkap Penerima *</label>
                    <input type="text" id="hndRecipientName" class="hnd-field" placeholder="Nama pemilik barang" required>
                </div>

                <div>
                    <label class="hnd-label" for="hndRecipientId">NIM / NIP / NIK Penerima *</label>
                    <input type="text" id="hndRecipientId" class="hnd-field" placeholder="Contoh: 2513020013" required>
                </div>

                <div>
                    <label class="hnd-label" for="hndRecipientPhone">Nomor WhatsApp</label>
                    <input type="text" id="hndRecipientPhone" class="hnd-field" placeholder="08xxxxxxxxxx">
                </div>

                <div>
                    <label class="hnd-label" for="hndLocation">Lokasi Serah Terima *</label>
                    <input type="text" id="hndLocation" class="hnd-field" value="Pos Keamanan Utama Kampus" required>
                </div>

                <div class="hnd-full">
                    <label class="hnd-label" for="hndNotes">Catatan Kondisi / Kelengkapan</label>
                    <textarea id="hndNotes" rows="3" class="hnd-textarea" placeholder="Contoh: Barang diterima dalam kondisi baik setelah verifikasi KTM."></textarea>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px;">
                <button type="button" class="hnd-btn hnd-btn-outline" onclick="closeModal('createHandoverModal')">Batal</button>
                <button type="submit" class="hnd-btn hnd-btn-primary">Simpan Serah Terima</button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentHandoverStatus = 'all';

    function applyHandoverFilters() {
        const keyword = document.getElementById('handoverSearch').value.toLowerCase().trim();
        const rows = document.querySelectorAll('#handoverTableBody tr');
        let visible = 0;

        rows.forEach(row => {
            const matchStatus = currentHandoverStatus === 'all' || row.dataset.status === currentHandoverStatus;
            const matchSearch = !keyword || row.dataset.search.includes(keyword);
            const show = matchStatus && matchSearch;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        document.getElementById('handoverEmpty').style.display = visible === 0 ? 'block' : 'none';
    }

    function filterHandovers(status, btn) {
        currentHandoverStatus = status;
        document.querySelectorAll('.hnd-tab').forEach(tab => tab.classList.remove('active'));
        btn.classList.add('active');
        applyHandoverFilters();
    }

    function openModal(id) {
        document.getElementById(id).classList.add('open');
    }

    function closeModal(id) {
        document.getElementById(id).classList.remove('open');
    }

    function showBastDetail(item) {
        document.getElementById('bastTitle').textContent = item.handover_code;
        document.getElementById('bastBody').innerHTML = `
            <div class="hnd-bast-box">
                <div><strong>Barang:</strong> ${item.item_name}</div>
                <div><strong>Waktu &amp; Lokasi:</strong> ${item.handover_date} · ${item.handover_location}</div>
                <div><strong>Catatan Kondisi:</strong> ${item.notes || '-'}</div>
            </div>
            <div class="hnd-bast-box">
                <div><strong>Penerima:</strong> ${item.recipient_name}</div>
                <div><strong>NIM / NIP / NIK:</strong> ${item.recipient_identity}</div>
                <div><strong>Kontak:</strong> ${item.recipient_phone || '-'}</div>
            </div>
            <div class="hnd-sign">
                <div>
                    <div>Petugas Penyerah,</div>
                    <div class="hnd-sign-space"></div>
                    <strong>( ${item.officer_name || 'Petugas Kampus'} )</strong>
                </div>
                <div>
                    <div>Penerima Barang,</div>
                    <div class="hnd-sign-space"></div>
                    <strong>( ${item.recipient_name} )</strong>
                </div>
            </div>
        `;
        openModal('bastModal');
    }

    function submitHandoverPreview(e) {
        e.preventDefault();
        const itemName = document.getElementById('hndItemName').value;
        const recipientName = document.getElementById('hndRecipientName').value;
        const recipientId = document.getElementById('hndRecipientId').value;
        const recipientPhone = document.getElementById('hndRecipientPhone').value;
        const location = document.getElementById('hndLocation').value;
        const notes = document.getElementById('hndNotes').value;

        const now = new Date();
        const pad = n => String(n).padStart(2, '0');
        const dateCode = `${now.getFullYear()}${pad(now.getMonth() + 1)}${pad(now.getDate())}`;
        const rand = Math.random().toString(36).substring(2, 6).toUpperCase();
        const code = `BAST-${dateCode}-${rand}`;
        const timeText = `${pad(now.getDate())} Des ${now.getFullYear()}, ${pad(now.getHours())}:${pad(now.getMinutes())}`;

        const record = {
            handover_code: code,
            item_name: itemName,
            recipient_name: recipientName,
            recipient_identity: recipientId,
            recipient_phone: recipientPhone,
            handover_location: location,
            handover_date: timeText,
            officer_name: 'Admin Kampus',
            notes: notes,
            status: 'completed'
        };

        const tr = document.createElement('tr');
        tr.dataset.status = 'completed';
        tr.dataset.search = `${code} ${itemName} ${recipientName} ${recipientId}`.toLowerCase();
        tr.innerHTML = `
            <td>
                <span class="hnd-code">${code}</span>
                <span class="hnd-sub">Petugas: Admin Kampus</span>
            </td>
            <td><strong>${itemName}</strong></td>
            <td>
                <strong>${recipientName}</strong>
                <span class="hnd-sub">ID: ${recipientId} ${recipientPhone ? '· ' + recipientPhone : ''}</span>
            </td>
            <td>
                ${timeText}
                <span class="hnd-sub">${location}</span>
            </td>
            <td><span class="hnd-badge hnd-badge-completed">Diserahkan</span></td>
            <td>
                <button type="button" class="hnd-btn hnd-btn-outline hnd-btn-sm">Lihat BAST</button>
            </td>
        `;
        tr.querySelector('button').addEventListener('click', () => showBastDetail(record));

        document.getElementById('handoverTableBody').prepend(tr);
        document.getElementById('statTotal').textContent = parseInt(document.getElementById('statTotal').textContent || '0', 10) + 1;
        document.getElementById('statCompleted').textContent = parseInt(document.getElementById('statCompleted').textContent || '0', 10) + 1;

        e.target.reset();
        document.getElementById('hndLocation').value = 'Pos Keamanan Utama Kampus';
        closeModal('createHandoverModal');
        applyHandoverFilters();
    }
</script>
@endsection