<style>
    .login-bg {
        --bg-base: #141C16;
        --photo-opacity: 0.70;
        --photo-blur: 6px;
        --noise-opacity: 0.04;

        position: relative;
        overflow: hidden;
        background-color: var(--bg-base);
    }

    .login-bg::before {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 0;
        opacity: var(--photo-opacity);
        background-image: url("{{ asset('images/login-bg.jpg') }}");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        filter: blur(var(--photo-blur));
        transform: scale(1.05);
    }

    .login-bg::after {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 0;
        opacity: var(--noise-opacity);
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='180'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.8' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='180' height='180' filter='url(%23n)'/%3E%3C/svg%3E");
        background-repeat: repeat;
    }

    .login-bg > * {
        position: relative;
        z-index: 1;
    }
</style>
