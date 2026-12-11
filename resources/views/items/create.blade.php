@extends('layouts.app')

@section('title', 'Tambah Barang | FindIt Kampus')

@section('content')
    <section class="items-page">
        @include('items._messages')
        <a class="items-back-link" href="{{ route('items.index') }}">← Kembali ke data barang</a>
        <header class="items-page-heading">
            <p class="eyebrow">KATALOG BARANG</p>
            <h1>Tambah barang</h1>
            <p>Lengkapi informasi agar barang lebih mudah dikenali dan ditemukan.</p>
        </header>

        <form class="items-form-card" action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
            @include('items._form', ['submitLabel' => 'Simpan barang'])
        </form>
    </section>
@endsection
