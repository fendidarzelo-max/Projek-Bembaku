<header class="sticky top-0 z-50 w-full bg-background/95 backdrop-blur-sm border-b border-outline-variant/50">
    <div class="w-full max-w-7xl mx-auto px-4 md:px-8 h-16 flex items-center justify-between">
        <!-- Brand Logo -->
        <a href="#beranda"
           class="flex items-center gap-2.5 group focus:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-lg">
            <img src="{{ asset('img/logo.svg') }}" alt="" class="w-8 h-8 rounded-lg shrink-0" aria-hidden="true">
            <span class="text-title-md font-extrabold text-primary tracking-tight">TEMBAKU</span>
        </a>

        <!-- Navigation Links (Desktop) -->
        <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-8">
            <a href="#beranda"
               class="text-primary text-subtitle font-subtitle border-b-2 border-primary py-1 transition-colors duration-200">
                Beranda
            </a>
            <a href="#tentang-tembakau"
               class="text-on-surface-variant text-subtitle font-medium hover:text-primary transition-colors duration-200">
                Tentang Tembakau
            </a>
            <a href="#keunggulan"
               class="text-on-surface-variant text-subtitle font-medium hover:text-primary transition-colors duration-200">
                Keunggulan
            </a>
            <a href="#katalog"
               class="text-on-surface-variant text-subtitle font-medium hover:text-primary transition-colors duration-200">
                Katalog
            </a>
        </nav>

        <!-- Trailing Actions -->
        <div class="flex items-center gap-3">
            @auth
                <a href="{{ route('products.index') }}"
                   class="hidden sm:inline-flex items-center justify-center min-h-[40px] px-4 rounded-lg border border-outline-variant text-on-surface text-subtitle font-medium hover:border-primary-container hover:text-primary-container active:scale-95 transition-all duration-200 whitespace-nowrap">
                    Katalog
                </a>
                <a href="{{ auth()->user()->role === 'petani' ? route('orders.index') : route('dashboard') }}"
                   class="inline-flex items-center justify-center min-h-[40px] px-4 rounded-lg bg-primary-container text-on-primary text-subtitle font-subtitle hover:bg-primary active:scale-95 transition-all duration-200 whitespace-nowrap">
                    {{ auth()->user()->role === 'petani' ? 'Pesanan' : 'Dashboard' }}
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="hidden sm:inline-flex items-center justify-center min-h-[40px] px-4 rounded-lg border border-outline-variant text-on-surface text-subtitle font-medium hover:border-primary-container hover:text-primary-container active:scale-95 transition-all duration-200 whitespace-nowrap">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="inline-flex items-center justify-center min-h-[40px] px-4 rounded-lg bg-primary-container text-on-primary text-subtitle font-subtitle hover:bg-primary active:scale-95 transition-all duration-200 whitespace-nowrap">
                    Daftar Akun
                </a>
            @endauth

            <button type="button"
                    id="mobile-menu-btn"
                    aria-expanded="false"
                    aria-controls="mobile-menu"
                    aria-label="Buka menu"
                    class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-container-low">
                <span id="icon-menu-open" class="material-symbols-outlined" aria-hidden="true">menu</span>
                <span id="icon-menu-close" class="material-symbols-outlined hidden" aria-hidden="true">close</span>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-menu" class="hidden md:hidden bg-background border-t border-outline-variant/50 px-4 pb-4 pt-2 space-y-1">
        <a href="#beranda" class="mobile-nav-link block px-3 py-2.5 rounded-lg bg-surface-container-low text-primary font-label-bold">Beranda</a>
        <a href="#tentang-tembakau" class="mobile-nav-link block px-3 py-2.5 rounded-lg text-on-surface-variant text-subtitle font-medium hover:bg-surface-container-low">Tentang Tembakau</a>
        <a href="#keunggulan" class="mobile-nav-link block px-3 py-2.5 rounded-lg text-on-surface-variant text-subtitle font-medium hover:bg-surface-container-low">Keunggulan</a>
        <a href="#katalog" class="mobile-nav-link block px-3 py-2.5 rounded-lg text-on-surface-variant text-subtitle font-medium hover:bg-surface-container-low">Katalog</a>
        <div class="pt-3 flex gap-2">
            @auth
                <a href="{{ route('products.index') }}" class="flex-1 inline-flex items-center justify-center min-h-[42px] rounded-lg border border-outline-variant text-on-surface text-subtitle font-medium">Katalog</a>
                <a href="{{ auth()->user()->role === 'petani' ? route('orders.index') : route('dashboard') }}" class="flex-1 inline-flex items-center justify-center min-h-[42px] rounded-lg bg-primary-container text-on-primary text-subtitle font-subtitle">{{ auth()->user()->role === 'petani' ? 'Pesanan' : 'Dashboard' }}</a>
            @else
                <a href="{{ route('login') }}" class="flex-1 inline-flex items-center justify-center min-h-[42px] rounded-lg border border-outline-variant text-on-surface text-subtitle font-medium">Masuk</a>
                <a href="{{ route('register') }}" class="flex-1 inline-flex items-center justify-center min-h-[42px] rounded-lg bg-primary-container text-on-primary text-subtitle font-subtitle">Daftar Akun</a>
            @endauth
        </div>
    </div>
</header>
