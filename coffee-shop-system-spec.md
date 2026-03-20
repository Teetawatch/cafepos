# ☕ Coffee Shop Online System — Project Specification

> เอกสารนี้สรุปข้อมูลทั้งหมดสำหรับการพัฒนาระบบร้านกาแฟออนไลน์ด้วย Laravel บน Shared Hosting

---

## 1. Tech Stack

| Layer | Technology |
|---|---|
| Backend Framework | Laravel 11 |
| Frontend | Blade + Tailwind CSS + Alpine.js |
| Database | MySQL |
| Cache Driver | File Driver |
| Queue Driver | Sync Driver (ไม่ใช้ Queue จริง) |
| Session Driver | File Driver |
| QR Code | `simplesoftwareio/simple-qrcode` |
| QR Payment | PromptPay PHP Library (`kittinan/php-promptpay-qr`) |
| Excel Export | `maatwebsite/excel` |
| PDF Export | `barryvdh/laravel-dompdf` |
| Hosting | Shared Hosting (ไม่มี Redis, ไม่มี Supervisor, ไม่มี Cron Job) |

---

## 2. Business Requirements

### 2.1 การสั่งซื้อ
- ลูกค้าสามารถสั่งผ่าน **URL ลิงก์** หรือ **QR Code** ที่ชี้มายัง URL เดียวกัน
- รองรับการกำหนด Table/Ref ผ่าน Query String เช่น `/order?ref=TABLE-A1`

### 2.2 การรับสินค้า
- **รับที่ร้าน (Dine-in / Pickup)**
- **Delivery** — เฉพาะสถานที่ที่กำหนดไว้เท่านั้น

### 2.3 ค่าส่ง
- คิด **ค่าส่งต่อแก้ว** ตามสถานที่ที่เลือก
- **ฟรีค่าส่ง** เมื่อสั่งครบ **10 แก้วขึ้นไป**

```
จำนวนแก้วรวม >= 10  →  ค่าส่ง = 0
จำนวนแก้วรวม < 10   →  ค่าส่ง = fee_per_cup × จำนวนแก้ว
```

### 2.4 เปิด/ปิดร้าน
- Admin สามารถสลับสถานะเปิด/ปิดร้านได้จากหลังบ้าน
- เมื่อร้านปิด ลูกค้าไม่สามารถสั่งได้

### 2.5 Stock Management
| เหตุการณ์ | การกระทำ |
|---|---|
| ลูกค้ากดเพิ่มสินค้าลงตะกร้า | `stock_reserved += qty` (จอง stock ชั่วคราว) |
| ชำระเงินสำเร็จ | `stock_total -= qty`, `stock_reserved -= qty` |
| หมดเวลา / ยกเลิก | `stock_reserved -= qty` (คืน stock กลับ) |

- ใช้ **2 คอลัมน์** ใน products: `stock_total` และ `stock_reserved`
- `stock_available = stock_total - stock_reserved`
- ใช้ **Database Transaction** + **Pessimistic Locking** (`lockForUpdate()`) เสมอเมื่อตัด stock

### 2.6 เวลาชำระเงิน
- กำหนดชำระเงินภายใน **5 นาที** หลังสร้าง Order
- บันทึก `expires_at = created_at + 5 minutes` ใน orders table

### 2.7 ตัวเลือกสินค้า
- **ระดับความหวาน:** 0%, 25%, 50%, 100%, 125%
- **เพิ่มช็อตกาแฟ:** +10 บาท
- สามารถเพิ่ม Option อื่น ๆ ได้จากหลังบ้าน

### 2.8 QR Payment
- Generate QR Payment ตามมาตรฐาน **PromptPay (BOT / EMVCo)**
- รองรับทั้ง **เบอร์โทรศัพท์** และ **เลขบัญชีธนาคาร**
- Generate พร้อมระบุยอดเงินอัตโนมัติ

### 2.9 หมวดหมู่สินค้า
- จัดการหมวดหมู่ได้จากหลังบ้าน เช่น ร้อน, เย็น, ปั่น, เบเกอรี่
- สินค้าแต่ละรายการผูกกับหมวดหมู่

