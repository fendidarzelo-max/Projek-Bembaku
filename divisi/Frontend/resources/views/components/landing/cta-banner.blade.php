<section aria-label="Ajakan bergabung dengan TEMBAKU" class="relative overflow-hidden bg-[#FAF9F5] py-12 sm:py-16">
    <!-- Subtle Plantation Photo + Organic Grain -->
    <div aria-hidden="true" class="pointer-events-none select-none absolute inset-0 z-0 overflow-hidden">
        <img src="{{ asset('images/hero-ladang.jpg') }}"
             loading="lazy"
             alt=""
             class="absolute inset-0 w-full h-full object-cover blur-[2px] scale-105 opacity-[0.06]">
        <div class="absolute inset-0 organic-grain opacity-[0.035]"></div>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-[#1F4D2B] rounded-2xl px-6 py-10 sm:px-12 sm:py-14 flex flex-col lg:flex-row lg:items-center justify-between gap-8 reveal">
            <div class="space-y-3 max-w-xl">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight leading-tight">
                    Bergabunglah dengan Ekosistem TEMBAKU
                </h2>
                <p class="text-sm sm:text-base text-[#DCEBE0] leading-relaxed">
                    Jadilah bagian dari transformasi agribisnis tembakau Indonesia yang lebih transparan, modern, dan menguntungkan bagi semua pihak.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                @auth
                    <a href="{{ route('products.index') }}"
                       class="px-6 py-3 text-sm font-semibold text-[#18221B] bg-white rounded-xl hover:bg-[#F5F2E9] active:scale-[0.98] transition focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#1F4D2B] whitespace-nowrap">
                        Buka Katalog
                    </a>
                    <a href="{{ auth()->user()->role === 'petani' ? route('orders.index') : route('dashboard') }}"
                       class="px-6 py-3 text-sm font-semibold text-white border border-white/40 rounded-xl hover:bg-white/10 active:scale-[0.98] transition focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#1F4D2B] whitespace-nowrap">
                        {{ auth()->user()->role === 'petani' ? 'Pesanan' : 'Dashboard' }}
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="px-6 py-3 text-sm font-semibold text-[#18221B] bg-white rounded-xl hover:bg-[#F5F2E9] active:scale-[0.98] transition focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#1F4D2B] whitespace-nowrap">
                        Daftar Akun
                    </a>
                    <a href="{{ route('login') }}"
                       class="px-6 py-3 text-sm font-semibold text-white border border-white/40 rounded-xl hover:bg-white/10 active:scale-[0.98] transition focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#1F4D2B] whitespace-nowrap">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </div>
</section>
