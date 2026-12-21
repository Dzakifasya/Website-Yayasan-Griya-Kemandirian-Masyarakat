
@extends('layouts.app')

@section('title', 'Kontak - Yayasan GKM')

@section('content')

<section class="contact-page">

    {{-- HERO KONTAK --}}
    <section class="contact-hero">
        <div class="site-container">
            <span class="eyebrow">KONTAK</span>

            <h1>Hubungi Kami</h1>

            <p>Mari terhubung dengan Yayasan GKM.</p>
        </div>
    </section>

    {{-- INFORMASI KONTAK DAN PETA --}}
    <section class="contact-content">
        <div class="site-container">

            <div class="contact-layout">

                {{-- INFORMASI KONTAK --}}
                <div class="contact-information">

                    <a href="https://wa.me/6285780313834"
                       target="_blank"
                       class="contact-card">

                        <span class="contact-icon">☎</span>

                        <div>
                            <span class="contact-label">TELEPON / WHATSAPP</span>
                            <strong>085780313834</strong>
                        </div>
                    </a>

                    <a href="mailto:yayasangkm@gmail.com"
                       class="contact-card">

                        <span class="contact-icon">✉</span>

                        <div>
                            <span class="contact-label">EMAIL</span>
                            <strong>yayasangkm@gmail.com</strong>
                        </div>
                    </a>

                    <div class="contact-card">

                        <span class="contact-icon">⌖</span>

                        <div>
                            <span class="contact-label">ALAMAT</span>
                            <strong>
                                Sidamukti RT 01 RW 03 No 88,
                                Sukamaju/Cilodong, Depok 16475
                            </strong>
                        </div>
                    </div>

                </div>

                {{-- GOOGLE MAPS --}}
                <div class="contact-map-wrapper">

                    <div class="contact-map">
                        <iframe
                            src="https://www.google.com/maps?q=Sidamukti%20RT%2001%20RW%2003%20No%2088%2C%20Sukamaju%2C%20Cilodong%2C%20Depok%2016475&output=embed"
                            width="100%"
                            height="100%"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>

                    <div class="contact-map-footer">
                        <span>Kp. Sidamukti, Cilodong, Depok 16475</span>

                        <a
                            href="https://www.google.com/maps/search/?api=1&query=Sidamukti%20RT%2001%20RW%2003%20No%2088%2C%20Sukamaju%2C%20Cilodong%2C%20Depok%2016475"
                            target="_blank">
                            Buka di Google Maps ↗
                        </a>
                    </div>

                </div>

            </div>

        </div>
    </section>

</section>

@endsection
