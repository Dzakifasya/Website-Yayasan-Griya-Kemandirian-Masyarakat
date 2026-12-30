
@extends('layouts.app')

@section('title', $program->nama_program . ' - Yayasan GKM')

@section('content')
<section class="section section--program program-detail">
    <div class="site-container">

        <a href="{{ route('program.index') }}" class="program-back">
            <span aria-hidden="true">←</span> Semua Program
        </a>

        <div class="program-detail__layout">
            <div class="program-detail__image">
                <img
                    src="{{ $program->foto_url }}"
                    alt="{{ $program->nama_program }}"
                    fetchpriority="high"
                    decoding="async"
                >
            </div>

            <div class="program-detail__content">
                <span class="eyebrow">
                    KEPEDULIAN • PEMBERDAYAAN • KEMANDIRIAN
                </span>

                <span class="card-kicker">
                    {{ $program->kategori }}
                </span>

                <h1>{{ $program->nama_program }}</h1>

                <p>{{ $program->deskripsi }}</p>

                <div class="program-detail__actions">
                    <a
                        href="{{ route('program.index') }}"
                        class="button button--outline"
                    >
                        ← Kembali ke semua program
                    </a>

                    <a
                        href="{{ route('home') }}#kemitraan"
                        class="button button--primary"
                    >
                        Jalin kemitraan →
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
