<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TEMBAKU &mdash; Ekosistem Agribisnis Tembakau Indonesia</title>
    <meta name="description" content="TEMBAKU menghubungkan petani lokal, pengepul, dan pembeli industri secara transparan dengan standar mutu terukur Grade A, B, C dan harga yang adil.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-error-container": "#93000a",
                        "on-background": "#1c1c16",
                        "primary-container": "#4a7c2f",
                        "primary-fixed-dim": "#9ed67d",
                        "secondary": "#805437",
                        "primary-fixed": "#b9f296",
                        "primary": "#326318",
                        "tertiary-fixed-dim": "#ffafd7",
                        "surface-container-low": "#f7f4e9",
                        "on-tertiary": "#ffffff",
                        "surface-container-highest": "#e5e2d8",
                        "on-tertiary-fixed-variant": "#762a58",
                        "on-secondary-fixed-variant": "#653d22",
                        "on-secondary": "#ffffff",
                        "on-primary-container": "#ddffc4",
                        "inverse-primary": "#9ed67d",
                        "secondary-fixed-dim": "#f4ba96",
                        "surface": "#fcf9ef",
                        "tertiary": "#8b3b6a",
                        "on-surface": "#1c1c16",
                        "outline-variant": "#c2c9b8",
                        "inverse-on-surface": "#f4f1e6",
                        "background": "#fcf9ef",
                        "on-primary-fixed": "#082100",
                        "surface-dim": "#dddad0",
                        "tertiary-fixed": "#ffd8e9",
                        "on-secondary-container": "#794e31",
                        "on-surface-variant": "#42493c",
                        "surface-bright": "#fcf9ef",
                        "surface-tint": "#396a1f",
                        "on-tertiary-container": "#fff2f5",
                        "on-error": "#ffffff",
                        "on-secondary-fixed": "#311300",
                        "tertiary-container": "#a85383",
                        "outline": "#72796b",
                        "on-primary": "#ffffff",
                        "surface-container-high": "#ebe8de",
                        "secondary-container": "#fec29e",
                        "surface-container": "#f1eee4",
                        "error-container": "#ffdad6",
                        "surface-container-lowest": "#ffffff",
                        "surface-variant": "#e5e2d8",
                        "on-tertiary-fixed": "#3c0029",
                        "error": "#ba1a1a",
                        "secondary-fixed": "#ffdbc7",
                        "inverse-surface": "#31312a",
                        "on-primary-fixed-variant": "#215106"
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    spacing: {
                        "space-xs": "0.25rem",
                        "margin": "1rem",
                        "space-lg": "1.5rem",
                        "gutter": "1rem",
                        "space-sm": "0.5rem",
                        "space-xl": "2rem",
                        "space-md": "1rem"
                    },
                    fontFamily: {
                        "headline-lg": ["Inter"],
                        "headline-md": ["Inter"],
                        "caption": ["Inter"],
                        "overline": ["Inter"],
                        "subtitle": ["Inter"],
                        "label-bold": ["Inter"],
                        "body-md": ["Inter"],
                        "price-highlight": ["Inter"],
                        "headline-sm": ["Inter"],
                        "title-md": ["Inter"]
                    },
                    fontSize: {
                        "headline-lg": ["28px", { "lineHeight": "36px", "letterSpacing": "-0.02em", "fontWeight": "800" }],
                        "headline-md": ["22px", { "lineHeight": "28px", "letterSpacing": "-0.01em", "fontWeight": "700" }],
                        "caption": ["11px", { "lineHeight": "16px", "fontWeight": "400" }],
                        "overline": ["10px", { "lineHeight": "14px", "letterSpacing": "0.05em", "fontWeight": "600" }],
                        "subtitle": ["14px", { "lineHeight": "20px", "fontWeight": "600" }],
                        "label-bold": ["12px", { "lineHeight": "16px", "fontWeight": "700" }],
                        "body-md": ["13px", { "lineHeight": "18px", "fontWeight": "400" }],
                        "price-highlight": ["14px", { "lineHeight": "20px", "fontWeight": "800" }],
                        "headline-sm": ["18px", { "lineHeight": "24px", "fontWeight": "700" }],
                        "title-md": ["16px", { "lineHeight": "22px", "fontWeight": "700" }]
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            caret-color: #326318;
        }
        h1, h2 {
            text-wrap: balance;
        }
        .beranda-bg {
            background-color: #fcf9ef;
            background-image:
                linear-gradient(rgba(252, 249, 239, 0.76), rgba(252, 249, 239, 0.76)),
                url('{{ asset('images/landing-bg-texture.png') }}');
            background-size: 100% auto;
            background-repeat: repeat-y;
            background-position: center top;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .reveal {
            opacity: 1;
            transform: translateY(0);
            transition: opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1), transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .js-ready .reveal.is-pending {
            opacity: 0;
            transform: translateY(18px);
        }
        .js-ready .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .reveal,
            .js-ready .reveal.is-pending,
            .js-ready .reveal.is-visible {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>
    <script>
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.documentElement.classList.add('js-ready');
        }
    </script>
</head>
<body class="beranda-bg text-on-background antialiased selection:bg-primary-fixed selection:text-on-primary-fixed">

    <x-landing.navbar />

    <main>
        <x-landing.hero />
        <x-landing.stat-strip />
        <x-landing.madura-section />
        <x-landing.feature-grid />
        <x-landing.catalog-cta />
        <x-landing.cta-banner />
    </main>

    <x-landing.footer />

    <script>
        (function () {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            const iconOpen = document.getElementById('icon-menu-open');
            const iconClose = document.getElementById('icon-menu-close');

            if (btn && menu) {
                btn.addEventListener('click', function () {
                    const isHidden = menu.classList.toggle('hidden');
                    btn.setAttribute('aria-expanded', String(!isHidden));
                    iconOpen?.classList.toggle('hidden', !isHidden);
                    iconClose?.classList.toggle('hidden', isHidden);
                });

                menu.querySelectorAll('.mobile-nav-link').forEach(function (link) {
                    link.addEventListener('click', function () {
                        menu.classList.add('hidden');
                        btn.setAttribute('aria-expanded', 'false');
                        iconOpen?.classList.remove('hidden');
                        iconClose?.classList.add('hidden');
                    });
                });
            }

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            const reveals = document.querySelectorAll('.reveal');
            if ('IntersectionObserver' in window && reveals.length) {
                reveals.forEach(function (el) {
                    const rect = el.getBoundingClientRect();
                    if (rect.top > window.innerHeight * 0.92) {
                        el.classList.add('is-pending');
                    }
                });

                const observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.remove('is-pending');
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });

                reveals.forEach(function (el) {
                    if (el.classList.contains('is-pending')) {
                        observer.observe(el);
                    }
                });
            }
        })();
    </script>
</body>
</html>
