@extends('layouts.app')

@section('title', 'Masuk | FINDIT-KAMPUS')

@section('content')
    <section class="auth-page">
        <div class="auth-intro">
            <p class="eyebrow">FINDIT KAMPUS</p>
            <h1>Temukan kembali, mulai dari sini.</h1>
            <p>Masuk untuk mengakses layanan barang hilang dan ditemukan di kampus.</p>
        </div>

        <div class="auth-card">
            <p class="eyebrow">AKUN PENGGUNA</p>
            <h2>Masuk</h2>
            <p class="auth-subtitle">Gunakan NIM dan password akunmu.</p>

            @if (session('status'))
                <div class="auth-alert auth-alert--success" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="auth-alert auth-alert--error" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <label class="auth-field">
                    <span>NIM</span>
                    <input type="text" name="nim" value="{{ old('nim') }}" autocomplete="username" maxlength="30" required autofocus>
                </label>
                <label class="auth-field">
                    <span>Password</span>
                    <input type="password" name="password" autocomplete="current-password" required>
                </label>
                <label class="auth-remember">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                    Ingat saya
                </label>
                <button class="auth-submit" type="submit">Masuk</button>
            </form>

            <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai mahasiswa</a></p>
        </div>
    </section>
@endsection
