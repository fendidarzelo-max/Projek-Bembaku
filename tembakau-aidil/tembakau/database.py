import sqlite3
import os
import json
from datetime import datetime

DB_PATH = os.path.join(os.path.dirname(os.path.abspath(__file__)), "tembaku.db")

def get_connection():
    conn = sqlite3.connect(DB_PATH)
    conn.row_factory = sqlite3.Row
    return conn

def init_db():
    conn = get_connection()
    cursor = conn.cursor()

    # Products Table
    cursor.execute("""
    CREATE TABLE IF NOT EXISTS products (
        id TEXT PRIMARY KEY,
        name TEXT NOT NULL,
        variety TEXT NOT NULL,
        grade TEXT NOT NULL,
        origin TEXT NOT NULL,
        price_per_kg INTEGER NOT NULL,
        stock_kg INTEGER NOT NULL,
        moisture REAL NOT NULL DEFAULT 13.5,
        aroma TEXT,
        color TEXT,
        cut_type TEXT DEFAULT 'Rajangan',
        supplier_name TEXT NOT NULL,
        min_order_kg INTEGER DEFAULT 50,
        rating REAL DEFAULT 4.8,
        reviews_count INTEGER DEFAULT 24,
        description TEXT,
        image_url TEXT,
        badge TEXT,
        created_at TEXT NOT NULL
    )
    """)

    # Market Prices Table
    cursor.execute("""
    CREATE TABLE IF NOT EXISTS market_prices (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        variety TEXT NOT NULL,
        grade TEXT NOT NULL,
        current_price INTEGER NOT NULL,
        previous_price INTEGER NOT NULL,
        change_pct REAL NOT NULL,
        trend TEXT NOT NULL,
        updated_at TEXT NOT NULL
    )
    """)

    # Orders Table
    cursor.execute("""
    CREATE TABLE IF NOT EXISTS orders (
        id TEXT PRIMARY KEY,
        customer_name TEXT NOT NULL,
        customer_company TEXT NOT NULL,
        customer_phone TEXT,
        product_id TEXT NOT NULL,
        product_name TEXT NOT NULL,
        grade TEXT NOT NULL,
        supplier_name TEXT NOT NULL,
        quantity_kg INTEGER NOT NULL,
        price_per_kg INTEGER NOT NULL,
        subtotal INTEGER NOT NULL,
        shipping_cost INTEGER NOT NULL,
        insurance_cost INTEGER NOT NULL DEFAULT 0,
        total_amount INTEGER NOT NULL,
        delivery_date TEXT NOT NULL,
        delivery_address TEXT NOT NULL,
        notes TEXT,
        payment_method TEXT NOT NULL,
        payment_status TEXT NOT NULL DEFAULT 'MENUNGGU_PEMBAYARAN',
        order_status TEXT NOT NULL DEFAULT 'MENUNGGU',
        tracking_number TEXT,
        courier_name TEXT DEFAULT 'Kargo Tembakau Nusantara',
        driver_name TEXT,
        driver_phone TEXT,
        truck_plate TEXT,
        created_at TEXT NOT NULL,
        updated_at TEXT NOT NULL,
        FOREIGN KEY (product_id) REFERENCES products (id)
    )
    """)

    # Notifications Table
    cursor.execute("""
    CREATE TABLE IF NOT EXISTS notifications (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        message TEXT NOT NULL,
        type TEXT NOT NULL,
        is_read INTEGER NOT NULL DEFAULT 0,
        created_at TEXT NOT NULL
    )
    """)

    # Users Table (Pabrik Rokok / Pengepul Tembakau)
    cursor.execute("""
    CREATE TABLE IF NOT EXISTS users (
        id TEXT PRIMARY KEY,
        name TEXT NOT NULL,
        company_name TEXT NOT NULL,
        email TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        phone TEXT,
        role TEXT NOT NULL DEFAULT 'buyer',
        address TEXT,
        created_at TEXT NOT NULL
    )
    """)

    # Seed initial data if empty
    cursor.execute("SELECT COUNT(*) FROM products")
    if cursor.fetchone()[0] == 0:
        seed_data(cursor)

    cursor.execute("SELECT COUNT(*) FROM users")
    if cursor.fetchone()[0] == 0:
        seed_users(cursor)

    conn.commit()
    conn.close()

