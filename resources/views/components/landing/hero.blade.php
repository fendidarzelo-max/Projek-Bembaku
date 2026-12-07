<section id="beranda" class="w-full max-w-7xl mx-auto px-4 md:px-8 pt-12 md:pt-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
        <!-- Left Content -->
        <div class="lg:col-span-6 space-y-6 reveal">
            <h1 class="text-4xl md:text-5xl lg:text-[52px] font-extrabold tracking-[-0.03em] leading-[1.1] text-on-surface">
                Ekosistem Digital Tembakau <span class="text-primary-container">Indonesia.</span>
            </h1>

            <p class="text-base md:text-lg font-normal text-on-surface-variant max-w-xl leading-relaxed">
                TEMBAKU menghubungkan petani lokal, pengepul, dan pembeli industri secara transparan. Dapatkan akses langsung ke hasil panen tembakau terbaik dengan standar mutu terukur dan harga yang adil.
            </p>

            <div class="flex flex-wrap items-center gap-3 pt-2">
                @auth
                    <a href="{{ route('products.index') }}"
                       class="inline-flex items-center justify-center gap-2 min-h-[48px] px-6 rounded-lg bg-primary-container text-on-primary text-subtitle font-subtitle hover:bg-primary active:scale-95 transition-all duration-200 whitespace-nowrap">
                        <span>Jelajahi Katalog</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="{{ auth()->user()->role === 'petani' ? route('orders.index') : route('dashboard') }}"
                       class="inline-flex items-center justify-center gap-2 min-h-[48px] px-6 rounded-lg border border-outline-variant bg-background/75 text-on-surface text-subtitle font-medium hover:border-primary-container hover:text-primary-container active:scale-95 transition-all duration-200 whitespace-nowrap">
                        <span>{{ auth()->user()->role === 'petani' ? 'Kelola Pesanan' : 'Buka Dashboard' }}</span>
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center justify-center gap-2 min-h-[48px] px-6 rounded-lg bg-primary-container text-on-primary text-subtitle font-subtitle hover:bg-primary active:scale-95 transition-all duration-200 whitespace-nowrap">
                        <span>Daftar Sekarang</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center justify-center gap-2 min-h-[48px] px-6 rounded-lg border border-outline-variant bg-background/75 text-on-surface text-subtitle font-medium hover:border-primary-container hover:text-primary-container active:scale-95 transition-all duration-200 whitespace-nowrap">
                        <span>Masuk ke Akun</span>
                    </a>
                @endauth
            </div>
        </div>

        <!-- Right Visual -->
        <div class="lg:col-span-6 reveal">
            <div class="overflow-hidden rounded-xl bg-surface-container-low">
                <img src="{{ asset('images/hero-ladang.jpg') }}"
                     alt="Hamparan ladang tembakau hijau di Indonesia saat matahari terbit bersama petani yang sedang memanen daun tembakau"
                     class="w-full h-[340px] md:h-[440px] object-cover">
            </div>
        </div>
    </div>
</section>
