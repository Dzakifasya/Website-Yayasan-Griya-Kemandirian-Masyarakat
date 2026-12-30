
@extends('layouts.app')

@section('title', $berita->judul . ' - Yayasan GKM')

@section('content')
<section class="publication-page">

    {{-- HERO DETAIL --}}
    <section class="publication-hero">
        <div class="site-container">
            <span class="eyebrow">PUBLIKASI GKM</span>
            <h1>{{ $berita->judul }}</h1>
            <p>Informasi dan program Yayasan GKM</p>
        </div>
    </section>

    {{-- ISI BERITA --}}
    <section class="publication-content">
        <div class="site-container">

            <a href="{{ route('publikasi.index', ['tab' => 'berita']) }}"
               class="button button--outline">
                &larr; Kembali ke Berita
            </a>

            <article class="publication-detail">

                @if ($berita->gambar)
                    <img
                        src="{{ asset('storage/' . $berita->gambar) }}"
                        alt="{{ $berita->judul }}"
                        fetchpriority="high"
                        decoding="async"
                        class="publication-detail__image"
                    >
                @endif

                <div class="publication-detail__date">
                    {{ $berita->tanggal_publikasi?->translatedFormat('d F Y') }}
                </div>

                <h2 class="publication-detail__title">
                    {{ $berita->judul }}
                </h2>

                @if ($berita->ringkasan)
                    <p class="publication-detail__summary">
                        {{ $berita->ringkasan }}
                    </p>
                @endif

                <div class="publication-detail__body">
                    {{ $berita->isi }}
                </div>

            </article>

        </div>
    </section>
</section>
@endsection
