<section id="daftar" aria-label="Ajakan bergabung dengan TEMBAKU" class="w-full max-w-7xl mx-auto px-4 md:px-8 py-10 pb-20">
    <div class="rounded-xl bg-on-primary-fixed-variant text-on-primary p-8 md:p-14 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8 reveal">
        <div class="space-y-3 max-w-2xl">
            <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight text-on-primary">
                Bergabunglah dengan Ekosistem TEMBAKU
            </h2>
            <p class="text-base font-normal text-primary-fixed/90 leading-relaxed">
                Jadilah bagian dari transformasi agribisnis tembakau Indonesia yang lebih transparan, modern, dan menguntungkan bagi semua pihak.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            @auth
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-lg bg-surface-container-lowest text-on-primary-fixed-variant text-subtitle font-subtitle hover:bg-primary-fixed active:scale-95 transition-all duration-200 whitespace-nowrap">
                    Buka Katalog
                </a>
                <a href="{{ auth()->user()->role === 'petani' ? route('orders.index') : route('dashboard') }}"
                   class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-lg border border-primary-fixed/60 text-on-primary text-subtitle font-medium hover:bg-primary-container active:scale-95 transition-all duration-200 whitespace-nowrap">
                    {{ auth()->user()->role === 'petani' ? 'Pesanan' : 'Dashboard' }}
                </a>
            @else
                <a href="{{ route('register') }}"
                   class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-lg bg-surface-container-lowest text-on-primary-fixed-variant text-subtitle font-subtitle hover:bg-primary-fixed active:scale-95 transition-all duration-200 whitespace-nowrap">
                    Daftar Akun
                </a>
                <a href="{{ route('login') }}"
                   class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-lg border border-primary-fixed/60 text-on-primary text-subtitle font-medium hover:bg-primary-container active:scale-95 transition-all duration-200 whitespace-nowrap">
                    Masuk
                </a>
            @endauth
        </div>
    </div>
</section>
