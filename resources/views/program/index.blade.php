
@extends('layouts.app')

@section('title', 'Program Kami - Yayasan GKM')

@section('content')
<section class="section section--program program-catalog">
    <div class="site-container">

        <div class="section-heading">
            <div>
                <span class="eyebrow">
                    KEPEDULIAN • PEMBERDAYAAN • KEMANDIRIAN
                </span>
                <h1>Program Pemberdayaan GKM</h1>
            </div>

            <p>
                Mengenal tujuh bidang program Yayasan GKM dalam
                mendukung pelayanan sosial dan pemberdayaan
                keluarga yatim dan dhuafa.
            </p>
        </div>

        <div class="program-catalog-grid">
            @foreach($programs as $program)
                <article class="program-catalog-card">
                    <a
                        href="{{ route('program.show', $program->slug) }}"
                        class="program-catalog-card__link"
                    >
                        <div class="program-catalog-card__image">
                            <img
                                src="{{ $program->foto_url }}"
                                alt="{{ $program->nama_program }}"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>

                        <div class="program-catalog-card__body">
                            <span class="card-kicker">
                                {{ $program->kategori }}
                            </span>

                            <h2>{{ $program->nama_program }}</h2>

                            <p>{{ $program->deskripsi }}</p>

                            <span class="program-catalog-card__more">
                                Selengkapnya <span aria-hidden="true">→</span>
                            </span>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>

    </div>
</section>
@endsection
