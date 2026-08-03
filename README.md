# CSE485 - MiniShop Laravel (Phiếu 08)

## Giới thiệu

Đây là bài thực hành **Phiếu 08** của môn CSE485.

Mục tiêu của bài:

- Kết nối Laravel với MySQL.
- Tạo Migration cho bảng `categories` và `products`.
- Thiết lập khóa ngoại (Foreign Key).
- Sử dụng Seeder và Faker để sinh dữ liệu.
- Chuẩn bị dữ liệu cho Eloquent CRUD ở Phiếu 09.

---

## Công nghệ sử dụng

- PHP 8.2
- Laravel 12
- MySQL
- Composer
- Faker

---

## Cài đặt

### 1. Clone project

```bash
git clone https://github.com/tranviet2160/cse485-ms-08.git
```

### 2. Di chuyển vào thư mục project

```bash
cd cse485-ms-08
```

### 3. Cài đặt thư viện

```bash
composer install
```

### 4. Tạo file môi trường

```bash
copy .env.example .env
```

### 5. Cấu hình Database trong `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=minishop_laravel
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Tạo Application Key

```bash
php artisan key:generate
```

### 7. Xóa cache cấu hình

```bash
php artisan config:clear
```

### 8. Chạy Migration và Seeder

```bash
php artisan migrate:fresh --seed
```

### 9. Chạy ứng dụng

```bash
php artisan serve
```

Mở trình duyệt:

```
http://127.0.0.1:8000/admin
```

---

## Cấu trúc CSDL

### Bảng categories

| Cột | Kiểu |
|-----|------|
| id | bigint |
| name | string (unique) |
| description | text |
| created_at | timestamp |
| updated_at | timestamp |

### Bảng products

| Cột | Kiểu |
|-----|------|
| id | bigint |
| category_id | Foreign Key |
| sku | string (unique) |
| name | string |
| price | unsignedInteger |
| qty | unsignedInteger |
| description | text |
| created_at | timestamp |
| updated_at | timestamp |

---

## Quan hệ

- Một Category có nhiều Product.
- Một Product thuộc một Category.
- Sử dụng `cascadeOnDelete()` khi xóa Category.

---

## Seeder

### CategorySeeder

Tạo 3 danh mục:

- Ban phim
- Chuot
- Man hinh

### ProductSeeder

- 8 sản phẩm CORE
- 20 sản phẩm Faker

Tổng cộng:

- Categories: **3**
- Products: **28**

---

## Models

### Category

```php
protected $fillable = [
    'name',
    'description'
];
```

### Product

```php
protected $fillable = [
    'category_id',
    'sku',
    'name',
    'price',
    'qty',
    'description'
];
```

---

## Kiểm tra dữ liệu

Đếm số bản ghi:

```bash
php artisan tinker --execute="echo App\Models\Category::count().' '.App\Models\Product::count();"
```

Kết quả:

```
3 28
```

---

## Tiến độ MiniShop

- [x] Laravel Project
- [x] Named Route
- [x] Blade Layout
- [x] Migration
- [x] Foreign Key
- [x] Seeder
- [x] Faker
- [x] Models
- [ ] Eloquent CRUD (Phiếu 09)
- [ ] CRUD Categories
- [ ] CRUD Products

---

## Ghi chú

- Sử dụng Migration để quản lý cấu trúc cơ sở dữ liệu.
- Không tạo bảng thủ công bằng phpMyAdmin.
- Seeder giúp sinh dữ liệu tự động.
- Faker dùng để tạo dữ liệu mẫu.
- Không commit thư mục `vendor`.
- Không commit file `.env`.

---

## Tác giả

**Họ và tên:** Trần Đức Cơ

**Môn học:** CSE485

**Repository:** https://github.com/tranducco/cse485-ms-08