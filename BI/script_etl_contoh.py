"""
Script ETL (Extract, Transform, Load) Contoh untuk Anggota BI — TEMBAKU
Menggunakan Python Standard Library (tanpa perlu install library tambahan).

Cara menjalankan:
    python BI/script_etl_contoh.py

Output:
    Folder `BI/hasil_olahan/` berisi CSV bersih & ringkasan KPI siap visualisasi
    ke Power BI, Looker Studio, Tableau, atau Microsoft Excel.
"""

import csv
import os
from collections import defaultdict

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
RAW_DIR = os.path.join(BASE_DIR, "data_mentah")
OUT_DIR = os.path.join(BASE_DIR, "hasil_olahan")

VALID_STATUS = {"dibayar", "dikirim", "selesai"}


def load_csv(path: str) -> list[dict]:
    with open(path, mode="r", encoding="utf-8-sig", newline="") as f:
        return list(csv.DictReader(f))


def write_csv(path: str, fieldnames: list[str], rows: list[dict]) -> None:
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, mode="w", encoding="utf-8", newline="") as f:
        writer = csv.DictWriter(f, fieldnames=fieldnames)
        writer.writeheader()
        writer.writerows(rows)


def main() -> None:
    raw_trx = load_csv(os.path.join(RAW_DIR, "raw_transaksi_tembakau.csv"))
    raw_sup = load_csv(os.path.join(RAW_DIR, "raw_master_pemasok.csv"))

    pemasok_map = {row["id_pemasok"].strip(): row for row in raw_sup}

    seen_codes = set()
    clean_trx = []
    valid_trx = []

    duplicates_removed = 0
    missing_fixed = 0

    for row in raw_trx:
        kode = row["kode_transaksi"].strip()

        # 1. Hapus duplikat kode transaksi
        if kode in seen_codes:
            duplicates_removed += 1
            continue
        seen_codes.add(kode)

        # 2. Bersihkan spasi & standarisasi format teks
        tanggal = row["tanggal_transaksi"].strip()
        bulan = tanggal[:7]
        id_pemasok = row["id_pemasok"].strip()
        pembeli = row["nama_pembeli"].strip()
        tipe_pembeli = row["tipe_pembeli"].strip().lower()
        varietas = row["varietas_tembakau"].strip().title()
        grade = row["grade"].strip().upper()
        berat_kg = float(row["berat_kg"].strip())
        harga_per_kg = float(row["harga_per_kg"].strip())

        # 3. Perbaiki nilai subtotal kosong (missing value) secara otomatis
        raw_sub = row["subtotal_rp"].strip()
        if raw_sub == "":
            subtotal_rp = round(berat_kg * harga_per_kg)
            missing_fixed += 1
        else:
            subtotal_rp = round(float(raw_sub))

        status = row["status_pesanan"].strip().lower()
        metode = row["metode_bayar"].strip().lower()
        tujuan = row["wilayah_tujuan"].strip()

        sup = pemasok_map.get(id_pemasok, {})
        record = {
            "kode_transaksi": kode,
            "tanggal_transaksi": tanggal,
            "bulan": bulan,
            "id_pemasok": id_pemasok,
            "nama_pemasok": sup.get("nama_pemasok", "Tidak Diketahui"),
            "kabupaten_pemasok": sup.get("kabupaten_kota", "-"),
            "klaster_madura": sup.get("klaster_madura", "Tidak"),
            "nama_pembeli": pembeli,
            "tipe_pembeli": tipe_pembeli,
            "varietas_tembakau": varietas,
            "grade": grade,
            "berat_kg": int(berat_kg),
            "harga_per_kg": int(harga_per_kg),
            "subtotal_rp": int(subtotal_rp),
            "status_pesanan": status,
            "transaksi_sah": "Ya" if status in VALID_STATUS else "Tidak",
            "metode_bayar": metode,
            "wilayah_tujuan": tujuan,
        }

        clean_trx.append(record)
        if status in VALID_STATUS:
            valid_trx.append(record)

    # Simpan tabel fakta transaksi bersih (Fact_Transaksi)
    write_csv(
        os.path.join(OUT_DIR, "clean_transaksi_tembakau.csv"),
        list(clean_trx[0].keys()),
        clean_trx,
    )

    # Agregasi 1: Ringkasan Omzet & Harga Rata-Rata per Bulan (untuk Grafik Tren BI)
    bulanan = defaultdict(lambda: {"omzet_rp": 0, "volume_kg": 0, "jumlah_pesanan": 0})
    for r in valid_trx:
        b = bulanan[r["bulan"]]
        b["omzet_rp"] += r["subtotal_rp"]
        b["volume_kg"] += r["berat_kg"]
        b["jumlah_pesanan"] += 1

    ringkasan_bulanan = []
    for bulan in sorted(bulanan.keys()):
        d = bulanan[bulan]
        avg_harga = round(d["omzet_rp"] / d["volume_kg"]) if d["volume_kg"] > 0 else 0
        ringkasan_bulanan.append(
            {
                "bulan": bulan,
                "omzet_rp": d["omzet_rp"],
                "volume_kg": d["volume_kg"],
                "jumlah_pesanan": d["jumlah_pesanan"],
                "harga_rata_rp_kg": avg_harga,
            }
        )

    write_csv(
        os.path.join(OUT_DIR, "kpi_tren_bulanan.csv"),
        ["bulan", "omzet_rp", "volume_kg", "jumlah_pesanan", "harga_rata_rp_kg"],
        ringkasan_bulanan,
    )

    # Agregasi 2: Kinerja Pemasok (untuk Ranking Pemasok BI)
    pemasok_agg = defaultdict(
        lambda: {"nama_pemasok": "", "kabupaten": "", "omzet_rp": 0, "volume_kg": 0, "pesanan": 0}
    )
    for r in valid_trx:
        p = pemasok_agg[r["id_pemasok"]]
        p["nama_pemasok"] = r["nama_pemasok"]
        p["kabupaten"] = r["kabupaten_pemasok"]
        p["omzet_rp"] += r["subtotal_rp"]
        p["volume_kg"] += r["berat_kg"]
        p["pesanan"] += 1

    ringkasan_pemasok = sorted(
        [
            {"id_pemasok": k, **v}
            for k, v in pemasok_agg.items()
        ],
        key=lambda x: x["omzet_rp"],
        reverse=True,
    )

    write_csv(
        os.path.join(OUT_DIR, "kpi_kinerja_pemasok.csv"),
        ["id_pemasok", "nama_pemasok", "kabupaten", "omzet_rp", "volume_kg", "pesanan"],
        ringkasan_pemasok,
    )

    # Cetak ringkasan hasil ETL ke terminal
    total_omzet = sum(r["subtotal_rp"] for r in valid_trx)
    total_volume = sum(r["berat_kg"] for r in valid_trx)
    avg_price = round(total_omzet / total_volume) if total_volume > 0 else 0

    print("=== RINGKASAN ETL BI TEMBAKU ===")
    print(f"Total baris mentah       : {len(raw_trx)}")
    print(f"Duplikat dihapus         : {duplicates_removed}")
    print(f"Missing value diperbaiki : {missing_fixed}")
    print(f"Transaksi bersih total   : {len(clean_trx)}")
    print(f"Transaksi sah (KPI BI)   : {len(valid_trx)}")
    print(f"Total Omzet Sah          : Rp {total_omzet:,}")
    print(f"Total Volume Sah         : {total_volume:,} kg")
    print(f"Harga Rata-Rata / kg     : Rp {avg_price:,}/kg")
    print(f"Output tersimpan di      : {OUT_DIR}")


if __name__ == "__main__":
    main()
