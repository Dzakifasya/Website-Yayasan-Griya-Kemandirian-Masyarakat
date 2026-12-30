
@extends('layouts.app')

@section('title', 'Login Pengelola - Yayasan GKM')

@section('content')
<section class="pengelola-login">
    <div class="login-intro">
        <div class="login-intro-content">
            <a href="{{ route('home') }}" class="login-logo-badge" aria-label="Beranda Yayasan GKM">
                <img
                    src="{{ asset('images/gkm/logo.webp') }}"
                    alt="Logo Yayasan GKM"
                    class="login-logo"
                >
            </a>

            <span class="login-label">PORTAL PENGELOLA</span>

            <h1>Kelola informasi.<br>Jaga kepercayaan.</h1>

            <p>
                Portal pengelola website Yayasan Griya Kemandirian
                Masyarakat untuk mengelola informasi dan kegiatan yayasan.
            </p>

            <ul class="login-highlights">
                <li>Kelola profil, program, dan kegiatan yayasan</li>
                <li>Publikasi berita dan dokumentasi galeri</li>
                <li>Akses terlindungi khusus pengelola resmi</li>
            </ul>
        </div>

        <span class="login-intro-footer">
            &copy; {{ date('Y') }} Yayasan Griya Kemandirian Masyarakat
        </span>
    </div>

    <div class="login-form-panel">
        <div class="login-form-content">
            <a href="{{ route('home') }}" class="login-back">
                &larr; Kembali ke website
            </a>

            <div class="login-heading">
                <span class="login-label">SELAMAT DATANG</span>
                <h2>Masuk pengelola</h2>
                <p>
                    Gunakan akun pengelola yang telah diberikan
                    untuk mengakses dashboard website.
                </p>
            </div>

            @if (session('success'))
                <div class="login-alert success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="login-alert error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('pengelola.login.process') }}" method="POST">
                @csrf

                <div class="login-field">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        required
                        autofocus
                    >
                </div>

                <div class="login-field">
                    <label for="password">Password</label>
                    <div class="login-password-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                        <button
                            type="button"
                            class="login-password-toggle"
                            data-password-toggle="password"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                        >
                            Lihat
                        </button>
                    </div>
                </div>

                <button type="submit" class="login-submit">
                    Masuk
                </button>
            </form>

            <p class="login-note">
                Halaman ini khusus untuk pengelola resmi Yayasan GKM.
            </p>
        </div>
    </div>
</section>
@endsection