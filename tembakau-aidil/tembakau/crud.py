from datetime import datetime
import uuid
from database import get_connection

def calculate_shipping(quantity_kg: int, destination_address: str = "") -> int:
    """Industrial freight calculation for bulk tobacco shipments"""
    base_rate_per_kg = 1000
    base_cost = quantity_kg * base_rate_per_kg
    # Minimum industrial freight cost Rp 300.000 (Truk Engkel / Box)
    return max(300000, base_cost)

def get_dashboard_stats():
    conn = get_connection()
    c = conn.cursor()

    c.execute("SELECT COUNT(*) FROM orders WHERE order_status != 'DIBATALKAN'")
    total_active_orders = c.fetchone()[0]

    c.execute("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE payment_status = 'LUNAS'")
    total_transactions_val = c.fetchone()[0]

    c.execute("SELECT COUNT(*) FROM orders WHERE order_status = 'DALAM_PENGIRIMAN'")
    shipping_count = c.fetchone()[0]

    c.execute("SELECT COUNT(*) FROM products")
    total_products = c.fetchone()[0]

    c.execute("SELECT SUM(stock_kg) FROM products")
    total_stock_kg = c.fetchone()[0] or 0

    conn.close()
    return {
        "active_orders": total_active_orders,
        "total_revenue": total_transactions_val,
        "total_revenue_display": f"Rp {total_transactions_val // 1_000_000} Jt" if total_transactions_val >= 1_000_000 else f"Rp {total_transactions_val:,}",
        "shipping_count": shipping_count,
        "total_products": total_products,
        "total_stock_kg": total_stock_kg
    }

def get_products(variety: str = None, grade: str = None, search: str = None, sort_by: str = "popular"):
    conn = get_connection()
    c = conn.cursor()

    query = "SELECT * FROM products WHERE 1=1"
    params = []

    if variety and variety.lower() != "semua":
        query += " AND variety LIKE ?"
        params.append(f"%{variety}%")

    if grade and grade.lower() != "semua":
        query += " AND grade = ?"
        params.append(grade)

    if search:
        query += " AND (name LIKE ? OR variety LIKE ? OR origin LIKE ? OR description LIKE ?)"
        term = f"%{search}%"
        params.extend([term, term, term, term])

    if sort_by == "price_asc":
        query += " ORDER BY price_per_kg ASC"
    elif sort_by == "price_desc":
        query += " ORDER BY price_per_kg DESC"
    elif sort_by == "stock":
        query += " ORDER BY stock_kg DESC"
    else:
        query += " ORDER BY rating DESC, reviews_count DESC"

    c.execute(query, params)
    rows = [dict(row) for row in c.fetchall()]
    conn.close()
    return rows

def get_product_by_id(product_id: str):
    conn = get_connection()
    c = conn.cursor()
    c.execute("SELECT * FROM products WHERE id = ?", (product_id,))
    row = c.fetchone()
    conn.close()
    return dict(row) if row else None

def get_market_prices():
    conn = get_connection()
    c = conn.cursor()
    c.execute("SELECT * FROM market_prices ORDER BY id ASC")
    rows = [dict(row) for row in c.fetchall()]
    conn.close()
    return rows

def update_market_price(variety: str, grade: str, new_price: int):
    conn = get_connection()
    c = conn.cursor()
    c.execute("SELECT current_price FROM market_prices WHERE variety = ? AND grade = ?", (variety, grade))
    row = c.fetchone()
    now = datetime.now().strftime("%Y-%m-%d %H:%M:%S")

    if row:
        old_price = row["current_price"]
        change = ((new_price - old_price) / old_price) * 100 if old_price > 0 else 0
        trend = "up" if change > 0 else ("down" if change < 0 else "stable")
        c.execute("""
        UPDATE market_prices 
        SET current_price = ?, previous_price = ?, change_pct = ?, trend = ?, updated_at = ?
        WHERE variety = ? AND grade = ?
        """, (new_price, old_price, round(change, 2), trend, now, variety, grade))
    else:
        c.execute("""
        INSERT INTO market_prices (variety, grade, current_price, previous_price, change_pct, trend, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?)
        """, (variety, grade, new_price, new_price, 0.0, "stable", now))

    # Add notification
    c.execute("""
    INSERT INTO notifications (title, message, type, is_read, created_at)
    VALUES (?, ?, ?, 0, ?)
    """, (
        f"Update Harga {variety} {grade}",
        f"Harga pasar resmi {variety} {grade} diperbarui menjadi Rp {new_price:,}/kg.",
        "price",
        now
    ))

    conn.commit()
    conn.close()
    return True

