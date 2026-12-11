@extends('layouts.app')

@section('title', 'Daftar | FINDIT-KAMPUS')

@section('content')
    <section class="auth-page">
        <div class="auth-intro">
            <p class="eyebrow">FINDIT KAMPUS</p>
            <h1>Mulai bantu barang kembali ke pemiliknya.</h1>
            <p>Buat akun mahasiswa untuk menggunakan layanan FindIt Kampus.</p>
        </div>

        <div class="auth-card">
            <p class="eyebrow">AKUN MAHASISWA</p>
            <h2>Daftar</h2>
            <p class="auth-subtitle">Isi data akunmu. Pendaftaran baru otomatis memiliki role mahasiswa.</p>

            @if ($errors->any())
                <div class="auth-alert auth-alert--error" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST">
                @csrf
                <label class="auth-field">
                    <span>NIM</span>
                    <input type="text" name="nim" value="{{ old('nim') }}" autocomplete="username" maxlength="30" required autofocus>
                </label>
                <label class="auth-field">
                    <span>Nama lengkap</span>
                    <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="255" required>
                </label>
                <label class="auth-field">
                    <span>Email</span>
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
                </label>
                <label class="auth-field">
                    <span>Password</span>
                    <input type="password" name="password" autocomplete="new-password" minlength="8" required>
                </label>
                <label class="auth-field">
                    <span>Konfirmasi password</span>
                    <input type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required>
                </label>
                <button class="auth-submit" type="submit">Buat akun mahasiswa</button>
            </form>

            <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </div>
    </section>
@endsection