---

## 3. Database Schema

### `shop_settings`
```
id, key, value, created_at, updated_at
```
ตัวอย่าง key: `is_open`, `promptpay_number`, `fee_per_cup`, `free_delivery_cups`

### `categories`
```
id, name, description, sort_order, is_active, created_at, updated_at
```

### `products`
```
id, category_id, name, description, price, image,
stock_total, stock_reserved, is_active,
created_at, updated_at
```

### `product_options`
```
id, product_id, name, additional_price, is_active, created_at, updated_at
```

### `delivery_locations`
```
id, name, address, fee_per_cup, is_active, created_at, updated_at
```

### `orders`
```
id, order_number, delivery_method (pickup|delivery),
delivery_location_id (nullable), delivery_fee,
subtotal, total_amount, status, expires_at,
customer_name, customer_phone, note,
created_at, updated_at
```

**Order Status:** `pending_payment` → `confirmed` → `preparing` → `ready` → `completed` / `expired` / `cancelled`

### `order_items`
```
id, order_id, product_id, product_name, product_price,
quantity, sweetness_level, additional_shot (boolean),
additional_shot_price, item_total, note,
created_at, updated_at
```

### `order_item_options`
```
id, order_item_id, product_option_id, option_name, additional_price
```

### `payments`
```
id, order_id, amount, payment_method (promptpay|cash),
status (pending|verified|failed), verified_at, note,
created_at, updated_at
```

### `stock_logs`
```
id, product_id, type (reserve|release|deduct|adjust),
quantity, order_id (nullable), note, created_at
```

---

## 4. Order Expiration — ไม่มี Cron Job

เนื่องจาก Shared Hosting ไม่มี Cron Job และ Queue Worker ถาวร ใช้ 2 กลไกร่วมกัน:

### 4.1 Middleware Lazy Expiration
```php
// app/Http/Middleware/ExpireOrders.php
// ทำงานทุกครั้งที่มี HTTP Request เข้ามา
Order::where('status', 'pending_payment')
     ->where('expires_at', '<', now())
     ->each(fn($order) => $order->expire()); // คืน stock_reserved
```

ลงทะเบียนใน `app/Http/Kernel.php` กลุ่ม `web` middleware

### 4.2 JavaScript Countdown Timer (ฝั่ง Client)
```javascript
// นับถอยหลัง 300 วินาที
// เมื่อ secondsLeft <= 0 → เรียก POST /api/orders/{id}/expire
// แล้ว redirect ลูกค้ากลับหน้าสั่ง
```

### 4.3 Check ก่อนทุก Action สำคัญ
- ก่อน confirm payment: ตรวจสอบ `expires_at` อีกครั้ง
- ก่อนแสดงหน้า payment: ตรวจสอบสถานะ order

---

## 5. โครงสร้างโปรเจกต์ Laravel

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Customer/
│   │   │   ├── MenuController.php
│   │   │   ├── CartController.php
│   │   │   ├── OrderController.php
│   │   │   └── PaymentController.php
│   │   └── Admin/
│   │       ├── DashboardController.php
│   │       ├── ProductController.php
│   │       ├── CategoryController.php
│   │       ├── OrderController.php
│   │       ├── DeliveryLocationController.php
│   │       ├── ReportController.php
│   │       └── SettingController.php
│   └── Middleware/
│       ├── ExpireOrders.php
│       └── CheckShopOpen.php
├── Models/
│   ├── ShopSetting.php
│   ├── Category.php
│   ├── Product.php
│   ├── ProductOption.php
│   ├── DeliveryLocation.php
│   ├── Order.php
│   ├── OrderItem.php
│   ├── OrderItemOption.php
│   ├── Payment.php
│   └── StockLog.php
├── Services/
│   ├── StockService.php        # Logic จัดการ stock + locking
│   ├── OrderService.php        # สร้าง, expire, cancel order
│   ├── CartService.php         # จัดการ session cart
│   ├── DeliveryFeeService.php  # คำนวณค่าส่ง
│   └── PromptPayService.php    # Generate QR payload
└── Policies/
    └── AdminPolicy.php
