# 🌿 TEMBAKU ID - Tobacco Trading & Supply Platform

Aplikasi web terpadu untuk ekosistem perdagangan dan rantai pasok tembakau Indonesia. Menghubungkan pabrikan rokok (seperti *PR Sinar Mas*, *PT Gudang Garam*, *PT Djarum*), industri sigaret kretek tangan/mesin, dengan koperasi petani dan pengepul tembakau nusantara.

Aplikasi ini dibangun secara persis mengikuti spesifikasi dan rancangan desain dari [Figma Tembaku Design](https://www.figma.com/design/9Inpx4GWgGDHN36eS2UeST/Tembaku?node-id=12-3).

---

## 🚀 Fitur Unggulan

1. **Dashboard & Bursa Tembakau (Figma Screen 1)**
   - Metrik KPI real-time (Pesanan Aktif, Total Nilai Transaksi, Armada Pengiriman Truk, Stok Mitra).
   - Ticker Harga Resmi Pasar Tembakau Hari Ini (Virginia, Madura, Jawa, Srinthil) dengan indikator fluktuasi harga (▲/▼/●).
   - Tabel Pesanan Aktif dengan filter status (Menunggu, Dikonfirmasi, Diproses, Dikirim Truk, Selesai).
   - Katalog Cepat dan live feed notifikasi sistem.

2. **Katalog Tembakau Lengkap (Figma Screen 2)**
   - Komoditas tembakau unggulan Indonesia (Virginia Bojonegoro, Madura Pamekasan, Jawa Temanggung, Srinthil Lereng Sumbing, Kasturi Jember, Virginia Lombok).
   - Filter dinamis berdasarkan varietas tembakau dan tingkatan kualitas (Grade A, Grade B, Grade Super).
   - Pencarian instan dan pengurutan harga/stok/popularitas.
   - Modal Detail Produk interaktif dilengkapi **Kalkulator Pembelian & Biaya Instan** berbasis slider.

3. **Form Buat Pesanan Digital (Figma Screen 3)**
   - Rincian produk terpilih dan garansi mutu kadar air & sertifikasi karantina.
   - Input kuantitas (kg) dengan tombol preset (+100 kg, +300 kg, +500 kg, +1.000 kg).
   - Kalkulasi otomatis biaya kargo/truk ekspedisi berdasarkan tonase dan jarak pengiriman.
   - Validasi stok cerdas mencegah over-ordering.

4. **Multi-Metode Pembayaran & Payment Gateway (Figma Screen 4)**
   - **QRIS**: Standar QRIS Nasional dengan hitung mundur timer 15 menit dan tombol **Simulasi Pembayaran Instan** untuk pengujian langsung tanpa hambatan.
   - **Virtual Account (VA)**: Pilihan bank nasional (BCA, Mandiri, BRI, BNI) dengan fitur 1-klik salin nomor VA.
   - **E-Wallet**: GoPay, OVO, DANA, ShopeePay.
   - Animasi selebrasi confetti interaktif saat pembayaran berhasil diverifikasi.

5. **Pelacakan Truk Ekspedisi & Riwayat Pengiriman (Figma Screen 5)**
   - Status alur pesanan bertahap (*Order Dibuat ➔ Lunas ➔ Sortir & QC Pengepul ➔ Truk Kargo Jalan ➔ Tiba di Pabrik*).
   - Nomor resi pengiriman, nama supir truk, dan plat nomor kendaraan ekspedisi.
   - Progress bar pelacakan pengiriman dinamis.

6. **Nota Transaksi & Cetak Invoice Resmi**
   - Modal cetak bukti pesanan dan invoice berstandar resmi pabrikan rokok, siap dicetak atau disimpan sebagai PDF.

7. **Panel Mitra Pengepul & Pengelola Gudang (Admin Panel)**
   - Perbarui status pesanan (Konfirmasi, Mulai Kirim, Selesaikan).
   - Publikasi perubahan harga pasar harian per varietas dan grade.
   - Ekspor seluruh laporan transaksi ke format **CSV** dalam 1-klik.

8. **Simulator Tampilan Responsif (Device Frame Switcher)**
   - Terdapat tombol toggle di bar bagian atas untuk berpindah antara tampilan **Desktop (1280px)**, **Tablet (768px)**, dan **Mobile (390px)** sesuai artboard di Figma.

---

## 🛠️ Arsitektur Teknologi & Database

- **Backend**: Python FastAPI & Uvicorn (REST API cepat, asynchronous, zero-bug).
- **Database**: SQLite3 (`tembaku.db`) dengan skema relasional tabel produk, pesanan, harga pasar, dan notifikasi.
- **Frontend**: HTML5, Tailwind CSS, Lucide Icons, Canvas Confetti.
- **Aset Visual**: Vektor SVG kustom resolusi tinggi untuk setiap daun tembakau dan QRIS standar nasional.

---

## 💻 Cara Menjalankan Website

### Langkah Cepat (Windows):
Cukup klik ganda file:
```bash
start.bat
```
Atau jalankan melalui terminal / PowerShell:
```bash
python run.py
```

Website akan otomatis terbuka di browser pada alamat:
- **Aplikasi Web**: [http://127.0.0.1:8000](http://127.0.0.1:8000)
- **Dokumentasi API Swagger**: [http://127.0.0.1:8000/docs](http://127.0.0.1:8000/docs)

---

## 🧪 Pengujian Otomatis (Automated Testing)
Seluruh 11 pengujian otomatis lulus dengan status 100% tanpa error:
```bash
python test_app.py
```
Hasil:
- ✓ Test 1: Root HTML Serving (200 OK)
- ✓ Test 2: Dashboard Stats API (200 OK)
- ✓ Test 3: Products Catalog API (200 OK)
- ✓ Test 4: Single Product Detail (200 OK)
- ✓ Test 5: Market Prices Ticker (200 OK)
- ✓ Test 6: Orders List API (200 OK)
- ✓ Test 7: Create New Order (200 OK)
- ✓ Test 8: Instant Payment Confirmation (200 OK)
- ✓ Test 9: Update Order Status & Shipment (200 OK)
- ✓ Test 10: Real-time Notifications Feed (200 OK)
- ✓ Test 11: Export Orders CSV Report (200 OK)
