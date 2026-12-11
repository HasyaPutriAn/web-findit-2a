@extends('layouts.app')

@section('title', $item->nama_barang.' | FindIt Kampus')

@section('content')
    <section class="items-page">
        @include('items._messages')
        <a class="items-back-link" href="{{ route('items.index') }}">← Kembali ke data barang</a>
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
                    <span class="items-tag items-tag--{{ $item->jenis }}">{{ $item->jenis === 'lost' ? 'Hilang' : 'Ditemukan' }}</span>
                </div>
                <h1>{{ $item->nama_barang }}</h1>
                <p class="items-detail-description">{{ $item->deskripsi }}</p>
                <dl class="items-detail-meta">
                    <div><dt>Warna</dt><dd>{{ $item->warna ?: 'Tidak disebutkan' }}</dd></div>
                    <div><dt>Merek</dt><dd>{{ $item->merek ?: 'Tidak disebutkan' }}</dd></div>
                    <div><dt>Ditambahkan</dt><dd>{{ $item->created_at->format('d M Y') }}</dd></div>
                </dl>
                @if (auth()->check() || app()->isLocal())
                    <div class="items-form-actions">
                        <a class="items-button items-button--primary" href="{{ route('items.edit', $item) }}">Edit barang</a>
                        <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus data barang ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="items-button items-button--danger" type="submit">Hapus barang</button>
                        </form>
                    </div>
                @endif
            </div>
        </article>
    </section>
@endsection
