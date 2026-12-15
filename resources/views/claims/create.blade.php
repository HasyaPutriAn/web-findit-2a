@extends('layouts.app')

@section('title', 'Ajukan Klaim | FindIt Kampus')

@section('content')
<section class="feature-page">
    @include('items._messages')

    <header class="page-header">
        <div>
            <p class="eyebrow">LAYANAN FINDIT <span class="eyebrow-dot"></span> KLAIM BARANG</p>
            <h1>Ajukan klaim barang</h1>
            <p>Ceritakan bukti kepemilikan agar admin dapat memeriksa klaimmu secara aman.</p>
        </div>
    </header>

    <article class="items-detail-card">
        <div class="items-detail-photo">
            @if ($item->foto_url)
                <img src="{{ $item->foto_url }}" alt="Foto {{ $item->nama_barang }}">
            @else
                <span aria-hidden="true">F</span>
            @endif
        </div>
        <div class="items-detail-content">
            <div class="items-card-tags">
                <span class="items-tag">{{ $item->kategori }}</span>
                <span class="items-tag items-tag--found">Ditemukan</span>
            </div>
            <h2>{{ $item->nama_barang }}</h2>
            <p class="items-detail-description">{{ $item->deskripsi }}</p>
            <dl class="items-detail-meta">
                <div><dt>Warna</dt><dd>{{ $item->warna ?: 'Tidak disebutkan' }}</dd></div>
                <div><dt>Merek</dt><dd>{{ $item->merek ?: 'Tidak disebutkan' }}</dd></div>
                <div><dt>Dicatat</dt><dd>{{ $item->created_at->format('d M Y') }}</dd></div>
            </dl>
        </div>
    </article>

    @if ($alreadyClaimed)
        <div class="feature-note">
            <span class="feature-note-icon" aria-hidden="true">i</span>
            <p>Kamu sudah mengirim klaim untuk barang ini. Pantau hasil pemeriksaannya di halaman klaim.</p>
            <a class="button button-primary" href="{{ route('claims.index') }}">Lihat klaim saya</a>
        </div>
    @else
        <form class="items-form-card" action="{{ route('claims.store', $item) }}" method="POST">
            @csrf
            <div class="items-form-grid">
                <label class="items-field items-field--wide">
                    <span>Bukti kepemilikan <b>*</b></span>
                    <textarea name="proof_description" rows="6" minlength="20" maxlength="2000" required placeholder="Jelaskan tanda unik, isi, ciri yang tidak disebutkan pada deskripsi publik, atau informasi lain yang hanya diketahui pemilik.">{{ old('proof_description') }}</textarea>
                    <span><small>Jawaban ini hanya terlihat oleh admin. Jangan tuliskan kata sandi atau data pribadi yang tidak diperlukan.</small></span>
                    @error('proof_description') <small>{{ $message }}</small> @enderror
                </label>
                <label class="items-field items-field--wide">
                    <span>Nomor telepon untuk dihubungi <small>(opsional)</small></span>
                    <input type="tel" name="contact_phone" value="{{ old('contact_phone') }}" maxlength="30" autocomplete="tel" placeholder="Contoh: 08xxxxxxxxxx">
                    @error('contact_phone') <small>{{ $message }}</small> @enderror
                </label>
            </div>
            <div class="items-form-actions">
                <a class="items-button items-button--quiet" href="{{ route('claims.index') }}">Batal</a>
                <button class="items-button items-button--primary" type="submit">Kirim klaim</button>
            </div>
        </form>
    @endif
</section>
@endsection
