@extends('layouts.app')

@section('title', 'Edit Barang | FindIt Kampus')

@section('content')
    <section class="items-page">
        @include('items._messages')
        <a class="items-back-link" href="{{ route('items.show', $item) }}">← Kembali ke detail barang</a>
        <header class="items-page-heading">
            <p class="eyebrow">KATALOG BARANG</p>
            <h1>Edit barang</h1>
            <p>Perbarui informasi <strong>{{ $item->nama_barang }}</strong>.</p>
        </header>

        <form class="items-form-card" action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @include('items._form', ['submitLabel' => 'Simpan perubahan'])
        </form>
    </section>
@endsection
