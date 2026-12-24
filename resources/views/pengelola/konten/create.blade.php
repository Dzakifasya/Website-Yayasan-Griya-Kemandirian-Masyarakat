
@extends('layouts.app')

@section('title', 'Tambah Konten - Pengelola GKM')

@section('content')

<div class="admin-dashboard">

    {{-- SIDEBAR --}}
    <aside class="admin-sidebar">
        <div class="admin-brand">
            <h2>GKM / CMS</h2>
        </div>

        <nav class="admin-navigation">
            <a href="{{ route('pengelola.dashboard') }}">Dashboard</a>
            <a href="{{ route('pengelola.konten.index') }}">Kelola konten</a>
            <a href="{{ route('pengelola.konten.create') }}" class="active">Tambah konten</a>
            <a href="{{ route('home') }}">Lihat website</a>
        </nav>

        <form action="{{ route('pengelola.logout') }}" method="POST" class="admin-logout-form">
            @csrf
            <button type="submit" class="admin-logout">Keluar</button>
        </form>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="admin-main">

        <div class="admin-breadcrumb">
            PENGELOLA WEBSITE / <span>Tambah konten</span>
        </div>

        <div class="admin-heading">
            <h1>Tambah Konten</h1>
            <p>Tambahkan informasi baru untuk website Yayasan GKM.</p>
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

        <form action="{{ route('pengelola.konten.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="admin-form">

            @csrf

            <div class="admin-form-card">

                <div class="admin-form-group">
                    <label for="jenis">Jenis Konten</label>
                    <select name="jenis" id="jenis" required>
                        <option value="">Pilih jenis konten</option>
                        <option value="profil" {{ old('jenis') == 'profil' ? 'selected' : '' }}>Profil Yayasan</option>
                        <option value="program" {{ old('jenis') == 'program' ? 'selected' : '' }}>Program</option>
                        <option value="berita" {{ old('jenis') == 'berita' ? 'selected' : '' }}>Berita</option>
                        <option value="galeri" {{ old('jenis') == 'galeri' ? 'selected' : '' }}>Galeri</option>
                    </select>
                </div>

                {{-- PROFIL YAYASAN --}}
                <div class="admin-dynamic-fields" data-jenis="profil">
                    <div class="admin-form-group">
                        <label>Nama Yayasan</label>
                        <input type="text" name="nama_yayasan" value="{{ old('nama_yayasan') }}" placeholder="Masukkan nama yayasan">
                    </div>

                    <div class="admin-form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" rows="4" placeholder="Masukkan deskripsi yayasan">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="admin-form-group">
                        <label>Sejarah</label>
                        <textarea name="sejarah" rows="4" placeholder="Masukkan sejarah yayasan">{{ old('sejarah') }}</textarea>
                    </div>

                    <div class="admin-form-group">
                        <label>Visi</label>
                        <textarea name="visi" rows="3" placeholder="Masukkan visi yayasan">{{ old('visi') }}</textarea>
                    </div>

                    <div class="admin-form-group">
                        <label>Misi</label>
                        <textarea name="misi" rows="3" placeholder="Masukkan misi yayasan">{{ old('misi') }}</textarea>
                    </div>

                    <div class="admin-form-group">
                        <label>Foto Profil</label>
                        <input type="file" name="foto" accept="image/*">
                    </div>
                </div>

                {{-- PROGRAM --}}
                <div class="admin-dynamic-fields" data-jenis="program">
                    <div class="admin-form-group">
                        <label>Nama Program</label>
                        <input type="text" name="nama_program" value="{{ old('nama_program') }}" placeholder="Masukkan nama program">
                    </div>

                    <div class="admin-form-group">
                        <label>Kategori</label>
                        <input type="text" name="kategori" value="{{ old('kategori') }}" placeholder="Masukkan kategori program">
                    </div>

                    <div class="admin-form-group">
                        <label>Deskripsi Program</label>
                        <textarea name="deskripsi" rows="5" placeholder="Jelaskan program">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="admin-form-group">
                        <label>Urutan Program</label>
                        <input type="number" name="urutan" value="{{ old('urutan', 0) }}" min="0">
                    </div>

                    <div class="admin-form-group">
                        <label>Gambar Program</label>
                        <input type="file" name="gambar" accept="image/*">
                    </div>
                </div>

                {{-- BERITA --}}
                <div class="admin-dynamic-fields" data-jenis="berita">
                    <div class="admin-form-group">
                        <label>Judul Berita</label>
                        <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Masukkan judul berita">
                    </div>

                    <div class="admin-form-group">
                        <label>Ringkasan</label>
                        <textarea name="ringkasan" rows="3" placeholder="Masukkan ringkasan berita">{{ old('ringkasan') }}</textarea>
                    </div>

                    <div class="admin-form-group">
                        <label>Isi Berita</label>
                        <textarea name="isi" rows="7" placeholder="Tuliskan isi berita">{{ old('isi') }}</textarea>
                    </div>

                    <div class="admin-form-group">
                        <label>Tanggal Publikasi</label>
                        <input type="date" name="tanggal_publikasi" value="{{ old('tanggal_publikasi') }}">
                    </div>

                    <div class="admin-form-group">
                        <label>Gambar Berita</label>
                        <input type="file" name="gambar" accept="image/*">
                    </div>
                </div>

                {{-- GALERI --}}
                <div class="admin-dynamic-fields" data-jenis="galeri">
                    <div class="admin-form-group">
                        <label>Judul Dokumentasi</label>
                        <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Masukkan judul dokumentasi">
                    </div>

                    <div class="admin-form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" rows="4" placeholder="Masukkan deskripsi dokumentasi">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="admin-form-group">
                        <label>Tanggal Kegiatan</label>
                        <input type="date" name="tanggal_kegiatan" value="{{ old('tanggal_kegiatan') }}">
                    </div>

                    <div class="admin-form-group">
                        <label>Foto Dokumentasi</label>
                        <input type="file" name="gambar" accept="image/*">
                    </div>
                </div>

                {{-- STATUS --}}
                <div class="admin-dynamic-fields" data-jenis="program berita galeri">
                    <div class="admin-form-group">
                        <label>Status Publikasi</label>
                        <select name="status">
                            <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Dipublikasikan</option>
                        </select>
                        <small>Konten berstatus draft belum ditampilkan pada website.</small>
                    </div>
                </div>

            </div>

            <div class="admin-form-actions">
                <button type="submit" class="admin-button-primary">Simpan Konten</button>
                <a href="{{ route('pengelola.konten.index') }}" class="admin-button-outline">Batal</a>
            </div>

        </form>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const jenisSelect = document.getElementById('jenis');
    const fieldGroups = document.querySelectorAll('.admin-dynamic-fields');

    function updateFields() {
        const selectedJenis = jenisSelect.value;

        fieldGroups.forEach(function (group) {
            const jenisGroup = group.dataset.jenis.split(' ');

            group.style.display = jenisGroup.includes(selectedJenis) ? 'block' : 'none';

            group.querySelectorAll('input, textarea, select').forEach(function (field) {
                field.disabled = !jenisGroup.includes(selectedJenis);
            });
        });
    }

    jenisSelect.addEventListener('change', updateFields);
    updateFields();
});
</script>

@endsection
