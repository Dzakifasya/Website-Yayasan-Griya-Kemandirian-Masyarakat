const menuButton = document.querySelector('.menu-toggle');
const navigation = document.querySelector('#primary-navigation');

if (menuButton && navigation) {
    const closeMenu = () => {
        menuButton.setAttribute('aria-expanded', 'false');
        menuButton.setAttribute('aria-label', 'Buka menu navigasi');
        navigation.classList.remove('is-open');
    };

    const openMenu = () => {
        menuButton.setAttribute('aria-expanded', 'true');
        menuButton.setAttribute('aria-label', 'Tutup menu navigasi');
        navigation.classList.add('is-open');
    };

    menuButton.addEventListener('click', () => {
        const isOpen =
            menuButton.getAttribute('aria-expanded') === 'true';

        if (isOpen) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    navigation.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', closeMenu);
    });

    // Tutup ketika pengguna mengeklik area di luar menu.
    document.addEventListener('pointerdown', (event) => {
        const isOpen =
            menuButton.getAttribute('aria-expanded') === 'true';

        if (
            isOpen &&
            !navigation.contains(event.target) &&
            !menuButton.contains(event.target)
        ) {
            closeMenu();
        }
    });

    // Tutup dengan tombol Escape.
    document.addEventListener('keydown', (event) => {
        if (
            event.key === 'Escape' &&
            menuButton.getAttribute('aria-expanded') === 'true'
        ) {
            closeMenu();
            menuButton.focus();
        }
    });

    // Tutup menu ketika kembali ke tampilan desktop.
    const desktopQuery = window.matchMedia('(min-width: 701px)');
    const onDesktopChange = (event) => {
        if (event.matches) {
            closeMenu();
        }
    };

    if (typeof desktopQuery.addEventListener === 'function') {
        desktopQuery.addEventListener('change', onDesktopChange);
    } else if (typeof desktopQuery.addListener === 'function') {
        desktopQuery.addListener(onDesktopChange);
    }
}

const prefersReducedMotion = window.matchMedia(
    '(prefers-reduced-motion: reduce)'
).matches;

const revealSelectors = [
    // Beranda
    '.hero__copy',
    '.hero__visual',
    '.program-section-heading',
    '.program-feature-card',
    '.program-section-action',
    '.partnership-banner',

    // Profil
    '.profile-page-hero',
    '.profile-intro__grid',
    '.profile-section__grid',
    '.profile-section-heading',
    '.profile-vision-card',

    // Program
    '.program-catalog .section-heading',
    '.program-catalog-card',
    '.program-detail__content',

    // Publikasi
    '.publication-hero',
    '.publication-content',
    '.publication-feature__content',

    // Kemitraan
    '.partnership-hero',
    '.partnership-content',
    '.partnership-card',
    '.partnership-cta-content',
    '.partnership-form-heading',
    '.partnership-form .form-group',

    // Kontak
    '.contact-hero',
    '.contact-content',
    '.contact-information',
    '.contact-card'
];

const revealElements = document.querySelectorAll(
    revealSelectors.join(',')
);

if (
    revealElements.length > 0 &&
    !prefersReducedMotion &&
    'IntersectionObserver' in window
) {
    document.documentElement.classList.add('js-motion');

    const staggerSelectors = [
        '.program-feature-card',
        '.program-catalog-card',
        '.profile-vision-card',
        '.partnership-card',
        '.contact-card',
        '.partnership-form .form-group'
    ];

    revealElements.forEach((element, index) => {
        element.classList.add('reveal-on-scroll');

        const isStaggered = staggerSelectors.some((selector) =>
            element.matches(selector)
        );

        if (isStaggered) {
            element.style.setProperty(
                '--reveal-delay',
                `${(index % 4) * 90}ms`
            );
        }
    });

    const revealObserver = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px'
        }
    );

    revealElements.forEach((element) => {
        revealObserver.observe(element);
    });
}

