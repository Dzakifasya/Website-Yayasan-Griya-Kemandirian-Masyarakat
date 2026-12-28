
@extends('layouts.app')

@section('title', 'Edit Konten - Pengelola GKM')

@section('content')

<div class="admin-dashboard">

    <aside class="admin-sidebar">
        <div class="admin-brand">
            <h2>GKM / CMS</h2>
        </div>

        <nav class="admin-navigation">
            <a href="{{ route('pengelola.dashboard') }}">Dashboard</a>
            <a href="{{ route('pengelola.konten.index') }}" class="active">Kelola konten</a>
            <a href="{{ route('pengelola.konten.create') }}">Tambah konten</a>
            <a href="{{ route('home') }}">Lihat website</a>
        </nav>

        <div class="admin-sidebar-bottom">
            <form action="{{ route('pengelola.logout') }}" method="POST">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </div>
    </aside>

    <main class="admin-main">

        <div class="admin-breadcrumb">
            PENGELOLA WEBSITE / Kelola konten / <span>Edit konten</span>
        </div>

        <div class="admin-heading">
            <h1>Edit Konten</h1>
            <p>Perbarui informasi website Yayasan GKM.</p>
        </div>

        @if ($errors->any())
            <div class="admin-alert-error">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('pengelola.konten.update', ['jenis' => $jenis, 'id' => $konten->id]) }}"
            method="POST"
            enctype="multipart/form-data"
            class="admin-form"
        >
            @csrf
            @method('PUT')

            <div class="admin-form-card">

                {{-- PROFIL YAYASAN --}}
                @if ($jenis === 'profil')

                    <div class="admin-form-group">
                        <label for="nama_yayasan">Nama Yayasan</label>
                        <input
                            type="text"
                            id="nama_yayasan"
                            name="nama_yayasan"
                            value="{{ old('nama_yayasan', $konten->nama_yayasan) }}"
                            required
                        >
                    </div>

                    <div class="admin-form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $konten->deskripsi) }}</textarea>
                    </div>

                    <div class="admin-form-group">
                        <label for="sejarah">Sejarah</label>
                        <textarea id="sejarah" name="sejarah" rows="4">{{ old('sejarah', $konten->sejarah) }}</textarea>
                    </div>

                    <div class="admin-form-group">
                        <label for="visi">Visi</label>
                        <textarea id="visi" name="visi" rows="3">{{ old('visi', $konten->visi) }}</textarea>
                    </div>

                    <div class="admin-form-group">
                        <label for="misi">Misi</label>
                        <textarea id="misi" name="misi" rows="3">{{ old('misi', $konten->misi) }}</textarea>
                    </div>

                    <div class="admin-form-group">
                        <label for="foto">Foto Profil</label>

                        @if ($konten->foto)
                            <p>Foto saat ini:</p>
                            <img
                                src="{{ asset('storage/' . $konten->foto) }}"
                                alt="Foto profil yayasan"
                                style="max-width: 220px; height: auto;"
                            >
                        @endif

                        <input type="file" id="foto" name="foto" accept="image/*">
                        <small>Kosongkan jika tidak ingin mengganti foto.</small>
                    </div>

                {{-- PROGRAM --}}
                @elseif ($jenis === 'program')

                    <div class="admin-form-group">
                        <label for="nama_program">Nama Program</label>
                        <input
                            type="text"
                            id="nama_program"
                            name="nama_program"
                            value="{{ old('nama_program', $konten->nama_program) }}"
                            required
                        >
                    </div>

                    <div class="admin-form-group">
                        <label for="kategori">Kategori</label>
                        <input
                            type="text"
                            id="kategori"
                            name="kategori"
                            value="{{ old('kategori', $konten->kategori) }}"
                            required
                        >
                    </div>

                    <div class="admin-form-group">
                        <label for="deskripsi">Deskripsi Program</label>
                        <textarea id="deskripsi" name="deskripsi" rows="5">{{ old('deskripsi', $konten->deskripsi) }}</textarea>
                    </div>

                    <div class="admin-form-group">
                        <label for="urutan">Urutan Program</label>
                        <input
                            type="number"
                            id="urutan"
                            name="urutan"
                            value="{{ old('urutan', $konten->urutan) }}"
                            min="0"
                            required
                        >
                    </div>

                    <div class="admin-form-group">
                        <label for="gambar">Gambar Program</label>

                        @if ($konten->gambar)
                            <p>Gambar saat ini:</p>
                            <img
                                src="{{ asset('storage/' . $konten->gambar) }}"
                                alt="Gambar program"
                                style="max-width: 220px; height: auto;"
                            >
                        @endif

                        <input type="file" id="gambar" name="gambar" accept="image/*">
                        <small>Kosongkan jika tidak ingin mengganti gambar.</small>
                    </div>

                {{-- BERITA --}}
                @elseif ($jenis === 'berita')

                    <div class="admin-form-group">
                        <label for="judul">Judul Berita</label>
                        <input
                            type="text"
                            id="judul"
                            name="judul"
                            value="{{ old('judul', $konten->judul) }}"
                            required
                        >
                    </div>

                    <div class="admin-form-group">
                        <label for="ringkasan">Ringkasan</label>
                        <textarea id="ringkasan" name="ringkasan" rows="3">{{ old('ringkasan', $konten->ringkasan) }}</textarea>
                    </div>

                    <div class="admin-form-group">
                        <label for="isi">Isi Berita</label>
                        <textarea id="isi" name="isi" rows="7">{{ old('isi', $konten->isi) }}</textarea>
                    </div>

                    <div class="admin-form-group">
                        <label for="tanggal_publikasi">Tanggal Publikasi</label>
                        <input
                            type="date"
                            id="tanggal_publikasi"
                            name="tanggal_publikasi"
                            value="{{ old('tanggal_publikasi', $konten->tanggal_publikasi?->format('Y-m-d')) }}"
                        >
                    </div>

                    <div class="admin-form-group">
                        <label for="gambar">Gambar Berita</label>

                        @if ($konten->gambar)
                            <p>Gambar saat ini:</p>
                            <img
                                src="{{ asset('storage/' . $konten->gambar) }}"
                                alt="Gambar berita"
                                style="max-width: 220px; height: auto;"
                            >
                        @endif

                        <input type="file" id="gambar" name="gambar" accept="image/*">
                        <small>Kosongkan jika tidak ingin mengganti gambar.</small>
                    </div>

                {{-- GALERI --}}
                @elseif ($jenis === 'galeri')

                    <div class="admin-form-group">
                        <label for="judul">Judul Dokumentasi</label>
                        <input
                            type="text"
                            id="judul"
                            name="judul"
                            value="{{ old('judul', $konten->judul) }}"
                            required
                        >
                    </div>

                    <div class="admin-form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $konten->deskripsi) }}</textarea>
                    </div>

                    <div class="admin-form-group">
                        <label for="tanggal_kegiatan">Tanggal Kegiatan</label>
                        <input
                            type="date"
                            id="tanggal_kegiatan"
                            name="tanggal_kegiatan"
                            value="{{ old('tanggal_kegiatan', $konten->tanggal_kegiatan?->format('Y-m-d')) }}"
                        >
                    </div>

                    <div class="admin-form-group">
                        <label for="gambar">Foto Dokumentasi</label>

                        @if ($konten->gambar)
                            <p>Foto saat ini:</p>
                            <img
                                src="{{ asset('storage/' . $konten->gambar) }}"
                                alt="Foto dokumentasi"
                                style="max-width: 220px; height: auto;"
                            >
                        @endif

                        <input type="file" id="gambar" name="gambar" accept="image/*">
                        <small>Kosongkan jika tidak ingin mengganti foto.</small>
                    </div>

                @endif

                {{-- STATUS --}}
                @if (in_array($jenis, ['program', 'berita', 'galeri']))
                    <div class="admin-form-group">
                        <label for="status">Status Publikasi</label>
                        <select name="status" id="status" required>
                            <option value="draft" {{ old('status', $konten->status) === 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>
                            <option value="published" {{ old('status', $konten->status) === 'published' ? 'selected' : '' }}>
                                Dipublikasikan
                            </option>
                        </select>
                        <small>Konten berstatus draft belum ditampilkan pada website.</small>
                    </div>
                @endif

            </div>

            <div class="admin-form-actions">
                <button type="submit" class="admin-button-primary">
                    Simpan Perubahan
                </button>

                <a
                    href="{{ route('pengelola.konten.index') }}"
                    class="admin-button-outline"
                >
                    Batal
                </a>
            </div>

        </form>

    </main>
</div>

@endsection
