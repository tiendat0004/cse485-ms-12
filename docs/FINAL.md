# MiniShop Final Report

## 1. ERD

Sơ đồ quan hệ 2 bảng:

```text
+----------------+
|  categories    |
+----------------+
| id             |
| name           |
| description    |
+----------------+
        |
        | 1 - N
        |
        v
+----------------+
|   products     |
+----------------+
| id             |
| category_id    |
| sku            |
| name           |
| price          |
| qty            |
| description    |
+----------------+
```

Quan hệ:

- Một Category có nhiều Product.
- Một Product thuộc về một Category.

Model:

Category:

```php
public function products()
{
    return $this->hasMany(Product::class);
}
```

Product:

```php
public function category()
{
    return $this->belongsTo(Category::class);
}
```


## 2. Luồng Update Product

Quy trình cập nhật sản phẩm:

1. Người dùng truy cập:

```
GET /admin/products/{product}/edit
```

2. ProductController@edit nhận Product bằng Route Model Binding.

3. Controller lấy danh sách Category:

```php
Category::orderBy('name')->get();
```

4. Blade hiển thị form sửa sản phẩm.

5. Người dùng submit:

```
PUT /admin/products/{product}
```

6. Controller kiểm tra dữ liệu:

- category_id tồn tại.
- sku không trùng.
- name bắt buộc.
- price >= 0.
- qty >= 0.

7. Cập nhật:

```php
$product->update($data);
```

8. Redirect về danh sách Product.


## 3. Giải thích belongsTo trong form Edit

Product có cột:

```
category_id
```

để lưu Category mà Product thuộc về.

Trong Product Model:

```php
public function category()
{
    return $this->belongsTo(Category::class);
}
```

Khi tạo hoặc sửa Product, form sử dụng:

```html
<select name="category_id">
```

Danh sách Category lấy từ database.

Category đang gắn với Product sẽ được chọn sẵn.


## 4. Các URL Admin

Dashboard:

```
/admin
```

Category:

```
/admin/categories
/admin/categories/create
/admin/categories/{category}/edit
```

Product:

```
/admin/products
/admin/products/create
/admin/products/{product}/edit
```


## 5. Checklist tự đánh giá

- [x] Database có 2 bảng categories và products
- [x] Foreign key category_id
- [x] Category hasMany Product
- [x] Product belongsTo Category
- [x] Product index sử dụng with('category')
- [x] CRUD Categories
- [x] CRUD Products
- [x] Create có validate
- [x] Update có validate
- [x] Form có CSRF
- [x] Delete dùng DELETE method
- [x] Xóa Category còn Product bị chặn