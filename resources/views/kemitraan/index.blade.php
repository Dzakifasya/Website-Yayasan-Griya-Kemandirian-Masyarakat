@extends('layouts.app')

@section('title', 'Kemitraan - Yayasan GKM')

@section('content')

<section class="partnership-page">

    {{-- HERO KEMITRAAN --}}
    <section class="partnership-hero">
        <div class="site-container">
            <span class="eyebrow">KEMITRAAN</span>

            <h1>Berkolaborasi untuk Kemandirian</h1>

            <p>
                Ruang kerja sama bagi organisasi, komunitas, dan dunia usaha.
            </p>
        </div>
    </section>

    {{-- SASARAN KEMITRAAN --}}
    <section class="partnership-content">
        <div class="site-container">

            <div class="partnership-cards">

                <article class="partnership-card">
                    <span class="partnership-card-number">01</span>

                    <h2>Yayasan dan lembaga sosial</h2>

                    <p>
                        Diskusikan peluang kolaborasi sesuai
                        kebutuhan program.
                    </p>
                </article>

                <article class="partnership-card">
                    <span class="partnership-card-number">02</span>

                    <h2>Komunitas masyarakat</h2>

                    <p>
                        Diskusikan peluang kolaborasi sesuai
                        kebutuhan program.
                    </p>
                </article>

                <article class="partnership-card">
                    <span class="partnership-card-number">03</span>

                    <h2>Dunia usaha</h2>

                    <p>
                        Diskusikan peluang kolaborasi sesuai
                        kebutuhan program.
                    </p>
                </article>

            </div>

            {{-- AJAKAN KEMITRAAN --}}
            <div class="partnership-cta">

                <div class="partnership-cta-content">
                    <h2>Mulai percakapan kemitraan</h2>

                    <p>
                        Informasi donasi tambahan dapat dikonfirmasi
                        melalui kontak resmi. Tidak tersedia transaksi daring.
                    </p>
                </div>

                <a href="{{ url('/kemitraan/ajukan') }}"
                   class="button button--primary">
                    Ajukan Kerja Sama
                </a>

            </div>

        </div>
    </section>

</section>

@endsection