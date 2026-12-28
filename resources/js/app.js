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
    window.addEventListener('resize', () => {
        if (window.innerWidth > 700) {
            closeMenu();
        }
    });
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
