
@extends('layouts.app')

@section('title', 'Publikasi GKM - Yayasan GKM')

@section('content')

@php
    $tab = request('tab', 'berita');
@endphp

<section class="publication-page">

    {{-- HERO --}}
    <section class="publication-hero">
        <div class="site-container">
            @if ($tab === 'galeri')
                <span class="eyebrow">GALERI</span>
                <h1>Dokumentasi Kegiatan</h1>
                <p>Dokumentasi kegiatan dan program Yayasan GKM.</p>
            @else
                <span class="eyebrow">BERITA</span>
                <h1>Berita dan Kegiatan</h1>
                <p>Informasi kegiatan Yayasan GKM.</p>
            @endif
        </div>
    </section>

    <section class="publication-content">
        <div class="site-container">

            {{-- TAB NAVIGASI --}}
            <div class="publication-tabs">
                <a
                    href="{{ route('publikasi.index', ['tab' => 'berita']) }}"
                    class="{{ $tab === 'berita' ? 'active' : '' }}"
                >
                    Berita
                </a>

                <a
                    href="{{ route('publikasi.index', ['tab' => 'galeri']) }}"
                    class="{{ $tab === 'galeri' ? 'active' : '' }}"
                >
                    Galeri
                </a>
            </div>

            {{-- KONTEN BERITA --}}
            @if ($tab === 'berita')

                @forelse ($berita as $item)

                    <article class="publication-feature">
                        <div class="publication-feature__visual">
                            @if ($item->gambar)
                                <img
                                    src="{{ asset('storage/' . $item->gambar) }}"
                                    alt="{{ $item->judul }}"
                                    loading="lazy"
                                >
                            @else
                                <div class="publication-placeholder">
                                    Dokumentasi berita
                                </div>
                            @endif
                        </div>

                        <div class="publication-feature__content">

                            @if ($item->tanggal_publikasi)
                                <p>
                                    {{ $item->tanggal_publikasi->format('d F Y') }}
                                </p>
                            @endif

                            <h2>{{ $item->judul }}</h2>

                            <p>{{ $item->ringkasan }}</p>

                            <a
                                class="button button--outline"
                                href="{{ route('publikasi.berita.show', $item->slug) }}"
                            >
                                Baca selengkapnya
                            </a>

                        </div>
                    </article>

                @empty

                    <div class="publication-feature">
                        <div class="publication-feature__visual">
                            <div class="publication-placeholder">
                                <strong>Belum Ada Berita</strong>
                            </div>
                        </div>

                        <div class="publication-feature__content">
                            <h2>Publikasi kegiatan GKM</h2>
                            <p>
                                Berita dan informasi kegiatan Yayasan GKM
                                akan ditampilkan pada halaman ini.
                            </p>
                        </div>
                    </div>

                @endforelse

                <div class="publication-pagination">
                    {{ $berita->appends(['tab' => 'berita'])->links() }}
                </div>

            {{-- KONTEN GALERI --}}
            @elseif ($tab === 'galeri')

                @if ($galeri->count())

                    <div class="publication-gallery">

                        @foreach ($galeri as $item)

                            <figure class="publication-gallery__item">

                                @if ($item->gambar)
                                    <img
                                        src="{{ asset('storage/' . $item->gambar) }}"
                                        alt="{{ $item->judul }}"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="publication-gallery__placeholder">
                                        Dokumentasi kegiatan GKM
                                    </div>
                                @endif

                                <figcaption>
                                    <strong>{{ $item->judul }}</strong>

                                    @if ($item->deskripsi)
                                        <p>{{ $item->deskripsi }}</p>
                                    @endif

                                    @if ($item->tanggal_kegiatan)
                                        <small>
                                            {{ $item->tanggal_kegiatan->format('d F Y') }}
                                        </small>
                                    @endif
                                </figcaption>

                            </figure>

                        @endforeach

                    </div>

                    <div class="publication-pagination">
                        {{ $galeri->appends(['tab' => 'galeri'])->links() }}
                    </div>

                @else

    <div class="publication-gallery">

        @foreach([
            'galeri-dokumentasi-01.webp',
            'galeri-dokumentasi-02.webp',
            'galeri-dokumentasi-03.webp',
            'galeri-dokumentasi-04.webp',
            'galeri-dokumentasi-05.jpeg',
            'galeri-dokumentasi-06.jpg',
        ] as $foto)

            <figure class="publication-gallery__item">
                <img
                    src="{{ asset('images/gkm/' . $foto) }}"
                    alt="Dokumentasi kegiatan Yayasan GKM"
                    loading="lazy"
                >
            </figure>

        @endforeach

    </div>

@endif

            @else

                <div class="publication-feature">
                    <div class="publication-feature__content">
                        <h2>Halaman tidak ditemukan</h2>
                        <p>Silakan pilih tab Berita atau Galeri.</p>
                    </div>
                </div>

            @endif

        </div>
    </section>

</section>

@endsection
