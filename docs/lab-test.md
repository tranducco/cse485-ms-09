# Kịch bản kiểm thử API (Lab P09)

## 1. Tạo Category mới (Thành công - 201)
- **Method:** POST `/lab/categories`
- **Body (JSON):** `{"name": "Phụ kiện tạm", "description": "Dùng để test xóa"}`
- **Kỳ vọng:** Trả về HTTP Status 201, kèm JSON chứa ID của danh mục vừa tạo.

## 2. Tạo Product mới (Thành công - 201)
- **Method:** POST `/lab/products`
- **Body (JSON):** `{"category_id": 1, "sku": "NEW-01", "name": "Bàn phím Test", "price": 1500000}`
- **Kỳ vọng:** Trả về HTTP Status 201, bản ghi được lưu vào DB.

## 3. Cập nhật giá Product (Thành công - 200)
- **Method:** PUT `/lab/products/{id}` (Ví dụ ID = 1)
- **Body (JSON):** `{"price": 1600000}`
- **Kỳ vọng:** Trả về HTTP Status 200, giá sản phẩm được update thành 1600000.

## 4. Xóa Product (Thành công - 200)
- **Method:** DELETE `/lab/products/{id}` (Truyền ID của Product vừa tạo ở Case 2)
- **Kỳ vọng:** Trả về HTTP Status 200, xóa thành công bản ghi khỏi CSDL.

## 5. Xóa Category đang chứa Sản phẩm (Lỗi - 422)
- **Method:** DELETE `/lab/categories/1` (ID = 1 là danh mục Bàn phím đang có sản phẩm CORE)
- **Kỳ vọng:** Trả về HTTP Status 422, kèm message "Không thể xóa danh mục đang chứa sản phẩm".

## 6. Xóa Category trống (Thành công - 200)
- **Method:** DELETE `/lab/categories/{id}` (Truyền ID của danh mục tạo ở Case 1, chưa có SP nào)
- **Kỳ vọng:** Trả về HTTP Status 200, xóa thành công.