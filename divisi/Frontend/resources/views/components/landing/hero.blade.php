<section id="beranda" class="relative overflow-hidden bg-[#FAF9F5] py-12 sm:py-16 lg:py-20">
    <!-- Background Perkebunan Tembakau Berkabut (Soft Blur & Airy Mist) -->
    <div aria-hidden="true" class="pointer-events-none select-none absolute inset-0 z-0 overflow-hidden">
        <img src="{{ asset('images/hero-ladang.jpg') }}"
             alt=""
             class="absolute inset-0 w-full h-full object-cover blur-[3px] scale-105 opacity-75">
        <div class="absolute inset-0 bg-gradient-to-r from-[#FAF9F5]/95 via-[#FAF9F5]/85 to-[#FAF9F5]/65"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-[#FAF9F5]/75 via-transparent to-[#FAF9F5]/60"></div>
        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#FAF9F5] to-transparent"></div>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <!-- Left Copy -->
            <div class="lg:col-span-6 space-y-6 reveal">
                <h1 class="text-4xl sm:text-5xl lg:text-[3.35rem] font-extrabold text-[#18221B] leading-[1.1] tracking-[-0.025em]">
                    Ekosistem Digital<br>
                    Tembakau<br>
                    <span class="text-[#2D6A4F]">Indonesia.</span>
                </h1>

                <p class="text-base sm:text-[17px] text-[#3E4A41] leading-relaxed max-w-xl">
                    TEMBAKU menghubungkan petani lokal, pengepul, dan pembeli industri secara transparan. Dapatkan akses langsung ke hasil panen tembakau terbaik dengan standar mutu terukur dan harga yang adil.
                </p>

                <div class="flex flex-wrap items-center gap-3.5 pt-1">
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center justify-center gap-2 px-6 py-3.5 text-sm font-semibold text-white bg-[#1F4D2B] rounded-xl hover:bg-[#153728] active:scale-[0.98] transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1F4D2B] focus-visible:ring-offset-2 whitespace-nowrap">
                        <span>Daftar Sekarang</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center justify-center px-6 py-3.5 text-sm font-semibold text-[#18221B] bg-white/95 border border-[#D4CEC0] rounded-xl hover:bg-[#F5F2E9] hover:border-[#B9B19F] active:scale-[0.98] transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1F4D2B] focus-visible:ring-offset-2 whitespace-nowrap">
                        Masuk ke Akun
                    </a>
                </div>
            </div>

            <!-- Right Hero Photo -->
            <div class="lg:col-span-6 reveal">
                <div class="rounded-2xl overflow-hidden border border-[#E6E1D5] bg-[#EFECE3] aspect-[4/3]">
                    <img src="{{ asset('images/hero-ladang.jpg') }}"
                         alt="Hamparan ladang tembakau hijau di Indonesia saat matahari terbit bersama petani yang sedang memanen daun tembakau"
                         class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </div>
</section>
