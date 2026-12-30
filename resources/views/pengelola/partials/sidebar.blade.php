<aside class="admin-sidebar" id="admin-sidebar" aria-label="Navigasi Pengelola">
    <div class="admin-brand">
        <a href="{{ route('pengelola.dashboard') }}" class="admin-brand-logo" aria-label="Dashboard Yayasan GKM">
            <img
                src="{{ asset('images/gkm/logo.webp') }}"
                alt="Logo Yayasan GKM"
            >
        </a>

        <button
            type="button"
            class="admin-sidebar-close"
            data-admin-sidebar-close
            aria-label="Tutup menu sidebar"
        >
            &times;
        </button>
    </div>

    <nav class="admin-navigation">
        <a
            href="{{ route('pengelola.dashboard') }}"
            class="{{ request()->routeIs('pengelola.dashboard') ? 'active' : '' }}"
        >
            Dashboard
        </a>

        <a
            href="{{ route('pengelola.konten.index') }}"
            class="{{ request()->routeIs('pengelola.konten.index', 'pengelola.konten.edit') ? 'active' : '' }}"
        >
            Kelola konten
        </a>

        <a
            href="{{ route('pengelola.konten.create') }}"
            class="{{ request()->routeIs('pengelola.konten.create') ? 'active' : '' }}"
        >
            Tambah konten
        </a>

        <a href="{{ route('home') }}">
            Lihat website
        </a>
    </nav>

    <div class="admin-sidebar-bottom">
        <form action="{{ route('pengelola.logout') }}" method="POST">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </div>
</aside>

<div class="admin-sidebar-backdrop" data-admin-sidebar-backdrop aria-hidden="true"></div>
