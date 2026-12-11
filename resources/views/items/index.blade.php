@extends('layouts.app')

@section('title', 'Data Barang | FindIt Kampus')

@section('content')
    <section class="items-page">
        @include('items._messages')
        <header class="items-page-heading items-page-heading--row">
            <div>
                <p class="eyebrow">KATALOG FINDIT KAMPUS</p>
                <h1>Data barang</h1>
                <p>Temukan dan kelola barang hilang atau ditemukan di lingkungan kampus.</p>
            </div>
            @if ($canManage)
                <a class="items-button items-button--primary" href="{{ route('items.create') }}">＋ Tambah barang</a>
            @endif
        </header>

        <div class="items-stats" aria-label="Statistik barang">
            <article class="items-stat-card">
                <span class="items-stat-icon" aria-hidden="true">▦</span>
                <div><span>Total barang</span><strong>{{ number_format($stats['total']) }}</strong></div>
            </article>
            <article class="items-stat-card">
                <span class="items-stat-icon items-stat-icon--lost" aria-hidden="true">⌕</span>
                <div><span>Barang hilang</span><strong>{{ number_format($stats['lost']) }}</strong></div>
            </article>
            <article class="items-stat-card">
                <span class="items-stat-icon items-stat-icon--found" aria-hidden="true">✓</span>
                <div><span>Barang ditemukan</span><strong>{{ number_format($stats['found']) }}</strong></div>
            </article>
        </div>

        <form class="items-filter-card" action="{{ route('items.index') }}" method="GET">
            <label class="items-search">
                <span class="sr-only">Cari barang</span>
                <span aria-hidden="true">⌕</span>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, deskripsi, atau merek...">
            </label>
            <label class="sr-only" for="filter-kategori">Filter kategori</label>
            <select id="filter-kategori" name="kategori">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected(request('kategori') === $category)>{{ $category }}</option>
                @endforeach
            </select>
            <label class="sr-only" for="filter-jenis">Filter jenis</label>
            <select id="filter-jenis" name="jenis">
                <option value="">Semua jenis</option>
                <option value="lost" @selected(request('jenis') === 'lost')>Hilang</option>
                <option value="found" @selected(request('jenis') === 'found')>Ditemukan</option>
            </select>
            <button class="items-button items-button--primary" type="submit">Terapkan</button>
            @if (request()->hasAny(['q', 'kategori', 'jenis']))
                <a class="items-button items-button--quiet" href="{{ route('items.index') }}">Reset</a>
            @endif
        </form>

        <div class="items-results-heading">
            <h2>Daftar barang</h2>
            <span>{{ $items->total() }} hasil</span>
        </div>

        @if ($items->isNotEmpty())
            <div class="items-grid">
                @foreach ($items as $item)
                    <article class="items-card">
                        <a class="items-card-image" href="{{ route('items.show', $item) }}" aria-label="Lihat {{ $item->nama_barang }}">
                            @if ($item->foto_url)
                                <img src="{{ $item->foto_url }}" alt="" loading="lazy">
                            @else
                                <span aria-hidden="true">F</span>
                            @endif
                            <span class="items-tag items-tag--{{ $item->jenis }}">{{ $item->jenis === 'lost' ? 'Hilang' : 'Ditemukan' }}</span>
                        </a>
                        <div class="items-card-body">
                            <span class="items-category">{{ $item->kategori }}</span>
                            <h3><a href="{{ route('items.show', $item) }}">{{ $item->nama_barang }}</a></h3>
                            <p>{{ \Illuminate\Support\Str::limit($item->deskripsi, 105) }}</p>
                            <div class="items-card-footer">
                                <span>{{ $item->created_at->format('d M Y') }}</span>
                                <div class="items-card-actions">
                                    <a href="{{ route('items.show', $item) }}">Detail</a>
                                    @if ($canManage)
                                        <a href="{{ route('items.edit', $item) }}">Edit</a>
                                        <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus data barang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($items->hasPages())
                <nav class="items-pagination" aria-label="Pagination">
                    {{ $items->links() }}
                </nav>
            @endif
        @else
            <div class="items-empty-state">
                <span aria-hidden="true">⌕</span>
                <h2>Belum ada barang yang cocok</h2>
                <p>Coba ubah kata pencarian atau filter, atau tambahkan data barang baru.</p>
                @if ($canManage)
                    <a class="items-button items-button--primary" href="{{ route('items.create') }}">Tambah barang</a>
                @endif
            </div>
        @endif
    </section>
@endsection
