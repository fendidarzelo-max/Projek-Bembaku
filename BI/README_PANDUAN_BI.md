# Panduan Kerja Anggota BI (Business Intelligence) — Proyek TEMBAKU

Folder `BI/` ini berisi **dataset mentah (raw data)**, **daftar tools yang dipakai**, **script ETL contoh**, **query SQL**, serta **panduan langkah demi langkah cara mengolah data** hingga menjadi Dashboard Business Intelligence (BI) yang siap dipresentasikan maupun diintegrasikan ke aplikasi web TEMBAKU.

---

## 1. Struktur Isi Folder `BI/`

```text
BI/
├── Data_Mentah_BI_TEMBAKU.xlsx       # 1 file Excel gabungan berisi seluruh 4 sheet data mentah
├── README_PANDUAN_BI.md              # Panduan lengkap tools & cara pengolahan data BI
├── script_etl_contoh.py              # Script Python untuk membersihkan & meringkas data mentah
├── query_bi_mysql.sql                # Kumpulan query SQL KPI BI untuk database MySQL `tembaku`
└── data_mentah/                      # Folder versi CSV terpisah per tabel
    ├── raw_transaksi_tembakau.csv    # 49 baris transaksi mentah (Jan–Jun 2026, ada noise untuk latihan ETL)
    ├── raw_master_pemasok.csv        # 10 master data pemasok (petani & pengepul, Madura & Jatim)
    ├── raw_stok_gudang.csv           # 11 batch stok gudang (stok awal, terjual, sisa, kadar air)
    └── raw_harga_pasar_jatim.csv     # 45 baris referensi harga resmi Open Data Provinsi Jawa Timur
```

> **Catatan Data Mentah:** File `raw_transaksi_tembakau.csv` sengaja memuat kondisi realistis data lapangan agar anggota BI bisa mempraktikkan proses **Data Cleaning / ETL**:
> - Ada **1 baris duplikat** (`TRX-202603-008`).
> - Ada **inkonsistensi huruf & spasi berlebih** (`" PT Gudang Nusantara "`, `"tembakau madura"`, grade `"a"`, status `"Selesai"`).
> - Ada **1 nilai kosong (missing value)** pada kolom `subtotal_rp` di baris `TRX-202605-008`.
> - Ada transaksi berstatus **`dibatalkan`** dan **`menunggu_bayar`** yang harus dipisahkan dari perhitungan omzet sah.

---

## 2. Daftar Tools yang Dipakai Anggota BI

Anggota BI tidak harus memakai semua tools sekaligus; pilih kombinasi yang paling sesuai dengan kebutuhan presentasi atau integrasi:

| Kategori | Tools | Kegunaan Utama di Proyek TEMBAKU |
| :--- | :--- | :--- |
| **1. Data Cleaning & ETL** | **Microsoft Excel (Power Query)** / **Google Sheets** | Pembersihan data cepat (hapus duplikat, trim spasi, ubah format tanggal/angka, buat PivotTable). |
| **2. Otomasi ETL (Opsional)** | **Python 3** (bawaan / `pandas`) | Menjalankan `script_etl_contoh.py` untuk cleaning otomatis dan menghasilkan tabel siap visualisasi. |
| **3. Database & Query** | **MySQL (XAMPP / Laragon)** + **phpMyAdmin** / **DBeaver** | Menyimpan data terstruktur dan menjalankan agregasi KPI menggunakan `query_bi_mysql.sql`. |
| **4. Visualisasi Dashboard BI** | **Microsoft Power BI Desktop** *(Direkomendasikan)* | Membuat Star Schema, measure DAX, slicer interaktif, dan laporan eksekutif BI. |
| **5. Alternatif Visualisasi Web** | **Google Looker Studio** / **Tableau Public** | Alternatif gratis berbasis browser (cukup upload CSV hasil olahan atau hubungkan ke Google Sheets). |
| **6. Integrasi Aplikasi Web** | **Laravel + Chart.js** (`DashboardController.php`) | Menampilkan grafik BI langsung di menu **Dashboard BI** pada aplikasi web TEMBAKU. |

---

