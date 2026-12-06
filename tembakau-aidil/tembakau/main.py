from fastapi import FastAPI, HTTPException, Query
from fastapi.staticfiles import StaticFiles
from fastapi.responses import FileResponse, Response
from fastapi.middleware.cors import CORSMiddleware
import os
import io
import csv

from database import init_db
import crud
from models import OrderCreate, OrderStatusUpdate, PaymentConfirm, ProductCreate, PriceUpdate, ProductRestock

app = FastAPI(
    title="TEMBAKU - Platform Perdagangan & Rantai Pasok Tembakau Indonesia",
    description="Sistem Terintegrasi Marketplace & Pengadaan Bahan Baku Tembakau untuk Pabrik Rokok & Pengepul",
    version="1.0.0"
)

# Enable CORS
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Ensure database is initialized on startup
@app.on_event("startup")
def startup_event():
    init_db()

# Mount static folder
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
STATIC_DIR = os.path.join(BASE_DIR, "static")
app.mount("/static", StaticFiles(directory=STATIC_DIR), name="static")

@app.get("/")
def read_root():
    return FileResponse(os.path.join(STATIC_DIR, "index.html"))

# ==================== DASHBOARD & STATS ====================
@app.get("/api/dashboard/stats")
def get_stats():
    return crud.get_dashboard_stats()

# ==================== MARKET PRICES ====================
@app.get("/api/market-prices")
def get_market_prices():
    return crud.get_market_prices()

@app.post("/api/market-prices/update")
def update_price(data: PriceUpdate):
    success = crud.update_market_price(data.variety, data.grade, data.new_price)
    return {"success": success, "message": f"Harga {data.variety} {data.grade} berhasil diperbarui"}

# ==================== PRODUCTS ====================
@app.get("/api/products")
def get_products(
    variety: str = Query(None),
    grade: str = Query(None),
    search: str = Query(None),
    sort_by: str = Query("popular")
):
    return crud.get_products(variety, grade, search, sort_by)

@app.get("/api/products/{product_id}")
def get_product(product_id: str):
    product = crud.get_product_by_id(product_id)
    if not product:
        raise HTTPException(status_code=404, detail="Produk tembakau tidak ditemukan")
    return product

@app.post("/api/products/{product_id}/restock")
def restock_product(product_id: str, data: ProductRestock):
    try:
        res = crud.restock_product(product_id, data.additional_stock)
        return res
    except ValueError as e:
        raise HTTPException(status_code=404, detail=str(e))
    except Exception as e:
        raise HTTPException(status_code=500, detail=f"Gagal restock: {str(e)}")

# ==================== ORDERS ====================
@app.get("/api/orders")
def get_orders(status: str = Query(None), search: str = Query(None)):
    return crud.get_orders(status, search)

@app.get("/api/orders/{order_id}")
def get_order(order_id: str):
    order = crud.get_order_by_id(order_id)
    if not order:
        raise HTTPException(status_code=404, detail="Pesanan tidak ditemukan")
    return order

@app.post("/api/orders")
def create_order(order_data: OrderCreate):
    try:
        new_order = crud.create_order(order_data)
        return new_order
    except ValueError as e:
        raise HTTPException(status_code=400, detail=str(e))
    except Exception as e:
        raise HTTPException(status_code=500, detail=f"Gagal memproses pesanan: {str(e)}")

@app.patch("/api/orders/{order_id}/status")
def update_order_status(order_id: str, data: OrderStatusUpdate):
    order = crud.get_order_by_id(order_id)
    if not order:
        raise HTTPException(status_code=404, detail="Pesanan tidak ditemukan")
    updated = crud.update_order_status(order_id, data.order_status, data.driver_name, data.truck_plate)
    return updated

@app.post("/api/orders/{order_id}/pay")
def pay_order(order_id: str, data: PaymentConfirm):
    order = crud.get_order_by_id(order_id)
    if not order:
        raise HTTPException(status_code=404, detail="Pesanan tidak ditemukan")
    updated = crud.confirm_payment(order_id, data.payment_method)
    return updated

# ==================== NOTIFICATIONS ====================
@app.get("/api/notifications")
def get_notifications(unread_only: bool = Query(False)):
    return crud.get_notifications(unread_only)

@app.post("/api/notifications/read-all")
def mark_notifications_read():
    crud.mark_notifications_read()
    return {"success": True}

# ==================== EXPORT CSV ====================
@app.get("/api/export/orders/csv")
def export_orders_csv():
    orders = crud.get_orders()
    output = io.StringIO()
    writer = csv.writer(output)
    
    # Header
    writer.writerow([
        "ID Pesanan", "Tanggal", "Nama Pembeli", "Perusahaan Pabrik", "Produk Tembakau",
        "Grade", "Pengepul", "Jumlah (kg)", "Harga/kg", "Subtotal", "Ongkir",
        "Total Pembayaran", "Metode Bayar", "Status Bayar", "Status Pesanan", "No Resi Truk"
    ])
    
    for o in orders:
        writer.writerow([
            o["id"], o["created_at"], o["customer_name"], o["customer_company"], o["product_name"],
            o["grade"], o["supplier_name"], o["quantity_kg"], o["price_per_kg"], o["subtotal"],
            o["shipping_cost"], o["total_amount"], o["payment_method"], o["payment_status"],
            o["order_status"], o["tracking_number"]
        ])
    
    output.seek(0)
    return Response(
        content=output.getvalue(),
        media_type="text/csv",
        headers={"Content-Disposition": "attachment; filename=laporan_transaksi_tembaku.csv"}
    )
