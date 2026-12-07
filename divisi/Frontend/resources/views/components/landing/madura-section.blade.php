<section id="tentang-tembakau" class="relative overflow-hidden bg-[#F3F6F1] py-14 sm:py-20">
    <!-- Ambient Radial Glow (Hijau Daun Tembakau & Cokelat Keemasan) -->
    <div aria-hidden="true" class="pointer-events-none select-none absolute inset-0 z-0"
         style="background-image: radial-gradient(circle at 0% 10%, rgba(46, 90, 39, 0.10) 0%, transparent 42%), radial-gradient(circle at 100% 90%, rgba(212, 163, 115, 0.12) 0%, transparent 45%);">
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            <!-- Left Photo + Caption -->
            <figure class="lg:col-span-5 space-y-3 reveal">
                <div class="rounded-2xl overflow-hidden border border-[#DFE4DA] bg-[#EAEFE7] aspect-[4/4.2]">
                    <img src="{{ asset('images/daun-tembakau.jpg') }}"
                         loading="lazy"
                         alt="Daun tembakau Indonesia berwarna cokelat keemasan yang digantung pada proses pengeringan tradisional di bawah sinar matahari"
                         class="w-full h-full object-cover">
                </div>
                <figcaption class="flex items-start gap-2 text-xs sm:text-sm text-[#4A564D] leading-relaxed pt-1">
                    <svg class="w-4 h-4 text-[#8C5A32] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                    <span>
                        <strong class="text-[#18221B] font-semibold">Sentra Tembakau Indonesia</strong> &mdash; Proses perajangan dan penjemuran tradisional di bawah sinar matahari di berbagai sentra tembakau Indonesia menjaga kestabilan warna serta kekuatan aroma daun tembakau.
                    </span>
                </figcaption>
            </figure>

            <!-- Right Narrative + Grade List -->
            <div class="lg:col-span-7 space-y-6 reveal">
                <div class="space-y-3">
                    <p class="text-xs font-bold tracking-[0.12em] uppercase text-[#8C5A32]">
                        WARISAN AGRIBISNIS NUSANTARA
                    </p>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#18221B] tracking-[-0.02em] leading-tight">
                        Mengenal Tembakau Indonesia
                    </h2>
                    <p class="text-sm sm:text-base text-[#3E4A41] leading-relaxed max-w-2xl">
                        Kombinasi iklim tropis, struktur tanah kaya mineral, dan kearifan lokal petani di berbagai sentra Indonesia menghasilkan daun tembakau dengan karakter aroma tajam dan cita rasa autentik yang diakui secara nasional.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2">
                    <div class="space-y-1.5">
                        <h3 class="text-sm font-bold text-[#18221B]">Iklim Tropis &amp; Tanah Nusantara</h3>
                        <p class="text-sm text-[#4A564D] leading-relaxed">
                            Keragaman kondisi iklim serta kandungan mineral tanah di sentra tembakau Indonesia membentuk karakter aroma tajam dan pembakaran yang merata.
                        </p>
                    </div>
                    <div class="space-y-1.5">
                        <h3 class="text-sm font-bold text-[#18221B]">Tradisi Turun-Temurun</h3>
                        <p class="text-sm text-[#4A564D] leading-relaxed">
                            Dikelola oleh petani berpengalaman lintas generasi dari seluruh Nusantara yang memahami waktu petik daun terbaik serta teknik pengeringan alami yang presisi.
                        </p>
                    </div>
                </div>

                <x-landing.grade-list />
            </div>
        </div>
    </div>
</section>
