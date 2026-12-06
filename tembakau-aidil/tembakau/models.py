from pydantic import BaseModel, Field
from typing import Optional, List

class OrderCreate(BaseModel):
    product_id: str
    quantity_kg: int = Field(..., gt=0, description="Jumlah tembakau dalam kilogram")
    customer_name: str = Field(..., min_length=2)
    customer_company: str = Field(default="PR Sinar Mas")
    customer_phone: str = Field(default="081234567890")
    delivery_date: str
    delivery_address: str = Field(..., min_length=5)
    notes: Optional[str] = ""
    payment_method: str = Field(default="QRIS")

class OrderStatusUpdate(BaseModel):
    order_status: str
    driver_name: Optional[str] = None
    truck_plate: Optional[str] = None

class PaymentConfirm(BaseModel):
    payment_method: str
    reference_number: Optional[str] = "REF-AUTO-998"

class ProductCreate(BaseModel):
    name: str
    variety: str
    grade: str
    origin: str
    price_per_kg: int
    stock_kg: int
    moisture: float = 13.5
    aroma: str
    color: str
    cut_type: str = "Rajangan"
    supplier_name: str
    min_order_kg: int = 50
    description: str
    image_url: Optional[str] = "/static/img/virginia_a.svg"
    badge: Optional[str] = "Produk Baru"

class PriceUpdate(BaseModel):
    variety: str
    grade: str
    new_price: int

class ProductRestock(BaseModel):
    product_id: str
    additional_stock: int = Field(..., gt=0, description="Jumlah kilogram stok tambahan")
