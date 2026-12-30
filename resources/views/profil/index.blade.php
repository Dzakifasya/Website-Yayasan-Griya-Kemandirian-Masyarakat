
@extends('layouts.app')

@section('title', 'Profil Yayasan - Yayasan GKM')

@section('content')

<section class="profile-page">

    @php
        $deskripsiHero = $profil?->deskripsi
            ?: 'Yayasan Griya Kemandirian Masyarakat hadir untuk mendukung keluarga yatim dan dhuafa melalui pelayanan sosial dan pemberdayaan yang berkelanjutan.';

        $tentangKami = $profil?->sejarah
            ?: "Griya Kemandirian Masyarakat (GKM) merupakan yayasan nirlaba yang berfokus pada pelayanan sosial dan pemberdayaan keluarga yatim dan dhuafa. Berlandaskan nilai-nilai Islam, semangat kemanusiaan, dan kepedulian sosial, GKM hadir untuk membantu keluarga menghadapi berbagai tantangan kehidupan.\n\nMelalui berbagai bidang pelayanan, GKM mendukung pemenuhan kebutuhan dasar keluarga, pendidikan anak, kesehatan, serta pemberdayaan ekonomi agar keluarga dapat tumbuh lebih sejahtera, berdaya, dan mandiri.";

        $visiGKM = $profil?->visi
            ?: 'Terwujudnya keluarga yatim dan dhuafa yang lebih sejahtera, berdaya, dan mandiri melalui pelayanan sosial serta pemberdayaan berkelanjutan berlandaskan nilai-nilai Islam.';

        $daftarMisi = [
            'Pelayanan sosial bagi keluarga yatim dan dhuafa',
            'Pemenuhan kebutuhan pangan, kesehatan, dan pendidikan',
            'Keberlanjutan pendidikan anak yatim',
            'Pemberdayaan ekonomi keluarga',
            'Pendampingan keluarga yang humanis dan bermartabat',
            'Penghimpunan dan penyaluran ZIS sesuai ketentuan',
            'Kolaborasi dan tata kelola yang bertanggung jawab',
        ];
    @endphp

    {{-- HERO PROFIL --}}
    <section class="profile-page-hero">
        <div class="site-container">

            <span class="eyebrow">PROFIL</span>

            <h1>Mengenal Yayasan GKM</h1>

            <p>
                Pelayanan sosial yang humanis dan berkelanjutan.
            </p>

        </div>
    </section>

    {{-- PENGENALAN YAYASAN --}}
    <section class="profile-intro">
        <div class="site-container profile-intro__grid">

            <div class="profile-intro__image">
                <img
                    src="{{ $profil?->foto
                        ? asset('storage/' . $profil->foto)
                        : asset('images/gkm/beranda-utama.webp') }}"
                    alt="Dokumentasi Yayasan Griya Kemandirian Masyarakat"
                    loading="eager"
                    fetchpriority="high"
                    decoding="async"
                >
            </div>

            <div class="profile-intro__content">

                <h2>Sejak 2014</h2>

                <p>
                    {{ $deskripsiHero }}
                </p>

            </div>

        </div>
    </section>

    {{-- TENTANG KAMI --}}
    <section class="profile-section">
        <div class="site-container profile-section__grid">

            <div class="profile-section__title">

                <span class="eyebrow">TENTANG KAMI</span>

                <h2>
                    {{ $profil?->nama_yayasan
                        ?: 'Yayasan Griya Kemandirian Masyarakat' }}
                </h2>

            </div>

            <div class="profile-section__text">

                @foreach (preg_split('/\r\n|\r|\n/', trim($tentangKami)) as $paragraf)
                    @if (trim($paragraf) !== '')
                        <p>{{ trim($paragraf) }}</p>
                    @endif
                @endforeach

            </div>

        </div>
    </section>

    {{-- VISI DAN MISI --}}
    <section class="profile-vision">
        <div class="site-container">

            <div class="profile-section-heading">

                <span class="eyebrow">ARAH DAN TUJUAN</span>

                <h2>Visi dan Misi Kami</h2>

                <p>
                    Landasan GKM dalam memberikan pelayanan sosial,
                    meningkatkan kesejahteraan, dan membangun
                    kemandirian keluarga secara berkelanjutan.
                </p>

            </div>

            <div class="profile-vision__grid">

                {{-- KARTU VISI --}}
                <article class="profile-vision-card">

                    <span class="profile-vision-card__number">
                        VISI KAMI
                    </span>

                    <h3>Tujuan yang Ingin Diwujudkan</h3>

                    <p>{{ $visiGKM }}</p>

                </article>

                {{-- KARTU MISI (GABUNGAN) --}}
                <article class="profile-vision-card profile-vision-card--mission">

                    <span class="profile-vision-card__number">
                        MISI KAMI
                    </span>

                    <h3>Langkah yang Kami Jalankan</h3>

                    <ol class="profile-mission-list">
                        @foreach ($daftarMisi as $index => $misi)
                            <li>
                                <span class="profile-mission-list__num">
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="profile-mission-list__text">
                                    {{ $misi }}
                                </span>
                            </li>
                        @endforeach
                    </ol>

                </article>

            </div>

        </div>
    </section>

    {{-- PROGRAM YAYASAN --}}
    <section class="profile-program">
        <div class="site-container profile-program__inner">

            <div>

                <span class="eyebrow">
                    KEPEDULIAN DAN PEMBERDAYAAN
                </span>

                <h2>
                    Bersama Membangun Keluarga yang Berdaya dan Mandiri.
                </h2>

                <p>
                    Dari pelayanan sosial hingga pemberdayaan ekonomi,
                    setiap program GKM diarahkan untuk membantu keluarga
                    yatim dan dhuafa memperoleh kesempatan hidup yang
                    lebih baik.
                </p>

            </div>

            <a href="{{ route('program.index') }}"
               class="button button--primary">
                Lihat Program Kami →
            </a>

        </div>
    </section>

</section>

@endsection
