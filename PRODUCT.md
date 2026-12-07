# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Seimbang untuk seluruh rantai pasok tembakau:
- **Petani**: penjual hasil panen tembakau (Grade A, B, C) yang mengelola produk dan stok batch panen.
- **Pengepul**: perantara/pembeli dari petani sekaligus penjual ke pabrik.
- **Pabrik**: pembeli bahan baku industri rokok/kretek yang memesan, membayar, melacak pengiriman, dan memberi penilaian produk.
- **Admin**: pengelola keseluruhan ekosistem, transaksi, serta analitik.

## Product Purpose

Platform ekosistem digital rantai pasok agribisnis tembakau (TEMBAKU) yang menghubungkan petani, pengepul, dan pembeli industri secara transparan dengan pencatatan stok, transaksi pemesanan, pembayaran simulasi, pelacakan pengiriman, SPK pemilihan pemasok, serta Dashboard Business Intelligence (BI) & Business Analytics (BA).

## Positioning

Transaksi digital rantai pasok terpadu dari hulu ke hilir: katalog terstruktur berdasarkan grade (A/B/C), pengurangan stok batch panen otomatis berbasis FIFO, alur pembayaran simulasi lokal tanpa payment gateway asli, pelacakan pengiriman, serta dukungan data untuk SPK (SAW) dan BI/BA dalam satu aplikasi web berbahasa Indonesia penuh.

## Operating Context

- Digunakan dalam bahasa Indonesia penuh dengan format mata uang Rupiah (`Rp`).
- Pembayaran menggunakan simulasi lokal (QRIS, Transfer Bank Virtual Account, E-Wallet) tanpa integrasi payment gateway eksternal.
- Pengujian dan demonstrasi menggunakan skema MySQL (`database/tembaku.sql`) dan data akun demo (`database/tembaku_data_dummy.sql`).

## Capabilities and Constraints

- Autentikasi & otorisasi berbasis peran (`petani`, `pengepul`, `pabrik`, `admin`).
- Manajemen produk & stok batch (`stocks`), pemesanan & pengurangan stok FIFO, pengiriman & penerimaan, serta penilaian bintang (`product_reviews`).
- Dashboard BI, SPK Pemasok (metode SAW), dan Analisis BA (MA-3 & regresi linear).
- Kendala teknis: menggunakan Laravel 13, PHP 8.3+, MySQL, Blade, Tailwind CSS, dan Chart.js.

## Brand Commitments

- Nama platform: **TEMBAKU** / **TEMBAKU ID**.
- Bahasa antarmuka: Bahasa Indonesia penuh.
- Aset merek: `public/img/logo.svg`, ilustrasi daun tembakau SVG di `public/img/`, serta aset gambar landing page di `public/images/`.

## Evidence on Hand

- Skema database: `database/tembaku.sql`
- Data dummy & akun demo: `database/tembaku_data_dummy.sql`
- Aplikasi web Laravel berjalan di `routes/web.php` dan `resources/views/`

## Product Principles

1. **Transparansi Rantai Pasok**: Harga per kg, grade mutu (A/B/C), stok tersedia, dan status pesanan harus jelas bagi petani, pengepul, dan pabrik.
2. **Keandalan Transaksi & Stok**: Pengurangan stok FIFO dan perubahan status pesanan berjalan konsisten dan aman.
3. **Kejelasan Operasional Berbasis Data**: Menyajikan KPI, SPK pemasok, dan proyeksi penjualan yang mudah dipindai dan ditindaklanjuti.
4. **Aksesibilitas Praktis**: Antarmuka berbahasa Indonesia yang lugas, responsif di desktop maupun perangkat mobile.
