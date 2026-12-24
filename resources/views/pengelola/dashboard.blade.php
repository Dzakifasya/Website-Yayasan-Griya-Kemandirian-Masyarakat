
@extends('layouts.app')

@section('title', 'Dashboard Pengelola - Yayasan GKM')

@section('content')

<div class="admin-dashboard">

    {{-- SIDEBAR --}}
    <aside class="admin-sidebar">

        <div class="admin-brand">
            <h2>GKM / CMS</h2>
        </div>

        <nav class="admin-navigation">

            <a href="{{ route('pengelola.dashboard') }}" class="active">
                Dashboard
            </a>

            <a href="{{ route('pengelola.konten.index') }}">
                Kelola konten
            </a>

            <a href="{{ route('pengelola.konten.create') }}">
                Tambah konten
            </a>

            <a href="{{ route('home') }}">
                Lihat website
            </a>

        </nav>

        <div class="admin-sidebar-bottom">
            <form action="{{ route('pengelola.logout') }}" method="POST">
                @csrf

                <button type="submit">
                    Keluar
                </button>
            </form>
        </div>

    </aside>


    {{-- AREA UTAMA --}}
    <main class="admin-main">

        {{-- HEADER DASHBOARD --}}
        <div class="admin-breadcrumb">
            PENGELOLA WEBSITE / Dashboard
        </div>

        <section class="admin-heading">
            <h1>Dashboard</h1>

            <p>
                Selamat datang, Pengelola GKM.
            </p>
        </section>


        {{-- RINGKASAN DASHBOARD --}}
        <section class="admin-stat-grid">

            <div class="admin-stat-card">

                <div class="admin-stat-icon">
                    —
                </div>

                <h2>Konten website</h2>

                <p>Data simulasi</p>

            </div>


            <div class="admin-stat-card">

                <div class="admin-stat-icon">
                    —
                </div>

                <h2>Menunggu verifikasi</h2>

                <p>Data simulasi</p>

            </div>


            <div class="admin-stat-card">

                <div class="admin-stat-icon">
                    —
                </div>

                <h2>Publikasi disetujui</h2>

                <p>Data simulasi</p>

            </div>

        </section>


        {{-- TOMBOL AKSI --}}
        <section class="admin-actions" id="kelola-konten">

            <a href="{{ route('pengelola.konten.index') }}" class="admin-button-primary">
                Kelola konten
            </a>

            <a href="{{ route('pengelola.konten.create') }}" class="admin-button-outline">
                Tambah konten
            </a>
        </section>


        {{-- INFORMASI --}}
        <div class="admin-notice">
            Publikasi hanya dilakukan setelah persetujuan pengurus.
        </div>

    </main>

</div>

@endsection