def create_order(order_data):
    conn = get_connection()
    c = conn.cursor()

    product = get_product_by_id(order_data.product_id)
    if not product:
        conn.close()
        raise ValueError("Produk tidak ditemukan")

    if order_data.quantity_kg > product["stock_kg"]:
        conn.close()
        raise ValueError(f"Stok tidak mencukupi. Tersedia: {product['stock_kg']} kg")

    now = datetime.now()
    order_id = f"TBK-{now.strftime('%Y%m')}-{uuid.uuid4().hex[:6].upper()}"
    tracking_number = f"TRK-TMB-{uuid.uuid4().hex[:5].upper()}"

    price_per_kg = product["price_per_kg"]
    subtotal = price_per_kg * order_data.quantity_kg
    shipping_cost = calculate_shipping(order_data.quantity_kg, order_data.delivery_address)
    total_amount = subtotal + shipping_cost

    now_str = now.strftime("%Y-%m-%d %H:%M:%S")

    # Order is officially created and recorded ONLY AFTER payment is confirmed:
    # payment_status = 'LUNAS', order_status = 'DIPROSES' (Produk Segera Diproses)
    c.execute("""
    INSERT INTO orders (
        id, customer_name, customer_company, customer_phone,
        product_id, product_name, grade, supplier_name,
        quantity_kg, price_per_kg, subtotal, shipping_cost, insurance_cost,
        total_amount, delivery_date, delivery_address, notes,
        payment_method, payment_status, order_status, tracking_number,
        courier_name, driver_name, driver_phone, truck_plate,
        created_at, updated_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    """, (
        order_id,
        order_data.customer_name,
        order_data.customer_company,
        order_data.customer_phone,
        product["id"],
        product["name"],
        product["grade"],
        product["supplier_name"],
        order_data.quantity_kg,
        price_per_kg,
        subtotal,
        shipping_cost,
        0,
        total_amount,
        order_data.delivery_date,
        order_data.delivery_address,
        order_data.notes or "",
        order_data.payment_method,
        "LUNAS",
        "DIPROSES",
        tracking_number,
        "Kargo Tembakau Nusantara",
        "Pak Joko Widodo",
        "081399887766",
        "L 9283 UX",
        now_str,
        now_str
    ))

    # Reduce product stock
    new_stock = product["stock_kg"] - order_data.quantity_kg
    c.execute("UPDATE products SET stock_kg = ? WHERE id = ?", (new_stock, product["id"]))

    # Add notification
    c.execute("""
    INSERT INTO notifications (title, message, type, is_read, created_at)
    VALUES (?, ?, ?, 0, ?)
    """, (
        "Pembayaran Diterima - Pesanan Segera Diproses",
        f"Pembayaran senilai Rp {total_amount:,} telah lunas melalui {order_data.payment_method}. Pesanan {order_id} ({product['name']} - {order_data.quantity_kg} kg) telah dicatat ke database dan segera diproses gudang.",
        "order",
        now_str
    ))

    conn.commit()
    conn.close()

    return get_order_by_id(order_id)

def get_orders(status: str = None, search: str = None):
    conn = get_connection()
    c = conn.cursor()

    query = "SELECT * FROM orders WHERE 1=1"
    params = []

    if status and status.upper() != "SEMUA":
        query += " AND order_status = ?"
        params.append(status.upper())

    if search:
        query += " AND (id LIKE ? OR customer_name LIKE ? OR product_name LIKE ? OR delivery_address LIKE ?)"
        term = f"%{search}%"
        params.extend([term, term, term, term])

    query += " ORDER BY created_at DESC"

    c.execute(query, params)
    rows = [dict(row) for row in c.fetchall()]
    conn.close()
    return rows

