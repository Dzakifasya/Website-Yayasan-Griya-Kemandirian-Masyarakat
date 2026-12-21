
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

                @if ($berita->count())
                    @php
                        $item = $berita->first();
                    @endphp

                    <div class="publication-feature">
                        <div class="publication-feature__visual">
                            @if ($item->gambar)
                                <img
                                    src="{{ asset('storage/' . $item->gambar) }}"
                                    alt="{{ $item->judul }}"
                                >
                            @else
                                <div class="publication-placeholder">
                                    Dokumentasi berita
                                </div>
                            @endif
                        </div>

                        <div class="publication-feature__content">
                            <h2>{{ $item->judul }}</h2>

                            <p>{{ $item->ringkasan }}</p>

                            <a
                                class="button button--outline"
                                href="{{ route('publikasi.berita.show', $item->slug) }}"
                            >
                                Baca selengkapnya
                            </a>
                        </div>
                    </div>
                @else
                    <div class="publication-feature">
                        <div class="publication-feature__visual">
                            <div class="publication-placeholder">
                                <span>▧</span>
                                <strong>Dokumentasi Berita GKM</strong>
                            </div>
                        </div>

                        <div class="publication-feature__content">
                            <h2>Publikasi kegiatan GKM</h2>
                            <p>
                                Informasi berita dan kegiatan Yayasan GKM
                                akan ditampilkan pada halaman ini.
                            </p>
                        </div>
                    </div>
                @endif

            {{-- KONTEN GALERI --}}
            @else

                <div class="publication-gallery">

                    @foreach ([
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

        </div>
    </section>

</section>

@endsection