def seed_users(cursor):
    now = datetime.now().strftime("%Y-%m-%d %H:%M:%S")
    users = [
        (
            "user-001",
            "Bapak Suhartono",
            "PR Sinar Mas",
            "suhartono@sinarmas.id",
            "tembaku123",
            "081234567890",
            "buyer",
            "Jl. Industri No. 12, Surabaya, Jawa Timur",
            now
        ),
        (
            "user-002",
            "Haji Mahmud",
            "UD Tembakau Barokah Madura",
            "mahmud@barokah.id",
            "tembaku123",
            "081399887766",
            "seller",
            "Jl. Sentra Tembakau No. 8, Pamekasan, Madura",
            now
        ),
        (
            "user-003",
            "Ibu Sukarni",
            "PR Bintang Jaya Kudus",
            "sukarni@bintangjaya.id",
            "tembaku123",
            "081987654321",
            "buyer",
            "Kawasan Industri Kudus Blok D4, Jawa Tengah",
            now
        )
    ]
    cursor.executemany("""
    INSERT INTO users (id, name, company_name, email, password, phone, role, address, created_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    """, users)

def seed_data(cursor):
    now = datetime.now().strftime("%Y-%m-%d %H:%M:%S")

    # Seed Products matching Figma design & Indonesian high-grade tobacco
    products = [
        (
            "prod-001",
            "Tembakau Virginia",
            "Virginia",
            "Grade A",
            "Bojonegoro, Jawa Timur",
            85000,
            2400,
            13.5,
            "Manis alami, harum lembut khas Virginia kering matahari",
            "Kuning Keemasan (Bright Lemon)",
            "Rajangan Halus (0.7 mm)",
            "Koperasi Tani Makmur Sejahtera",
            50,
            4.9,
            142,
            "Tembakau Virginia Grade A pilihan hasil panen musim kemarau Bojonegoro. Daun tebal, warna cerah kuning lemon keemasan merata, kadar nikotin seimbang dan gula alami tinggi sangat cocok untuk bahan baku kretek & rokok putih premium.",
            "/static/img/virginia_a.svg",
            "Terlaris",
            now
        ),
        (
            "prod-002",
            "Tembakau Madura",
            "Madura",
            "Grade B",
            "Pamekasan, Madura",
            62000,
            1800,
            12.8,
            "Aroma khas tajam, gurih pekat, rasa mantap",
            "Cokelat Kemerahan (Dark Amber)",
            "Rajangan Sedang (1.0 mm)",
            "UD Tembakau Barokah Madura",
            50,
            4.8,
            96,
            "Tembakau Madura pegunungan Pamekasan. Memiliki aroma khas tembakau lokal Madura yang gurih, daya hisap halus, dan daya bakar merata. Sangat disukai pabrikan sigaret kretek tangan maupun mesin.",
            "/static/img/madura_b.svg",
            "Pilihan Pabrik",
            now
        ),
        (
            "prod-003",
            "Tembakau Jawa",
            "Jawa",
            "Grade B",
            "Temanggung, Jawa Tengah",
            54000,
            3200,
            14.0,
            "Harum pekat, sedap gurih, lembut di tenggorokan",
            "Cokelat Keemasan",
            "Rajangan Halus (0.8 mm)",
            "Kelompok Tani Sindoro Lestari",
            100,
            4.7,
            88,
            "Tembakau Jawa asli lereng Gunung Sindoro Temanggung. Dipetik saat matang pohon sempurna, menghasilkan rajangan halus dengan kadar minyak daun cukup tinggi untuk cita rasa kretek legendaris.",
            "/static/img/jawa_b.svg",
            "Ekonomis",
            now
        ),
        (
            "prod-004",
            "Tembakau Virginia",
            "Virginia",
            "Grade B",
            "Lombok Timur, NTB",
            71000,
            1500,
            13.0,
            "Harum segar, manis buah kering",
            "Kuning Oranye (Orange Gold)",
            "Rajangan Lembut (0.8 mm)",
            "PT Bumi Rinjani Tobacco",
            50,
            4.8,
            64,
            "Tembakau Virginia Flue-Cured asli Pulau Lombok dataran tinggi Sembalun. Memiliki warna oranye emas menyala, pembakaran sangat halus dan abu putih bersih.",
            "/static/img/virginia_b.svg",
            "Rekomendasi",
            now
        ),
        (
            "prod-005",
            "Tembakau Srinthil",
            "Temanggung",
            "Grade Super",
            "Lereng Gunung Sumbing, Temanggung",
            185000,
            450,
            11.5,
            "Aroma wangi fermentasi alami manis karamel luar biasa",
            "Hitam Keemasan Berminyak (Lantung)",
            "Rajangan Lembut Tradisional",
            "Padepokan Tani Sumbing Asri",
            20,
            5.0,
            39,
            "Mahakarya tembakau dunia: Srinthil Asli lereng barat Sumbing. Terjadi karena perlakuan embun upas dan fermentasi alami berbulan-bulan. Kaya resin lantung dengan keharuman tiada tanding.",
            "/static/img/srinthil_super.svg",
            "Sultan / Langka",
            now
        ),
        (
            "prod-006",
            "Tembakau Kasturi",
            "Kasturi",
            "Grade A",
            "Jember, Jawa Timur",
            68000,
            2100,
            13.2,
            "Harum gurih, enteng, pembakaran sempurna",
            "Kuning Terang Cerah",
            "Rajangan 0.9 mm",
            "CV Kasturi Mandiri Jember",
            50,
            4.8,
            75,
            "Tembakau Kasturi Na-Oogst Jember terkenal dengan elastisitas serat dan pembakaran yang seimbang, cocok untuk campuran sigaret kretek berkualitas ekspor.",
            "/static/img/kasturi_a.svg",
            "Stok Segar",
            now
        )
    ]

    cursor.executemany("""
    INSERT INTO products (
        id, name, variety, grade, origin, price_per_kg, stock_kg,
        moisture, aroma, color, cut_type, supplier_name, min_order_kg,
        rating, reviews_count, description, image_url, badge, created_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    """, products)

    # Seed Market Prices matching Figma ticker
    market_prices = [
        ("Tembakau Virginia", "Grade A", 85000, 83000, 2.41, "up", now),
        ("Tembakau Madura", "Grade B", 62000, 60000, 3.33, "up", now),
        ("Tembakau Jawa", "Grade B", 54000, 55000, -1.82, "down", now),
        ("Tembakau Virginia", "Grade B", 71000, 71000, 0.0, "stable", now),
        ("Tembakau Srinthil", "Grade Super", 185000, 180000, 2.78, "up", now)
    ]

    cursor.executemany("""
    INSERT INTO market_prices (
        variety, grade, current_price, previous_price, change_pct, trend, updated_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?)
    """, market_prices)

    # Seed Orders matching the Figma Dashboard table
    orders = [
        (
            "TBK-202410-001",
            "Bapak Suhartono",
            "PR Sinar Mas",
            "081234567890",
            "prod-001",
            "Tembakau Virginia",
            "Grade A",
            "Koperasi Tani Makmur Sejahtera",
            500,
            85000,
            42500000,
            500000,
            0,
            43000000,
            "2024-10-28",
            "Jl. Industri No. 12, Surabaya, Jawa Timur",
            "Kemasan karung goni berlapis plastik kedap udara",
            "QRIS",
            "LUNAS",
            "DIPROSES",
            "TRK-TMB-98210",
            "Kargo Tembakau Nusantara",
            "Pak Joko Widodo",
            "081399887766",
            "L 9283 UX",
            "2024-10-15 09:30:00",
            now
        ),
        (
            "TBK-202410-002",
            "Ibu Sukarni",
            "PR Bintang Jaya Kudus",
            "081987654321",
            "prod-002",
            "Tembakau Madura",
            "Grade B",
            "UD Tembakau Barokah Madura",
            300,
            62000,
            18600000,
            400000,
            0,
            19000000,
            "2024-10-25",
            "Kawasan Industri Kudus Blok D4, Jawa Tengah",
            "Pengiriman pagi hari sebelum jam 11 siang",
            "BCA_VA",
            "LUNAS",
            "DIKONFIRMASI",
            "TRK-TMB-98211",
            "Kargo Tembakau Nusantara",
            "Bambang Susilo",
            "081255443322",
            "K 8721 NB",
            "2024-10-14 14:15:00",
            now
        ),
        (
            "TBK-202410-003",
            "Pak Warjo",
            "PR Subur Makmur Temanggung",
            "085611223344",
            "prod-003",
            "Tembakau Jawa",
            "Grade B",
            "Kelompok Tani Sindoro Lestari",
            200,
            54000,
            10800000,
            300000,
            0,
            11100000,
            "2024-10-20",
            "Jl. Raya Parakan No. 45, Temanggung",
            "Harap sertakan surat jalan dan sertifikat uji kadar air",
            "MANDIRI_VA",
            "LUNAS",
            "SELESAI",
            "TRK-TMB-98199",
            "Ekspedisi Sindoro Express",
            "Agus Santoso",
            "082133445566",
            "AA 1492 BE",
            "2024-10-10 11:00:00",
            now
        ),
        (
            "TBK-202410-004",
            "Haji Munawir",
            "PT Djarum Gemilang Mitra",
            "087812345678",
            "prod-004",
            "Tembakau Virginia",
            "Grade B",
            "PT Bumi Rinjani Tobacco",
            1000,
            71000,
            71000000,
            1200000,
            0,
            72200000,
            "2024-10-30",
            "Kawasan Industri Candi, Semarang, Jawa Tengah",
            "Sampel telah disetujui lab mutu batch 4",
            "BRI_VA",
            "LUNAS",
            "DALAM_PENGIRIMAN",
            "TRK-TMB-98240",
            "Kargo Lintas Nusa",
            "Eko Prasetyo",
            "085277889900",
            "H 8832 FA",
            "2024-10-15 16:40:00",
            now
        )
    ]

    cursor.executemany("""
    INSERT INTO orders (
        id, customer_name, customer_company, customer_phone,
        product_id, product_name, grade, supplier_name,
        quantity_kg, price_per_kg, subtotal, shipping_cost, insurance_cost,
        total_amount, delivery_date, delivery_address, notes,
        payment_method, payment_status, order_status, tracking_number,
        courier_name, driver_name, driver_phone, truck_plate,
        created_at, updated_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    """, orders)

    # Seed Notifications
    notifications = [
        ("Pesanan Baru Diterima", "Pesanan TBK-202410-001 dari Bapak Suhartono senilai Rp 43.000.000 sedang menunggu konfirmasi pengepul.", "order", 0, now),
        ("Update Harga Resmi", "Harga Tembakau Madura Grade B naik Rp 2.000/kg menjadi Rp 62.000/kg hari ini.", "price", 0, now),
        ("Pengiriman Sedang Berjalan", "Truk muatan Tembakau Virginia TBK-202410-004 sedang melintasi jalur Pantura menuju Semarang.", "order", 0, now),
        ("Stok Baru Tembakau Srinthil", "Kelompok Tani Sindoro merilis 450 kg Tembakau Srinthil Grade Super panen kemarau 2024.", "system", 1, now)
    ]

    cursor.executemany("""
    INSERT INTO notifications (title, message, type, is_read, created_at)
    VALUES (?, ?, ?, ?, ?)
    """, notifications)
