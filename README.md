# TEMBAKU

Aplikasi Transaksi Digital Rantai Pasok Sektor Tembakau (Kelompok UMKM Tembakau, Proyek Technopreneurship).

TEMBAKU menghubungkan petani, pengepul, dan pabrik dalam satu aplikasi web berbahasa Indonesia: katalog produk berdasarkan grade (A/B/C), stok batch panen, pemesanan, pembayaran (simulasi), pengiriman, serta modul BI, BA, dan SPK.

## Anggota

| Nama | NIM | Peran |
|---|---|---|
| Fendy | 20241220124 | Project Manager, integrator, DevOps |
| M Aidil Bakri S | 20241220086 | Backend Developer (e-Business) |
| Miftahol Arifin | 20241220083 | Frontend Developer dan UI/UX |
| Naufal Ikbar D. H | 20241220089 | Developer BI dan BA |
| Mahrus | 20241220037 | Developer SPK |
| Achmad Wail | 20241220074 | QA/Tester dan Data Engineer |

## Teknologi

- PHP 8.3 atau lebih baru, Laravel 13
- MySQL (XAMPP)
- Blade, Tailwind CSS 4 (Vite), Chart.js

## Modul (kode di repository)

| Modul | Controller |
|---|---|
| Autentikasi dan peran (petani, pengepul, pabrik, admin) | `AuthController` |
| Produk dan stok | `ProductController` |
| Pemesanan, pembayaran (simulasi), pengiriman, riwayat | `OrderController` |
| Dashboard BI | `DashboardController` |
| SPK pemilihan pemasok (metode SAW) | `SpkController` |
| Analisis BA | `AnalyticsController` |
| Data JSON untuk SPK dan BA | `DataController` |

## Cara menjalankan

Prasyarat: PHP 8.3+, Composer, Node.js, dan XAMPP (MySQL menyala).

1. Clone repository dan masuk ke foldernya.
2. `composer install`
3. Salin `.env.example` menjadi `.env`, lalu atur:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tembaku
   DB_USERNAME=root
   DB_PASSWORD=
   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```
4. `php artisan key:generate`
5. Buka phpMyAdmin, lalu impor berurutan: `database/tembaku.sql` kemudian `database/tembaku_data_dummy.sql`.
6. `npm install` lalu `npm run build` (diperlukan agar tampilan Tailwind muncul).
7. Jalankan server dengan `php artisan serve`, atau klik dua kali `start.bat` (menyalakan MySQL XAMPP bila belum aktif, lalu server di http://127.0.0.1:8000).

**Penting:** jangan menjalankan `composer setup` atau `php artisan migrate`. Struktur database dibuat dari `database/tembaku.sql`, sehingga migration bawaan Laravel akan bentrok.

## Akun demo

Semua akun memakai password `password`.

| Email | Peran |
|---|---|
| admin@tembaku.test | admin |
| slamet@tembaku.test | petani |
| tanimakmur@tembaku.test | pengepul |
| nusantara@tembaku.test | pabrik |

Daftar lengkap akun ada di `database/tembaku_data_dummy.sql`.

## Catatan

- Seluruh data pada `tembaku_data_dummy.sql` adalah data simulasi untuk pengujian, bukan data transaksi nyata.
- Pembayaran bersifat simulasi lokal (Transfer Bank, E-Wallet, QRIS) dan belum terhubung payment gateway.