// Sidebar toggle untuk seluruh halaman admin pengelola
const initAdminSidebar = () => {
    const dashboard = document.querySelector('.admin-dashboard');

    if (!dashboard) {
        return;
    }

    const sidebar = dashboard.querySelector('.admin-sidebar');

    if (!sidebar) {
        return;
    }

    const mobileQuery = window.matchMedia('(max-width: 768px)');
    const toggleButtons = dashboard.querySelectorAll(
        '[data-admin-sidebar-toggle], .admin-sidebar-toggle'
    );
    const closeButtons = dashboard.querySelectorAll(
        '[data-admin-sidebar-close], .admin-sidebar-close'
    );

    let backdrop = dashboard.querySelector(
        '[data-admin-sidebar-backdrop], .admin-sidebar-backdrop'
    );

    if (!backdrop) {
        backdrop = document.createElement('div');
        backdrop.className = 'admin-sidebar-backdrop';
        backdrop.setAttribute('data-admin-sidebar-backdrop', '');
        backdrop.setAttribute('aria-hidden', 'true');
        dashboard.appendChild(backdrop);
    }

    const isMobile = () => mobileQuery.matches;

    const syncState = () => {
        if (isMobile()) {
            const isOpen = dashboard.classList.contains('is-sidebar-open');

            toggleButtons.forEach((button) => {
                button.setAttribute('aria-expanded', String(isOpen));
                button.setAttribute(
                    'aria-label',
                    isOpen ? 'Tutup menu sidebar' : 'Buka menu sidebar'
                );
            });

            sidebar.setAttribute('aria-hidden', String(!isOpen));
            backdrop.setAttribute('aria-hidden', String(!isOpen));
            document.body.classList.toggle('admin-no-scroll', isOpen);
        } else {
            const isCollapsed = dashboard.classList.contains('is-sidebar-collapsed');
            const isOpen = !isCollapsed;

            toggleButtons.forEach((button) => {
                button.setAttribute('aria-expanded', String(isOpen));
                button.setAttribute(
                    'aria-label',
                    isOpen ? 'Tutup menu sidebar' : 'Buka menu sidebar'
                );
            });

            sidebar.setAttribute('aria-hidden', String(!isOpen));
            backdrop.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('admin-no-scroll');
        }
    };

    const closeSidebar = (returnFocus = false) => {
        if (isMobile()) {
            dashboard.classList.remove('is-sidebar-open');
        } else {
            dashboard.classList.add('is-sidebar-collapsed');
            dashboard.classList.remove('is-sidebar-open');
        }

        syncState();

        if (returnFocus && toggleButtons.length > 0) {
            toggleButtons[0].focus();
        }
    };

    const toggleSidebar = () => {
        if (isMobile()) {
            dashboard.classList.toggle('is-sidebar-open');
        } else {
            dashboard.classList.toggle('is-sidebar-collapsed');
            dashboard.classList.remove('is-sidebar-open');
        }

        syncState();
    };

    toggleButtons.forEach((button) => {
        button.addEventListener('click', toggleSidebar);
    });

    closeButtons.forEach((button) => {
        button.addEventListener('click', () => closeSidebar(true));
    });

    backdrop.addEventListener('click', () => closeSidebar(true));

    sidebar.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            if (isMobile()) {
                closeSidebar(false);
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (
            event.key === 'Escape' &&
            isMobile() &&
            dashboard.classList.contains('is-sidebar-open')
        ) {
            closeSidebar(true);
        }
    });

    const handleViewportChange = () => {
        if (isMobile()) {
            dashboard.classList.remove('is-sidebar-open');
        } else {
            dashboard.classList.remove('is-sidebar-open');
        }

        syncState();
    };

    if (typeof mobileQuery.addEventListener === 'function') {
        mobileQuery.addEventListener('change', handleViewportChange);
    } else if (typeof mobileQuery.addListener === 'function') {
        mobileQuery.addListener(handleViewportChange);
    }

    syncState();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAdminSidebar);
} else {
    initAdminSidebar();
}

// Toggle tampil/sembunyikan password di halaman login pengelola
document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const targetId = button.getAttribute('data-password-toggle');
    const input = targetId ? document.getElementById(targetId) : null;

    if (!input) {
        return;
    }

    button.addEventListener('click', () => {
        const isVisible = input.type === 'text';
        input.type = isVisible ? 'password' : 'text';
        button.textContent = isVisible ? 'Lihat' : 'Sembunyi';
        button.setAttribute('aria-pressed', String(!isVisible));
        button.setAttribute(
            'aria-label',
            isVisible ? 'Tampilkan password' : 'Sembunyikan password'
        );
    });
});