## 3. Kamus Data (Data Dictionary)

### A. `raw_transaksi_tembakau.csv` (Tabel Fakta / Fact Transaksi)
- `kode_transaksi`: ID unik transaksi (contoh: `TRX-202601-001`).
- `tanggal_transaksi`: Tanggal transaksi (`YYYY-MM-DD`).
- `id_pemasok`: Foreign key menuju `raw_master_pemasok.csv`.
- `nama_pembeli` & `tipe_pembeli`: Nama dan kategori pembeli (`pabrik` / `pengepul`).
- `varietas_tembakau` & `grade`: Jenis tembakau dan mutu (`A`, `B`, `C`).
- `berat_kg`, `harga_per_kg`, `subtotal_rp`: Kuantitas, harga satuan, dan nilai transaksi.
- `status_pesanan`: `selesai`, `dikirim`, `dibayar` *(sah dihitung omzet)*, serta `menunggu_bayar` & `dibatalkan` *(tidak dihitung omzet)*.

### B. `raw_master_pemasok.csv` (Tabel Dimensi Pemasok)
- `id_pemasok`, `nama_pemasok`, `peran` (`petani` / `pengepul`), `kabupaten_kota`, `klaster_madura` (`Ya`/`Tidak`), `kapasitas_panen_kg`, `rating_kualitas`.

### C. `raw_stok_gudang.csv` (Tabel Stok & Batch)
- `kode_batch`, `id_pemasok`, `varietas_tembakau`, `grade`, `tanggal_panen`, `stok_awal_kg`, `stok_terjual_kg`, `stok_sisa_kg`, `kadar_air_persen`, `lokasi_gudang`.

### D. `raw_harga_pasar_jatim.csv` (Tabel Benchmark Harga Resmi)
- `periode`, `kode_kab_kota`, `kabupaten_kota`, `varietas_tembakau`, `harga_rp_kg`, `sumber_data`.

---

## 4. Cara Mengolah Data Mentah (Step-by-Step)

### Tahap 1 — Inspeksi & Data Cleaning (ETL)
Anda bisa memilih **salah satu** dari 3 cara berikut:

#### Cara A: Menggunakan Microsoft Power BI Desktop / Excel Power Query *(Paling Direkomendasikan)*
1. Buka **Power BI Desktop** → klik **Get Data** → **Text/CSV** → masukkan ke-4 file di folder `BI/data_mentah/`.
2. Klik **Transform Data** (membuka Power Query Editor).
3. Pada tabel `raw_transaksi_tembakau`:
   - **Hapus Duplikat:** Pilih kolom `kode_transaksi` → klik kanan → **Remove Duplicates**.
   - **Rapikan Teks (Trim & Case):**
     - Pilih `nama_pembeli` dan `varietas_tembakau` → tab **Transform** → **Format** → **Trim**, lalu **Capitalize Each Word**.
     - Pilih `grade` → **Format** → **UPPERCASE**.
     - Pilih `status_pesanan` → **Format** → **lowercase**.
   - **Isi Nilai Kosong (`subtotal_rp`):** Buat kolom baru (*Add Column → Custom Column*) dengan rumus:
     ```powerquery
     if [subtotal_rp] = null then [berat_kg] * [harga_per_kg] else [subtotal_rp]
     ```
   - **Buat Kolom Penanda Transaksi Sah:** Tambah *Conditional Column* bernama `transaksi_sah`: jika `status_pesanan` adalah `selesai`, `dikirim`, atau `dibayar` → `"Ya"`, selain itu → `"Tidak"`.
   - **Buat Kolom Bulan:** Pilih `tanggal_transaksi` (pastikan bertipe *Date*) → *Add Column → Date → Month / Year* atau format `YYYY-MM`.
4. Klik **Close & Apply**.

#### Cara B: Menggunakan Script Python Otomatis (1 Klik)
1. Buka terminal di folder proyek `E:\Tembaku`.
2. Jalankan perintah:
   ```powershell
   python BI/script_etl_contoh.py
   ```
