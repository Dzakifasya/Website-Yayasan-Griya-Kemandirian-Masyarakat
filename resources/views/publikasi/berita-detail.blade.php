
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

            <article style="max-width: 850px; margin: 30px auto 0;">

                @if ($berita->gambar)
                    <img
                        src="{{ asset('storage/' . $berita->gambar) }}"
                        alt="{{ $berita->judul }}"
                        style="display:block; width:100%; max-height:460px; object-fit:cover; border-radius:12px; margin-bottom:28px;"
                    >
                @endif

                <div style="color:var(--muted); font-size:14px; margin-bottom:14px;">
                    {{ $berita->tanggal_publikasi?->translatedFormat('d F Y') }}
                </div>

                <h2 style="color:var(--ink); font-size:clamp(25px, 3vw, 34px); line-height:1.3; margin-bottom:18px;">
                    {{ $berita->judul }}
                </h2>

                @if ($berita->ringkasan)
                    <p style="font-size:17px; color:var(--muted); line-height:1.8; margin-bottom:24px;">
                        {{ $berita->ringkasan }}
                    </p>
                @endif

                <div style="color:var(--ink); font-size:16px; line-height:1.9; white-space:pre-line;">
                    {{ $berita->isi }}
                </div>

            </article>

        </div>
    </section>
</section>
@endsection
