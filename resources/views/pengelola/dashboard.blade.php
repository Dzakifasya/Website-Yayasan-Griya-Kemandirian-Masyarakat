
@extends('layouts.app')

@section('title', 'Dashboard Pengelola - Yayasan GKM')

@section('content')

<div class="admin-dashboard">

    {{-- SIDEBAR --}}
    @include('pengelola.partials.sidebar')


    {{-- AREA UTAMA --}}
    <main class="admin-main">

        {{-- HEADER DASHBOARD --}}
        <div class="admin-topbar">
            <button
                type="button"
                class="admin-sidebar-toggle"
                data-admin-sidebar-toggle
                aria-label="Tutup menu sidebar"
                aria-controls="admin-sidebar"
                aria-expanded="true"
            >
                <span class="admin-sidebar-toggle__icon" aria-hidden="true">&#9776;</span>
                <span>Menu</span>
            </button>

            <div class="admin-breadcrumb">
                PENGELOLA WEBSITE / Dashboard
            </div>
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