3. Script akan otomatis membersihkan duplikat, spasi, kapitalisasi, memperbaiki nilai kosong, dan membuat folder `BI/hasil_olahan/` berisi:
   - `clean_transaksi_tembakau.csv`
   - `kpi_tren_bulanan.csv`
   - `kpi_kinerja_pemasok.csv`
4. File di `BI/hasil_olahan/` bisa langsung di-upload ke **Google Looker Studio**, **Excel**, atau **Power BI**.

#### Cara C: Langsung dari Database MySQL (`tembaku`)
1. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`) → pilih database `tembaku`.
2. Buka tab **SQL**, lalu jalankan query dari file `BI/query_bi_mysql.sql`.
3. Ekspor hasil query ke CSV/Excel jika ingin divisualisasikan di tools BI eksternal.

---

### Tahap 2 — Pemodelan Data (Star Schema di Power BI)
Hubungkan relasi antar tabel pada menu **Model View** di Power BI:
- `raw_master_pemasok[id_pemasok]` **(1)** ──► **(\*)** `raw_transaksi_tembakau[id_pemasok]`
- `raw_master_pemasok[id_pemasok]` **(1)** ──► **(\*)** `raw_stok_gudang[id_pemasok]`

---

### Tahap 3 — Membuat Rumus Metrik / KPI BI (DAX Power BI)
Buat **New Measure** untuk KPI utama Dashboard BI TEMBAKU:

```dax
Total Omzet Sah =
CALCULATE(
    SUM(raw_transaksi_tembakau[subtotal_rp]),
    raw_transaksi_tembakau[transaksi_sah] = "Ya"
)

Total Volume Terjual (Kg) =
CALCULATE(
    SUM(raw_transaksi_tembakau[berat_kg]),
    raw_transaksi_tembakau[transaksi_sah] = "Ya"
)

Jumlah Pesanan Sah =
CALCULATE(
    COUNTROWS(raw_transaksi_tembakau),
    raw_transaksi_tembakau[transaksi_sah] = "Ya"
)

Harga Rata-Rata per Kg =
DIVIDE([Total Omzet Sah], [Total Volume Terjual (Kg)], 0)

Persentase Pesanan Selesai =
DIVIDE(
    CALCULATE(COUNTROWS(raw_transaksi_tembakau), raw_transaksi_tembakau[status_pesanan] = "selesai"),
    COUNTROWS(raw_transaksi_tembakau),
    0
)
```

---

### Tahap 4 — Menyusun Visualisasi Dashboard BI
Susun minimal **6 komponen visual** agar selaras dengan modul **Dashboard BI** di aplikasi TEMBAKU:
1. **4 Kartu KPI (Card Visual):** Total Omzet Sah (Rp), Jumlah Pesanan Sah, Total Volume Terjual (kg), Harga Rata-Rata/kg (Rp).
2. **Line / Area Chart:** Tren Omzet & Harga Rata-Rata per Bulan (`2026-01` s.d. `2026-06`).
3. **Horizontal Bar Chart:** Top Varietas & Grade Terlaris berdasarkan Volume (kg).
4. **Donut / Pie Chart:** Komposisi Status Pesanan (`selesai`, `dikirim`, `dibayar`, `menunggu_bayar`, `dibatalkan`).
5. **Clustered Bar Chart:** Peringkat Kinerja Pemasok Terbaik (berdasarkan Omzet & Volume) dengan pembeda warna Klaster Madura vs Non-Madura.
6. **Table / Matrix Visual:** Monitoring Stok Gudang (Stok Awal, Terjual, Sisa Kg, dan Kadar Air %) + Slicer filter **Bulan**, **Varietas**, **Grade**, dan **Klaster Madura**.

---

## 5. Checklist Tugas Anggota BI
- [ ] Seluruh 4 file di `BI/data_mentah/` berhasil dibersihkan (0 duplikat, 0 nilai kosong, format teks seragam).
- [ ] Relasi tabel (Star Schema) sudah terhubung dengan benar.
- [ ] 4 KPI utama & 6 grafik Dashboard BI tampil interaktif dengan slicer filter.
- [ ] Insight bisnis singkat (1 halaman / ringkasan eksekutif) siap dipresentasikan ke tim & dosen.
