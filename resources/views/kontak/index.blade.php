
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
                       rel="noopener noreferrer"
                       class="contact-card">

                        <span class="contact-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                        </span>

                        <div>
                            <span class="contact-label">TELEPON / WHATSAPP</span>
                            <strong>085780313834</strong>
                        </div>
                    </a>

                    <a href="mailto:yayasangkm@gmail.com"
                       class="contact-card">

                        <span class="contact-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                        </span>

                        <div>
                            <span class="contact-label">EMAIL</span>
                            <strong>yayasangkm@gmail.com</strong>
                        </div>
                    </a>

                    <div class="contact-card">

                        <span class="contact-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                        </span>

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
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Lokasi Yayasan GKM">
                        </iframe>
                    </div>

                    <div class="contact-map-footer">
                        <span>Kp. Sidamukti, Cilodong, Depok 16475</span>

                        <a
                            href="https://www.google.com/maps/search/?api=1&query=Sidamukti%20RT%2001%20RW%2003%20No%2088%2C%20Sukamaju%2C%20Cilodong%2C%20Depok%2016475"
                            target="_blank"
                            rel="noopener noreferrer">
                            Buka di Google Maps &nearr;
                        </a>
                    </div>

                </div>

            </div>

        </div>
    </section>

</section>

@endsection
