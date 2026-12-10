-- =====================================================================
-- KUMPULAN QUERY SQL BUSINESS INTELLIGENCE (BI) - PROYEK TEMBAKU
-- Database: MySQL (`tembaku`)
-- Dapat dijalankan di phpMyAdmin, DBeaver, atau MySQL Workbench
-- =====================================================================

-- 1. KPI UTAMA TRANSAKSI SAH (Omzet, Pesanan, Volume Kg, Harga Rata-Rata)
SELECT
    COUNT(DISTINCT o.id) AS total_pesanan_sah,
    COALESCE(SUM(oi.subtotal), 0) AS total_omzet_rp,
    COALESCE(SUM(oi.quantity_kg), 0) AS total_volume_kg,
    ROUND(COALESCE(SUM(oi.subtotal) / NULLIF(SUM(oi.quantity_kg), 0), 0), 0) AS harga_rata_rp_kg
FROM orders o
JOIN order_items oi ON oi.order_id = o.id
WHERE o.status IN ('dibayar', 'dikirim', 'selesai');

-- 2. TREN OMZET & HARGA RATA-RATA PER BULAN
SELECT
    DATE_FORMAT(o.ordered_at, '%Y-%m') AS bulan,
    COUNT(DISTINCT o.id) AS jumlah_pesanan,
    SUM(oi.quantity_kg) AS total_volume_kg,
    SUM(oi.subtotal) AS total_omzet_rp,
    ROUND(SUM(oi.subtotal) / NULLIF(SUM(oi.quantity_kg), 0), 0) AS harga_rata_rp_kg
FROM orders o
JOIN order_items oi ON oi.order_id = o.id
WHERE o.status IN ('dibayar', 'dikirim', 'selesai')
GROUP BY DATE_FORMAT(o.ordered_at, '%Y-%m')
ORDER BY bulan ASC;

-- 3. TOP 5 PRODUK & GRADE TERLARIS (BERDASARKAN VOLUME KG)
SELECT
    CONCAT(p.name, ' (Grade ', p.grade, ')') AS produk_grade,
    SUM(oi.quantity_kg) AS total_volume_kg,
    SUM(oi.subtotal) AS total_omzet_rp
FROM order_items oi
JOIN orders o ON o.id = oi.order_id
JOIN products p ON p.id = oi.product_id
WHERE o.status IN ('dibayar', 'dikirim', 'selesai')
GROUP BY p.id, p.name, p.grade
ORDER BY total_volume_kg DESC
LIMIT 5;

-- 4. KOMPOSISI STATUS PESANAN (MONITORING OPERASIONAL)
SELECT
    status,
    COUNT(*) AS jumlah_pesanan,
    COALESCE(SUM(total_price), 0) AS total_nilai_rp
FROM orders
GROUP BY status
ORDER BY jumlah_pesanan DESC;

-- 5. KINERJA PEMASOK TERBAIK (PETANI & PENGEPUL)
SELECT
    u.name AS nama_pemasok,
    u.role AS peran,
    COUNT(DISTINCT o.id) AS total_pesanan,
    SUM(oi.quantity_kg) AS total_volume_kg,
    SUM(oi.subtotal) AS total_omzet_rp
FROM order_items oi
JOIN orders o ON o.id = oi.order_id
JOIN products p ON p.id = oi.product_id
JOIN users u ON u.id = p.seller_id
WHERE o.status IN ('dibayar', 'dikirim', 'selesai')
GROUP BY u.id, u.name, u.role
ORDER BY total_omzet_rp DESC
LIMIT 5;

-- 6. RINGKASAN HARGA RESMI OPEN DATA JAWA TIMUR PER VARIETAS (BENCHMARK BI)
SELECT
    varietas_tembakau,
    COUNT(DISTINCT kabupaten_kota) AS jumlah_kab_kota,
    ROUND(AVG(harga_rp_kg), 0) AS rata_rata_rp_kg,
    MIN(harga_rp_kg) AS harga_terendah_rp_kg,
    MAX(harga_rp_kg) AS harga_tertinggi_rp_kg,
    (MAX(harga_rp_kg) - MIN(harga_rp_kg)) AS disparitas_rp_kg
FROM harga_tembakau_jatim
GROUP BY varietas_tembakau
ORDER BY rata_rata_rp_kg DESC;
