# TEMBAKU
Aplikasi Transaksi Digital Rantai Pasok Sektor Tembakau (Kelompok UMKM Tembakau).

## Anggota
- Fendy (20241220124)
- M Aidil Bakri S (20241220086)
- Miftahol Arifin (20241220083)
- Naufal Ikbar D. H (20241220089)
- Mahrus (20241220037)
- Achmad Wail (20241220074)

## Teknologi
Laravel 13, PHP 8.3, MySQL, Bootstrap 5, Chart.js

## Cara menjalankan
1. composer install
2. Salin .env.example menjadi .env, lalu atur DB_DATABASE=tembaku dan SESSION_DRIVER=file
3. Impor tembaku.sql lalu tembaku_data_dummy.sql lewat phpMyAdmin
4. php artisan key:generate
5. php artisan serve
