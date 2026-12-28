
@extends('layouts.app')

@section('title', 'Beranda - Yayasan GKM')

@section('content')

@php
    $programUnggulan = [
        [
            'nama' => 'Santunan dan bantuan sosial',
            'deskripsi' => 'Dukungan sosial bagi keluarga yatim dan dhuafa.',
            'foto' => 'program-santunan-bantuan-sosial.webp',
        ],
        [
            'nama' => 'Bantuan kesehatan',
            'deskripsi' => 'Mendukung akses kebutuhan kesehatan keluarga.',
            'foto' => 'program-bantuan-kesehatan.webp',
        ],
        [
            'nama' => 'Pendidikan anak yatim',
            'deskripsi' => 'Mendukung keberlanjutan pendidikan anak.',
            'foto' => 'program-pendidikan-anak-yatim.webp',
        ],
    ];
@endphp

{{-- HERO --}}
<section class="hero" id="top">
    <div class="site-container hero__inner">

        <div class="hero__copy">
            <span class="eyebrow hero__eyebrow">
                KEPEDULIAN <span aria-hidden="true">•</span>
                PEMBERDAYAAN <span aria-hidden="true">•</span>
                KEMANDIRIAN
            </span>

            <h1>Bersama membangun masa depan yang lebih berdaya.</h1>

            <p>
                Yayasan GKM mendampingi keluarga yatim dan dhuafa melalui
                pelayanan sosial dan pemberdayaan berkelanjutan sejak 2014.
            </p>

            <div class="hero__actions">
                <a class="button button--primary" href="#program">
                    Jelajahi program <span aria-hidden="true">→</span>
                </a>

                <a class="button button--outline" href="#kemitraan">
                    Jalin kemitraan
                </a>
            </div>
        </div>

        <div class="hero__visual">
            <img
                src="{{ asset('images/gkm/beranda-utama.webp') }}"
                alt="Dokumentasi kegiatan Yayasan GKM"
                fetchpriority="high"
            >
        </div>

    </div>
</section>

{{-- TUJUH BIDANG PROGRAM --}}
<section class="section section--program" id="program">
    <div class="site-container">

        <div class="program-section-heading">
            <h2>Tujuh bidang program kami</h2>
            <p>Langkah nyata menuju keluarga yang lebih mandiri.</p>
        </div>

        <div class="program-feature-grid">

            @forelse($programs as $index => $program)
                <article class="program-feature-card">

                    <div class="program-feature-image">
                        @if($program->gambar)
                            <img
                                src="{{ asset('storage/'.$program->gambar) }}"
                                alt="{{ $program->nama_program }}"
                                loading="lazy"
                            >
                        @else
                            <img
                                src="{{ asset('images/gkm/'.$programUnggulan[$index]['foto']) }}"
                                alt="{{ $program->nama_program }}"
                                loading="lazy"
                            >
                        @endif
                    </div>

                    <div class="program-feature-body">
                        <span class="program-number">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <h3>{{ $program->nama_program }}</h3>

                        <p>{{ $program->deskripsi }}</p>

                        <a
                            href="{{ route('program.show', $program->slug) }}"
                            class="program-feature-link"
                        >
                            Selengkapnya <span aria-hidden="true">→</span>
                        </a>
                    </div>

                </article>
            @empty
                @foreach($programUnggulan as $index => $item)
                    <article class="program-feature-card">

                        <div class="program-feature-image">
                            <img
                                src="{{ asset('images/gkm/'.$item['foto']) }}"
                                alt="{{ $item['nama'] }}"
                                loading="lazy"
                            >
                        </div>

                        <div class="program-feature-body">
                            <span class="program-number">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <h3>{{ $item['nama'] }}</h3>

                            <p>{{ $item['deskripsi'] }}</p>

                            <a
                                href="{{ route('program.index') }}"
                                class="program-feature-link"
                            >
                                Selengkapnya <span aria-hidden="true">→</span>
                            </a>
                        </div>

                    </article>
                @endforeach
            @endforelse

        </div>

        <div class="program-section-action">
            <a href="{{ route('program.index') }}" class="button button--outline">
                Lihat semua program
            </a>
        </div>

    </div>
</section>

{{-- GALERI DOKUMENTASI --}}
<section class="section section--home-gallery" id="galeri">
    <div class="site-container">

        <div class="program-section-heading">
            <h2>Dokumentasi Kegiatan</h2>
            <p>Berbagai kegiatan dan langkah nyata Yayasan GKM bersama masyarakat.</p>
        </div>

        <div class="home-gallery-grid">
            @if(isset($galeri) && $galeri->isNotEmpty())

                @foreach($galeri as $item)
                    <figure class="home-gallery-item">
                        <img
                            src="{{ asset('storage/' . $item->gambar) }}"
                            alt="{{ $item->judul }}"
                            loading="lazy"
                        >
                    </figure>
                @endforeach

            @else

                @foreach([
                    'galeri-dokumentasi-01.webp',
                    'galeri-dokumentasi-02.webp',
                    'galeri-dokumentasi-03.webp',
                    'galeri-dokumentasi-04.webp',
                    'galeri-dokumentasi-05.jpeg',
                    'galeri-dokumentasi-06.jpg',
                ] as $foto)

                    <figure class="home-gallery-item">
                        <img
                            src="{{ asset('images/gkm/' . $foto) }}"
                            alt="Dokumentasi kegiatan Yayasan GKM"
                            loading="lazy"
                        >
                    </figure>

                @endforeach

            @endif
        </div>

    </div>
</section>

{{-- BANNER KEMITRAAN --}}
<section class="section section--partnership" id="kemitraan">
    <div class="site-container">

        <div class="partnership-banner">
            <div class="partnership-banner__copy">
                <h2>Mari tumbuh bersama GKM.</h2>
                <p>Bangun kolaborasi yang berdampak bagi keluarga.</p>
            </div>

           <a
                href="{{ url('/kemitraan') }}"
                class="partnership-banner__button"
            >
                Hubungi Kami
            </a>
        </div>

    </div>
</section>

@endsection
