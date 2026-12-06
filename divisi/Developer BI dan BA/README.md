# Divisi Developer BI dan BA

Berisi modul Business Intelligence & Business Analytics:
- `app/Http/Controllers/DashboardController.php` — KPI omzet, jumlah pesanan, volume terjual, harga rata-rata, dan agregasi grafik bulanan/produk/pemasok/status.
- `app/Http/Controllers/DataController.php` — endpoint JSON `/data/penjualan-bulanan` untuk analisis tren dan prediksi BA.
- `resources/views/dashboard.blade.php` — visualisasi dashboard interaktif menggunakan Chart.js.
