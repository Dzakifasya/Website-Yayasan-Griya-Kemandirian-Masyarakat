
@extends('layouts.app')

@section('title', 'Kelola Konten - Pengelola GKM')

@section('content')

<div class="admin-dashboard">

    {{-- SIDEBAR --}}
    <aside class="admin-sidebar">
        <div class="admin-brand">
            <h2>GKM / CMS</h2>
        </div>

        <nav class="admin-navigation">
            <a href="{{ route('pengelola.dashboard') }}">
                Dashboard
            </a>

            <a href="{{ route('pengelola.konten.index') }}" class="active">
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
                <button type="submit">Keluar</button>
            </form>
        </div>
    </aside>

    {{-- AREA UTAMA --}}
    <main class="admin-main">

        <div class="admin-breadcrumb">
            PENGELOLA WEBSITE / Kelola konten
        </div>

        <div class="admin-page-header">
            <section class="admin-heading">
                <h1>Kelola konten</h1>
            </section>

            <a href="{{ route('pengelola.konten.create') }}"
               class="admin-button-primary">
                + Tambah konten
            </a>
        </div>

        @if(session('success'))
            <div class="admin-alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- TABEL KONTEN --}}
        <section class="admin-content-table">

            <div class="admin-table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Judul konten</th>
                            <th>Jenis</th>
                            <th>Status</th>
                            <th colspan="2">Tindakan</th>
                        </tr>
                    </thead>

                    <tbody>

                        {{-- PROFIL YAYASAN --}}
                        @if($profil)
                            <tr>
                                <td>{{ $profil->nama_yayasan }}</td>
                                <td>Profil</td>
                                <td>
                                    <span class="admin-status approved">
                                        Tersimpan
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('pengelola.konten.edit', ['jenis' => 'profil', 'id' => $profil->id]) }}"
                                       class="admin-action-text">
                                        Edit
                                    </a>
                                </td>
                                <td></td>
                            </tr>
                        @endif

                        {{-- PROGRAM --}}
                        @foreach($program as $item)
                            <tr>
                                <td>{{ $item->nama_program }}</td>
                                <td>Program</td>
                                <td>
                                    <span class="admin-status {{ $item->status === 'published' ? 'approved' : 'pending' }}">
                                        {{ $item->status === 'published' ? 'Dipublikasikan' : 'Draft' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('pengelola.konten.edit', ['jenis' => 'program', 'id' => $item->id]) }}"
                                       class="admin-action-text">
                                        Edit
                                    </a>
                                </td>
                                <td>
                                    <form action="{{ route('pengelola.konten.destroy', ['jenis' => 'program', 'id' => $item->id]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus program ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-action-text">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                        {{-- BERITA --}}
                        @foreach($berita as $item)
                            <tr>
                                <td>{{ $item->judul }}</td>
                                <td>Berita</td>
                                <td>
                                    <span class="admin-status {{ $item->status === 'published' ? 'approved' : 'pending' }}">
                                        {{ $item->status === 'published' ? 'Dipublikasikan' : 'Draft' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('pengelola.konten.edit', ['jenis' => 'berita', 'id' => $item->id]) }}"
                                       class="admin-action-text">
                                        Edit
                                    </a>
                                </td>
                                <td>
                                    <form action="{{ route('pengelola.konten.destroy', ['jenis' => 'berita', 'id' => $item->id]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-action-text">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                        {{-- GALERI --}}
                        @foreach($galeri as $item)
                            <tr>
                                <td>{{ $item->judul }}</td>
                                <td>Galeri</td>
                                <td>
                                    <span class="admin-status {{ $item->status === 'published' ? 'approved' : 'pending' }}">
                                        {{ $item->status === 'published' ? 'Dipublikasikan' : 'Draft' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('pengelola.konten.edit', ['jenis' => 'galeri', 'id' => $item->id]) }}"
                                       class="admin-action-text">
                                        Edit
                                    </a>
                                </td>
                                <td>
                                    <form action="{{ route('pengelola.konten.destroy', ['jenis' => 'galeri', 'id' => $item->id]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus galeri ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-action-text">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                        {{-- DATA KOSONG --}}
                        @if(!$profil && $program->isEmpty() && $berita->isEmpty() && $galeri->isEmpty())
                            <tr>
                                <td colspan="5" class="admin-empty-row">
                                    Belum ada konten yang tersedia.
                                </td>
                            </tr>
                        @endif

                    </tbody>
                </table>
            </div>

        </section>

    </main>
</div>

@endsection
