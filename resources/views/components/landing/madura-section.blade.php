<section id="tentang-tembakau" class="w-full border-y border-outline-variant/50 py-16 md:py-24" style="background-color: rgba(247, 244, 233, 0.55);">
    <div class="w-full max-w-7xl mx-auto px-4 md:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
            <!-- Left Column: Editorial Image & Caption -->
            <figure class="lg:col-span-5 space-y-4 reveal">
                <div class="overflow-hidden rounded-xl bg-surface-container">
                    <img src="{{ asset('images/daun-tembakau.jpg') }}"
                         loading="lazy"
                         alt="Daun tembakau Indonesia berwarna cokelat keemasan yang digantung pada proses pengeringan tradisional di bawah sinar matahari"
                         class="w-full h-[360px] md:h-[460px] object-cover">
                </div>
                <figcaption class="flex items-start gap-2.5 pt-1 text-on-surface-variant">
                    <span class="material-symbols-outlined text-[18px] text-secondary mt-0.5 shrink-0" aria-hidden="true">location_on</span>
                    <p class="text-body-md leading-relaxed">
                        <strong class="font-semibold text-on-surface">Sentra Tembakau Indonesia</strong> &mdash; Proses perajangan dan penjemuran tradisional di bawah sinar matahari di berbagai sentra tembakau Indonesia menjaga kestabilan warna serta kekuatan aroma daun tembakau.
                    </p>
                </figcaption>
            </figure>

            <!-- Right Column: Structured Minimal Typography & Grade Comparison -->
            <div class="lg:col-span-7 space-y-10 reveal">
                <div class="space-y-4">
                    <p class="text-overline uppercase text-secondary tracking-[0.12em] font-bold">Warisan Agribisnis Nusantara</p>
                    <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-on-surface leading-tight">
                        Mengenal Tembakau Indonesia
                    </h2>
                    <p class="text-base text-on-surface-variant leading-relaxed">
                        Kombinasi iklim tropis, struktur tanah kaya mineral, dan kearifan lokal petani di berbagai sentra Nusantara menghasilkan daun tembakau dengan karakter aroma khas dan cita rasa autentik yang diakui secara nasional.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 pt-6 border-t border-outline-variant/60">
                    <div class="space-y-2">
                        <h3 class="text-title-md font-bold text-on-surface">Iklim Tropis &amp; Tanah Nusantara</h3>
                        <p class="text-body-md text-on-surface-variant leading-relaxed">
                            Keragaman kondisi iklim serta kandungan mineral tanah di berbagai sentra tembakau Indonesia membentuk karakter aroma khas dan pembakaran yang merata.
                        </p>
                    </div>
                    <div class="space-y-2">
                        <h3 class="text-title-md font-bold text-on-surface">Tradisi Turun-Temurun</h3>
                        <p class="text-body-md text-on-surface-variant leading-relaxed">
                            Dikelola oleh petani berpengalaman lintas generasi dari seluruh Nusantara yang memahami waktu petik daun terbaik serta teknik pengeringan alami yang presisi.
                        </p>
                    </div>
                </div>

                <x-landing.grade-list />
            </div>
        </div>
    </div>
</section>
