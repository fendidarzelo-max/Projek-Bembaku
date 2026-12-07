<header class="sticky top-0 z-50 bg-[#FBF9F4]/95 backdrop-blur-sm border-b border-[#E6E1D5]">
    <nav aria-label="Navigasi utama" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-20 gap-4">
            <!-- Brand -->
            <a href="#beranda"
               class="flex items-center gap-2.5 text-[#18221B] font-extrabold text-lg tracking-tight focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1F4D2B] focus-visible:ring-offset-2 rounded-lg px-1 py-0.5">
                <span class="w-8 h-8 rounded-full bg-[#1F4D2B] text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                    </svg>
                </span>
                <span>TEMBAKU</span>
            </a>

            <!-- Desktop Nav Links -->
            <div class="hidden md:flex items-center gap-7 text-sm font-medium text-[#3E4A41]">
                <a href="#beranda"
                   class="text-[#18221B] font-semibold border-b-2 border-[#1F4D2B] pb-0.5 transition hover:text-[#1F4D2B] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1F4D2B] rounded-sm">
                    Beranda
                </a>
                <a href="#tentang-tembakau"
                   class="py-1 transition hover:text-[#1F4D2B] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1F4D2B] rounded-sm">
                    Tentang Tembakau
                </a>
                <a href="#keunggulan"
                   class="py-1 transition hover:text-[#1F4D2B] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1F4D2B] rounded-sm">
                    Keunggulan
                </a>
                <a href="#katalog"
                   class="py-1 transition hover:text-[#1F4D2B] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1F4D2B] rounded-sm">
                    Katalog
                </a>
            </div>

            <!-- Desktop Actions -->
            <div class="hidden md:flex items-center gap-2.5 shrink-0">
                @auth
                    <a href="{{ route('products.index') }}"
                       class="px-4 py-2 text-sm font-semibold text-[#18221B] border border-[#D4CEC0] bg-white rounded-lg hover:bg-[#F5F2E9] active:scale-[0.98] transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1F4D2B] focus-visible:ring-offset-2 whitespace-nowrap">
                        Katalog
                    </a>
                    <a href="{{ auth()->user()->role === 'petani' ? route('orders.index') : route('dashboard') }}"
                       class="px-4 py-2 text-sm font-semibold text-white bg-[#1F4D2B] rounded-lg hover:bg-[#153728] active:scale-[0.98] transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1F4D2B] focus-visible:ring-offset-2 whitespace-nowrap">
                        {{ auth()->user()->role === 'petani' ? 'Pesanan' : 'Dashboard' }}
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 text-sm font-semibold text-[#18221B] border border-[#D4CEC0] bg-white rounded-lg hover:bg-[#F5F2E9] active:scale-[0.98] transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1F4D2B] focus-visible:ring-offset-2 whitespace-nowrap">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-4 py-2 text-sm font-semibold text-white bg-[#1F4D2B] rounded-lg hover:bg-[#153728] active:scale-[0.98] transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1F4D2B] focus-visible:ring-offset-2 whitespace-nowrap">
                        Daftar Akun
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger Button -->
            <button type="button"
                    id="mobile-menu-btn"
                    aria-expanded="false"
                    aria-controls="mobile-menu"
                    aria-label="Buka menu navigasi"
                    class="md:hidden p-2 rounded-lg border border-[#D4CEC0] text-[#18221B] bg-white hover:bg-[#F5F2E9] active:scale-[0.97] transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1F4D2B]">
                <svg id="icon-menu-open" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/>
                </svg>
                <svg id="icon-menu-close" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobile-menu" class="hidden md:hidden pb-5 pt-2 border-t border-[#E6E1D5] space-y-3">
            <div class="flex flex-col space-y-1 text-sm font-medium text-[#3E4A41]">
                <a href="#beranda" class="mobile-nav-link px-3 py-2.5 rounded-lg bg-[#EFECE3] text-[#18221B] font-semibold">Beranda</a>
                <a href="#tentang-tembakau" class="mobile-nav-link px-3 py-2.5 rounded-lg hover:bg-[#EFECE3]">Tentang Tembakau</a>
                <a href="#keunggulan" class="mobile-nav-link px-3 py-2.5 rounded-lg hover:bg-[#EFECE3]">Keunggulan</a>
                <a href="#katalog" class="mobile-nav-link px-3 py-2.5 rounded-lg hover:bg-[#EFECE3]">Katalog</a>
            </div>
            <div class="grid grid-cols-2 gap-2.5 pt-2 border-t border-[#E6E1D5]">
                @auth
                    <a href="{{ route('products.index') }}" class="py-2.5 text-center text-sm font-semibold text-[#18221B] border border-[#D4CEC0] bg-white rounded-lg hover:bg-[#F5F2E9]">Katalog</a>
                    <a href="{{ auth()->user()->role === 'petani' ? route('orders.index') : route('dashboard') }}" class="py-2.5 text-center text-sm font-semibold text-white bg-[#1F4D2B] rounded-lg hover:bg-[#153728]">{{ auth()->user()->role === 'petani' ? 'Pesanan' : 'Dashboard' }}</a>
                @else
                    <a href="{{ route('login') }}" class="py-2.5 text-center text-sm font-semibold text-[#18221B] border border-[#D4CEC0] bg-white rounded-lg hover:bg-[#F5F2E9]">Masuk</a>
                    <a href="{{ route('register') }}" class="py-2.5 text-center text-sm font-semibold text-white bg-[#1F4D2B] rounded-lg hover:bg-[#153728]">Daftar Akun</a>
                @endauth
            </div>
        </div>
    </nav>
</header>
