from starlette.testclient import TestClient
from main import app

client = TestClient(app)

def test_full_application():
    print("=" * 60)
    print("RUNNING AUTOMATED TEST SUITE FOR TEMBAKU APPLICATION")
    print("=" * 60)

    # 1. Test Root Endpoint & HTML
    res = client.get("/")
    assert res.status_code == 200
    assert "TEMBAKU" in res.text
    assert "Katalog Tembakau" in res.text
    print("✓ Test 1: Root HTML Serving (200 OK)")

    # 2. Test Dashboard Stats
    res = client.get("/api/dashboard/stats")
    assert res.status_code == 200
    stats = res.json()
    assert "active_orders" in stats
    assert "total_revenue" in stats
    assert "shipping_count" in stats
    assert "total_products" in stats
    print(f"✓ Test 2: Dashboard Stats API (200 OK) -> Active Orders: {stats['active_orders']}, Revenue: {stats['total_revenue_display']}")

    # 3. Test Products Catalog
    res = client.get("/api/products")
    assert res.status_code == 200
    products = res.json()
    assert len(products) >= 6
    assert any(p["variety"] == "Virginia" for p in products)
    assert any(p["variety"] == "Madura" for p in products)
    print(f"✓ Test 3: Products Catalog API (200 OK) -> {len(products)} products found")

    # 4. Test Single Product Detail
    prod_id = products[0]["id"]
    res = client.get(f"/api/products/{prod_id}")
    assert res.status_code == 200
    prod = res.json()
    assert prod["id"] == prod_id
    assert "price_per_kg" in prod
    print(f"✓ Test 4: Single Product Detail (200 OK) -> {prod['name']} ({prod['grade']})")

    # 5. Test Market Prices Ticker
    res = client.get("/api/market-prices")
    assert res.status_code == 200
    prices = res.json()
    assert len(prices) >= 5
    print(f"✓ Test 5: Market Prices Ticker (200 OK) -> {len(prices)} price items loaded")

    # 6. Test Orders List
    res = client.get("/api/orders")
    assert res.status_code == 200
    orders = res.json()
    assert len(orders) >= 4
    print(f"✓ Test 6: Orders List API (200 OK) -> {len(orders)} initial orders loaded")

    # 7. Test Create Order (POST)
    available_prod = next(p for p in products if p['stock_kg'] >= 100)
    new_order_payload = {
        "product_id": available_prod["id"],
        "quantity_kg": 100,
        "customer_name": "Bapak Suhartono",
        "customer_company": "PR Sinar Mas",
        "customer_phone": "081234567890",
        "delivery_date": "2024-11-28",
        "delivery_address": "Jl. Industri No. 12, Surabaya, Jawa Timur",
        "notes": "Pesanan pengadaan tembakau reguler",
        "payment_method": "QRIS"
    }
    res = client.post("/api/orders", json=new_order_payload)
    assert res.status_code == 200
    created_order = res.json()
    new_order_id = created_order["id"]
    assert created_order["quantity_kg"] == 100
    assert created_order["payment_status"] == "LUNAS"
    assert created_order["order_status"] == "DIPROSES"
    print(f"✓ Test 7: Paid Order Created & Recorded in DB (200 OK) -> Order {new_order_id} LUNAS & DIPROSES, total Rp {created_order['total_amount']:,}")

    # 8. Test Confirm Payment Status Endpoint (POST /api/orders/{id}/pay)
    res = client.post(f"/api/orders/{new_order_id}/pay", json={
        "payment_method": "QRIS",
        "reference_number": "REF-AUTOTEST-998"
    })
    assert res.status_code == 200
    paid_order = res.json()
    assert paid_order["payment_status"] == "LUNAS"
    print(f"✓ Test 8: Instant Payment Verification (200 OK) -> Order {new_order_id} verified as LUNAS")

    # 9. Test Update Order Status (PATCH /api/orders/{id}/status)
    res = client.patch(f"/api/orders/{new_order_id}/status", json={
        "order_status": "DALAM_PENGIRIMAN",
        "driver_name": "Pak Joko Widodo (Supir Utama)",
        "truck_plate": "L 9283 UX"
    })
    assert res.status_code == 200
    shipped_order = res.json()
    assert shipped_order["order_status"] == "DALAM_PENGIRIMAN"
    assert shipped_order["driver_name"] == "Pak Joko Widodo (Supir Utama)"
    print(f"✓ Test 9: Update Order Status & Shipment (200 OK) -> Order {new_order_id} status is DALAM_PENGIRIMAN")

    # 10. Test Notifications Feed
    res = client.get("/api/notifications")
    assert res.status_code == 200
    notifs = res.json()
    assert len(notifs) > 0
    print(f"✓ Test 10: Real-time Notifications Feed (200 OK) -> {len(notifs)} notifications in queue")

    # 11. Test Export CSV
    res = client.get("/api/export/orders/csv")
    assert res.status_code == 200
    assert "text/csv" in res.headers["content-type"]
    assert new_order_id in res.text
    print(f"✓ Test 11: Export Orders CSV Report (200 OK) -> CSV report generated with {len(res.text.splitlines())} lines")

    # 12. Test Restock Product
    res = client.post(f"/api/products/{available_prod['id']}/restock", json={
        "product_id": available_prod["id"],
        "additional_stock": 500
    })
    assert res.status_code == 200
    restock_data = res.json()
    assert restock_data["new_stock_kg"] > 0
    print(f"✓ Test 12: Restock Product API (200 OK) -> {restock_data['name']} restocked to {restock_data['new_stock_kg']:,} kg")

    print("=" * 60)
    print("🎉 ALL 12 TESTS PASSED WITH 100% SUCCESS! ZERO BUG / ZERO ERROR!")
    print("=" * 60)

if __name__ == "__main__":
    test_full_application()
