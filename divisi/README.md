# Pengelompokan File Per Divisi — TEMBAKU

Folder `divisi/` mengelompokkan seluruh file proyek Laravel **TEMBAKU** berdasarkan peran/divisi tim tanpa memindahkan struktur asli Laravel (`app/`, `resources/`, `routes/`, `database/`, `config/`, `public/`, `tests/`), sehingga aplikasi tetap dapat dijalankan langsung (`php artisan serve`).

## Daftar Folder Divisi

1. **[Backend](Backend/README.md)** (12 file)
   - Controller autentikasi, produk, transaksi pesanan/pembayaran/pengiriman (`AuthController`, `ProductController`, `OrderController`, `Controller`), seluruh model Eloquent (`User`, `Product`, `Stock`, `Order`, `OrderItem`, `Payment`, `Shipment`), dan `routes/web.php`.
2. **[Frontend](Frontend/README.md)** (12 file)
   - Template Blade (`layouts/app`, `welcome`, `auth/*`, `products/*`, `orders/*`) serta aset CSS/JS (`resources/css/app.css`, `resources/js/app.js`).
3. **[Developer BI dan BA](Developer%20BI%20dan%20BA/README.md)** (3 file)
   - `DashboardController.php`, `DataController.php` (endpoint `/data/penjualan-bulanan`), dan tampilan grafik Chart.js `dashboard.blade.php`.
4. **[Developer SPK](Developer%20SPK/README.md)** (3 file)
   - `DataController.php` (endpoint JSON `/data/pemasok` untuk kriteria C1–C4) serta referensi skema dan data dummy SQL (`tembaku.sql`, `tembaku_data_dummy.sql`).
5. **[QA-Tester dan Data Engineer](QA-Tester%20dan%20Data%20Engineer/README.md)** (11 file)
   - Konfigurasi & suite pengujian PHPUnit (`phpunit.xml`, `tests/*`), skema & data dummy MySQL (`tembaku.sql`, `tembaku_data_dummy.sql`), serta migrations, factories, dan seeders.
6. **[Project Manager, Integrator, DevOps, dan Fullstack Developer](Project%20Manager%2C%20Integrator%2C%20DevOps%2C%20dan%20Fullstack%20Developer/README.md)** (32 file)
   - Dokumentasi proyek (`README.md`, `AGENTS.md`, `CLAUDE.md`), entrypoint & bootstrap (`artisan`, `public/*`, `bootstrap/*`, `app/Providers/AppServiceProvider.php`), routing integrasi (`routes/*`), konfigurasi environment/build/dependensi (`.env.example`, `composer.json`, `composer.lock`, `package.json`, `vite.config.js`), dan seluruh `config/*.php`.

> **Catatan**: Jika ada perubahan kode saat pengembangan, lakukan edit pada file asli di root proyek Laravel (`E:\Tembaku`), lalu salin ulang ke folder `divisi/` agar server tetap sinkron.
