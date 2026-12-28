
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Yayasan GKM')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    {{-- HEADER PENGUNJUNG --}}
    @unless(request()->routeIs('pengelola.*'))

        <div class="topbar">
            <div class="site-container topbar__inner">
                <div>
                    @if(!empty($footerKontak?->nomor_telepon))
                        <span>{{ $footerKontak->nomor_telepon }}</span>
                    @endif

                    @if(!empty($footerKontak?->email))
                        <span>{{ $footerKontak->email }}</span>
                    @endif
                </div>
            </div>
        </div>

        <header class="site-header">
            <div class="site-container site-header__inner">

                <a href="{{ route('home') }}" class="brand">
                    <img
                        src="{{ asset('images/gkm/logo.webp') }}"
                        alt="Logo Yayasan GKM"
                        class="brand__logo"
                    >
                </a>

                <button
                    class="menu-toggle"
                    type="button"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    aria-controls="primary-navigation"
                >
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <nav class="main-nav" id="primary-navigation">
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('profil.index') }}">Profil</a>
                    <a href="{{ route('program.index') }}">Program</a>
                    <a href="{{ route('publikasi.index') }}">Publikasi</a>
                    <a href="{{ route('kemitraan.index') }}">Kemitraan</a>
                    <a href="{{ route('kontak.index') }}">Kontak</a>
                    <a href="{{ url('/pengelola/login') }}">Login Pengelola</a>
                   <a href="{{ url('/kemitraan') }}"
                    class="button button--primary nav-cta">
                        Hubungi Kami
                    </a>
                </nav>

            </div>
        </header>

    @endunless


    {{-- KONTEN HALAMAN --}}
    <main>
        @yield('content')
    </main>


    {{-- FOOTER PENGUNJUNG --}}
    @unless(request()->routeIs('pengelola.*'))

        <footer class="site-footer">
            <div class="site-container">

                <div class="footer-grid">

                    {{-- IDENTITAS YAYASAN --}}
                    <div class="footer-about">

                        <a href="{{ route('home') }}" class="footer-brand">
                            YAYASAN GKM
                        </a>

                        <p>
                            Bersama membangun keluarga yang berdaya
                            dan mandiri sejak 2014.
                        </p>

                        @if(!empty($footerKontak?->link_google_maps))
                            <a
                                href="{{ $footerKontak->link_google_maps }}"
                                class="footer-map"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <span aria-hidden="true">⌖</span>
                                Lihat di Google Maps
                            </a>
                        @endif

                    </div>


                    {{-- PROGRAM --}}
                    <div class="footer-programs">

                        <h2>Program Kami</h2>

                        @forelse($footerPrograms as $program)

                            <a href="{{ route('program.show', $program->slug) }}">
                                {{ $program->nama_program }}
                            </a>

                        @empty

                            <a href="{{ route('program.index') }}">
                                Santunan dan bantuan sosial
                            </a>

                            <a href="{{ route('program.index') }}">
                                Bantuan kesehatan
                            </a>

                            <a href="{{ route('program.index') }}">
                                Pendidikan anak yatim
                            </a>

                        @endforelse

                    </div>


                    {{-- KONTAK --}}
                    <div class="footer-contact">

                        <h2>Kontak Kami</h2>

                        @if(!empty($footerKontak?->whatsapp))

                            <a
                                href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $footerKontak->whatsapp) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <span aria-hidden="true">◉</span>
                                WhatsApp / Telp:
                                {{ $footerKontak->nomor_telepon ?? $footerKontak->whatsapp }}
                            </a>

                        @elseif(!empty($footerKontak?->nomor_telepon))

                            <a href="tel:{{ $footerKontak->nomor_telepon }}">
                                <span aria-hidden="true">◉</span>
                                Telp: {{ $footerKontak->nomor_telepon }}
                            </a>

                        @endif

                        @if(!empty($footerKontak?->email))

                            <a href="mailto:{{ $footerKontak->email }}">
                                <span aria-hidden="true">✉</span>
                                {{ $footerKontak->email }}
                            </a>

                        @endif

                        @if(!empty($footerKontak?->alamat))

                            <p>
                                <span aria-hidden="true">⌖</span>
                                {{ $footerKontak->alamat }}
                            </p>

                        @endif

                        @if(is_array($footerKontak?->media_sosial))

                            @foreach($footerKontak->media_sosial as $platform => $url)

                                @if(is_string($url) && filter_var($url, FILTER_VALIDATE_URL))

                                    <a
                                        href="{{ $url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        <span aria-hidden="true">◎</span>
                                        {{ ucfirst($platform) }}
                                    </a>

                                @endif

                            @endforeach

                        @endif

                    </div>

                </div>


                {{-- FOOTER BOTTOM --}}
                <div class="footer-bottom">

                    <span>
                        &copy; {{ date('Y') }}
                        Yayasan Griya Kemandirian Masyarakat.
                        Seluruh hak cipta dilindungi.
                    </span>

                    <a href="{{ route('pengelola.login') }}">
                        Masuk pengelola
                    </a>

                </div>

            </div>
        </footer>

    @endunless

</body>
</html>