def get_order_by_id(order_id: str):
    conn = get_connection()
    c = conn.cursor()
    c.execute("SELECT * FROM orders WHERE id = ?", (order_id,))
    row = c.fetchone()
    conn.close()
    return dict(row) if row else None

def update_order_status(order_id: str, new_status: str, driver_name: str = None, truck_plate: str = None):
    conn = get_connection()
    c = conn.cursor()
    now_str = datetime.now().strftime("%Y-%m-%d %H:%M:%S")

    query = "UPDATE orders SET order_status = ?, updated_at = ?"
    params = [new_status.upper(), now_str]

    if driver_name:
        query += ", driver_name = ?"
        params.append(driver_name)
    if truck_plate:
        query += ", truck_plate = ?"
        params.append(truck_plate)

    query += " WHERE id = ?"
    params.append(order_id)

    c.execute(query, params)

    # Add notification
    c.execute("""
    INSERT INTO notifications (title, message, type, is_read, created_at)
    VALUES (?, ?, ?, 0, ?)
    """, (
        f"Status Pesanan {order_id} Diperbarui",
        f"Pesanan {order_id} kini berstatus: {new_status.upper()}.",
        "order",
        now_str
    ))

    conn.commit()
    conn.close()
    return get_order_by_id(order_id)

def confirm_payment(order_id: str, payment_method: str = "QRIS"):
    conn = get_connection()
    c = conn.cursor()
    now_str = datetime.now().strftime("%Y-%m-%d %H:%M:%S")

    c.execute("""
    UPDATE orders 
    SET payment_status = 'LUNAS', payment_method = ?, order_status = 'DIKONFIRMASI', updated_at = ?
    WHERE id = ?
    """, (payment_method, now_str, order_id))

    c.execute("""
    INSERT INTO notifications (title, message, type, is_read, created_at)
    VALUES (?, ?, ?, 0, ?)
    """, (
        "Pembayaran Diterima!",
        f"Pembayaran untuk {order_id} telah lunas melalui {payment_method}. Pengepul segera menyiapkan barang.",
        "order",
        now_str
    ))

    conn.commit()
    conn.close()
    return get_order_by_id(order_id)

def get_notifications(unread_only: bool = False):
    conn = get_connection()
    c = conn.cursor()
    query = "SELECT * FROM notifications"
    if unread_only:
        query += " WHERE is_read = 0"
    query += " ORDER BY created_at DESC LIMIT 20"
    c.execute(query)
    rows = [dict(row) for row in c.fetchall()]
    conn.close()
    return rows

def mark_notifications_read():
    conn = get_connection()
    c = conn.cursor()
    c.execute("UPDATE notifications SET is_read = 1")
    conn.commit()
    conn.close()
    return True

def restock_product(product_id: str, additional_stock: int):
    conn = get_connection()
    c = conn.cursor()
    c.execute("SELECT name, stock_kg FROM products WHERE id = ?", (product_id,))
    prod = c.fetchone()
    if not prod:
        conn.close()
        raise ValueError("Produk tidak ditemukan")
    
    new_stock = prod["stock_kg"] + additional_stock
    now_str = datetime.now().strftime("%Y-%m-%d %H:%M:%S")
    c.execute("UPDATE products SET stock_kg = ? WHERE id = ?", (new_stock, product_id))
    
    # Add notification
    c.execute("""
    INSERT INTO notifications (title, message, type, is_read, created_at)
    VALUES (?, ?, ?, 0, ?)
    """, (
        f"Restock Stok {prod['name']}",
        f"Stok {prod['name']} berhasil ditambah sebanyak {additional_stock:,} kg (Total sekarang: {new_stock:,} kg).",
        "stock",
        now_str
    ))
    
    conn.commit()
    conn.close()
    return {"id": product_id, "name": prod["name"], "new_stock_kg": new_stock}