```

---

## 6. Routes Structure

```php
// routes/web.php

// ===== Customer Routes =====
Route::middleware(['check.shop.open', 'expire.orders'])->group(function () {
    Route::get('/order', [MenuController::class, 'index']);
    Route::post('/cart/add', [CartController::class, 'add']);
    Route::post('/cart/remove', [CartController::class, 'remove']);
    Route::get('/cart', [CartController::class, 'show']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{order}/payment', [PaymentController::class, 'show']);
    Route::post('/orders/{order}/expire', [OrderController::class, 'expire']);
    Route::get('/orders/{order}/success', [OrderController::class, 'success']);
});

// ===== Admin Routes =====
Route::prefix('admin')->middleware(['auth', 'expire.orders'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::resource('/products', ProductController::class);
    Route::resource('/categories', CategoryController::class);
    Route::resource('/orders', OrderController::class);
    Route::resource('/delivery-locations', DeliveryLocationController::class);
    Route::get('/reports/daily', [ReportController::class, 'daily']);
    Route::get('/reports/monthly', [ReportController::class, 'monthly']);
    Route::get('/settings', [SettingController::class, 'index']);
    Route::post('/settings', [SettingController::class, 'update']);
    Route::post('/shop/toggle', [SettingController::class, 'toggleShop']);
});
```

---

## 7. Admin Backend Modules

| Module | ความสามารถ |
|---|---|
| Dashboard | ยอดขายวันนี้, ออเดอร์ pending, สินค้า stock ใกล้หมด |
| จัดการหมวดหมู่ | CRUD, จัดลำดับ, เปิด/ปิด |
| จัดการเมนู | CRUD, อัปโหลดรูป, ตั้ง stock, ตัวเลือกเสริม |
| จัดการ Stock | ปรับ stock manual, ดู stock log |
| ออเดอร์ | ดูรายการ, เปลี่ยนสถานะ, ยืนยันชำระเงิน |
| Delivery | CRUD สถานที่ส่ง + ค่าส่งต่อแก้ว |
| รายงาน | ยอดขายรายวัน/เดือน, Export Excel/PDF |
| ตั้งค่าร้าน | เปิด/ปิดร้าน, PromptPay, ค่าส่ง, ชื่อร้าน |

---

## 8. Reports

- **รายวัน:** ยอดขาย, จำนวนออเดอร์, แยก Pickup/Delivery, สินค้าขายดีในวันนั้น
- **รายเดือน:** สรุปรายได้, กราฟแนวโน้ม, สินค้าขายดีประจำเดือน
- **Export:** Excel ด้วย `maatwebsite/excel`, PDF ด้วย `barryvdh/laravel-dompdf`

---

## 9. Shared Hosting — Folder Structure

```
home/username/
├── public_html/          ← Document Root
│   ├── index.php         ← ชี้ไปที่ Laravel /public/index.php
│   ├── .htaccess
│   └── (assets ที่ compile แล้ว)
└── laravel/              ← Laravel project (นอก public_html)
    ├── app/
    ├── config/
    ├── public/
    │   └── index.php
    └── ...
```

**`public_html/index.php`**
```php
require __DIR__.'/../laravel/public/index.php';
```

---

## 10. Environment Config (`.env`)

```env
APP_NAME="Coffee Shop"
APP_ENV=production
APP_DEBUG=false

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_db
DB_USERNAME=your_user
DB_PASSWORD=your_password

CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync

FILESYSTEM_DISK=public
```

---

## 11. Design System

### Typography
```css
@import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@300;400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap');

font-family: 'Noto Sans Thai', 'DM Sans', sans-serif;
```

| บทบาท | ขนาด | น้ำหนัก | ฟอนต์ |
|---|---|---|---|
| ชื่อร้าน / Hero | 32px | 800 | Noto Sans Thai |
| หัวข้อหมวดหมู่ | 22px | 700 | Noto Sans Thai |
| ชื่อเมนู | 18px | 600 | Noto Sans Thai |
| ราคา / ตัวเลข | 20px | 700 | DM Sans |
| เนื้อหาทั่วไป | 15px | 400 | Noto Sans Thai |
| Label เล็ก / Badge | 13px | 500 | Noto Sans Thai |

### Color Palette — Warm Espresso
```css
:root {
    --color-primary:     #2C1810;  /* สีกาแฟเข้ม */
    --color-secondary:   #C8956C;  /* สีคาราเมล */
    --color-accent:      #F5E6D3;  /* ครีม */
    --color-bg:          #FDFAF7;  /* ขาวอุ่น */
    --color-bg-card:     #FFFFFF;
    --color-bg-muted:    #F0E8DF;
    --color-text:        #1A1A1A;
    --color-text-muted:  #7A6358;
    --color-text-light:  #B09080;
    --color-success:     #5A8A6A;
    --color-warning:     #D4924A;
    --color-danger:      #B85450;
    --color-info:        #5A7A9A;
}
```

### Tailwind Config
```javascript
module.exports = {
    theme: {
        extend: {
            colors: {
                'espresso':   '#2C1810',
                'caramel':    '#C8956C',
                'cream':      '#F5E6D3',
                'warm-white': '#FDFAF7',
                'warm-muted': '#F0E8DF',
                'warm-gray':  '#7A6358',
            },
            fontFamily: {
                'sans': ['Noto Sans Thai', 'DM Sans', 'sans-serif'],
            },
            borderRadius: {
                'xl':  '16px',
                '2xl': '24px',
            },
            boxShadow: {
                'card': '0 2px 12px rgba(44, 24, 16, 0.08)',
                'btn':  '0 4px 16px rgba(200, 149, 108, 0.35)',
            },
        },
    },
}
```

### UI Style
```css
--radius-sm:   8px;   /* Badge, Input */
--radius-md:   12px;  /* Button */
--radius-lg:   16px;  /* Card */
--radius-xl:   24px;  /* Modal, Bottom Sheet */

--shadow-card: 0 2px 12px rgba(44, 24, 16, 0.08);
--shadow-btn:  0 4px 16px rgba(200, 149, 108, 0.35);
```

### Order Status Badge
```
pending_payment  →  bg:#FEF3E2  text:#D4924A  (รอชำระเงิน)
confirmed        →  bg:#E8F5EC  text:#5A8A6A  (ชำระแล้ว)
preparing        →  bg:#E8EEF5  text:#5A7A9A  (กำลังเตรียม)
ready            →  bg:#2C1810  text:#FDFAF7  (พร้อมรับ)
completed        →  bg:#E8F5EC  text:#5A8A6A  (เสร็จสิ้น)
expired          →  bg:#FAECEC  text:#B85450  (หมดเวลา)
cancelled        →  bg:#FAECEC  text:#B85450  (ยกเลิก)
```

---

## 12. Key Implementation Notes สำหรับ AI Agent

1. **Stock Locking** — ทุกครั้งที่ query stock ก่อน update ต้องใช้ `lockForUpdate()` เสมอ เพื่อป้องกัน Race Condition
2. **Database Transaction** — ครอบทุก block ที่มีการตัด/คืน stock
3. **Expire Order** — ใช้ Middleware + JS Timer ไม่มี Cron/Queue
4. **PromptPay QR** — ต้องระบุยอดเงินใน payload และ generate เป็น base64 image ส่งไปแสดงหน้า payment
5. **Cart** — เก็บใน Laravel Session (array) ไม่ต้องมีตาราง cart ใน DB
6. **Sweetness & Extra Shot** — เก็บใน `order_items` ไม่ใช่ `product_options` เพราะเป็น option มาตรฐานทุกเมนู
7. **Shop Open/Close** — Check ผ่าน `CheckShopOpen` Middleware ก่อนเข้า Customer Routes ทุกเส้น
8. **Image Upload** — ใช้ Laravel Storage `public` disk เก็บรูปสินค้า
9. **Admin Auth** — ใช้ Laravel Breeze หรือ built-in Auth สำหรับ Admin เท่านั้น
10. **Delivery Fee Logic** — คำนวณใน `DeliveryFeeService` ก่อน store order เสมอ
