# MiniShop - CSE485 MS12

## Giới thiệu

Project MiniShop được xây dựng bằng Laravel.

Mục tiêu:
- Quản lý Category và Product.
- Áp dụng Eloquent Relationship.
- Hoàn thiện CRUD Admin cho 2 bảng liên kết.

---

# Công nghệ sử dụng

- Laravel 9
- PHP 8
- MySQL
- Blade Template
- Eloquent ORM

---

# Database

Project gồm 2 bảng chính:

## Categories

Lưu thông tin danh mục sản phẩm.

Các cột:

- id
- name
- description


## Products

Lưu thông tin sản phẩm.

Các cột:

- id
- category_id
- sku
- name
- price
- qty
- description


Quan hệ:

```
Category 1 -------- N Product
```

---

# Relationship

## Category Model

Một Category có nhiều Product:

```php
public function products()
{
    return $this->hasMany(Product::class);
}
```


## Product Model

Một Product thuộc về một Category:

```php
public function category()
{
    return $this->belongsTo(Category::class);
}
```

---

# Chức năng đã hoàn thành

## Dashboard

URL:

```
/admin
```

Hiển thị:

- Tổng số Category
- Tổng số Product
- Tổng giá trị kho


---

## Category Management

URL:

```
/admin/categories
```

Chức năng:

- Xem danh sách Category
- Thêm Category
- Sửa Category
- Xóa Category

Quy tắc xóa:

- Không cho xóa Category nếu còn Product.


---

## Product Management

URL:

```
/admin/products
```

Chức năng:

- Xem danh sách Product
- Thêm Product
- Sửa Product
- Xóa Product


Form Product:

- Chọn Category bằng select.
- Validate dữ liệu.
- Lưu quan hệ category_id.


---

# Validation

Áp dụng validation ở Controller:

Product:

- category_id phải tồn tại.
- sku không được trùng.
- name bắt buộc.
- price >= 0.
- qty >= 0.


Category:

- name bắt buộc.
- name không trùng.


---

# Các Route Admin

Dashboard:

```
GET /admin
```


Categories:

```
GET    /admin/categories
GET    /admin/categories/create
POST   /admin/categories
GET    /admin/categories/{category}/edit
PUT    /admin/categories/{category}
DELETE /admin/categories/{category}
```


Products:

```
GET    /admin/products
GET    /admin/products/create
POST   /admin/products
GET    /admin/products/{product}/edit
PUT    /admin/products/{product}
DELETE /admin/products/{product}
```

---

# Cài đặt project

Clone project:

```bash
git clone https://github.com/tiendat0004/cse485-ms-12.git
```


Vào thư mục:

```bash
cd cse485-ms-12
```


Cài package:

```bash
composer install
```


Tạo file môi trường:

```bash
cp .env.example .env
```


Tạo key:

```bash
php artisan key:generate
```


Cấu hình database trong `.env`.


Chạy migration + seed:

```bash
php artisan migrate:fresh --seed
```


Chạy server:

```bash
php artisan serve
```

Truy cập:

```
http://127.0.0.1:8000/admin
```

---

# Tiến độ

- [x] Phiếu 10 - Eloquent Relationship
- [x] Phiếu 11 - Dashboard + Create
- [x] Phiếu 12 - CRUD 2 bảng
- [x] Validation
- [x] CSRF Protection
- [x] Delete bằng DELETE method
- [x] docs/FINAL.md

---