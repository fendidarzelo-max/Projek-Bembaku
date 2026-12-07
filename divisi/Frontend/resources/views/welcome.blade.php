<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TEMBAKU &mdash; Ekosistem Digital Tembakau Indonesia</title>
    <meta name="description" content="TEMBAKU menghubungkan petani lokal, pengepul, dan pembeli industri secara transparan dengan standar mutu terukur Grade A, B, C dan harga yang adil.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAF9F5;
            color: #18221B;
        }
        .organic-grain {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='180'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.8' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='180' height='180' filter='url(%23n)'/%3E%3C/svg%3E");
            background-repeat: repeat;
        }
        ::selection {
            background-color: #1F4D2B;
            color: #FFFFFF;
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
<body class="antialiased bg-[#FBF9F4] text-[#18221B]">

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
