# Divisi Developer SPK

Berisi penyedia data dan referensi struktur database untuk modul Sistem Pendukung Keputusan (SPK) pemilihan pemasok:
- `app/Http/Controllers/DataController.php` — method `pemasok()` pada endpoint `/data/pemasok` yang menyediakan kriteria:
  - `c1_kualitas`: rata-rata skor grade produk (`A=5`, `B=3`, `C=1`)
  - `c2_harga_per_kg`: rata-rata harga per kg
  - `c3_kapasitas_kg`: total stok (kg)
  - `c4_ketepatan_persen`: persentase pesanan selesai dari seluruh pesanan yang tidak dibatalkan
- `database/tembaku.sql` & `database/tembaku_data_dummy.sql` — struktur tabel dan data dummy pemasok/produk/stok/pesanan.
