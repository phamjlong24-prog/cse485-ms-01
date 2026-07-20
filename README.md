# MiniShop — Phiếu 01 (Buổi 1)

Bài tập môn Công nghệ Web — PHP cơ bản & Catalog MiniShop.

## Cấu trúc

- `data.php` — khai báo mảng `$categories` (3 danh mục) và `$products`
  (8 sản phẩm), theo đúng dữ liệu chuẩn của đề bài.
- `index.php` — `require` dữ liệu, xây `$categoryMap` bằng `foreach` để
  đổi `category_id` thành tên chữ, tính cột **Thanh tien** = `price * qty`
  cho từng dòng và **Tong gia tri kho** cho toàn bộ, in bảng HTML, escape
  dữ liệu bằng `htmlspecialchars`, in `var_dump` để debug.

## Kết quả kiểm tra

| Kiểm tra | Giá trị |
|---|---|
| Số dòng trong bảng | 8 |
| Tong gia tri kho | 41380000 |
| So san pham | 8 |
| Cột Danh mục | Hiện tên chữ (Ban phim / Chuot / Man hinh) |

## Cách chạy

```bash
php -S localhost:8000
```

Mở trình duyệt tại `http://localhost:8000/index.php`.

## Mảng nhiều chiều là gì?

Mảng nhiều chiều trong PHP là mảng mà mỗi phần tử của nó lại là một mảng con
(ví dụ mỗi phần tử của `$products` là một "bản ghi" gồm các cặp
`key => value` như `sku`, `name`, `price`, `qty`...). Nó dùng để lưu dữ
liệu có cấu trúc giống một dòng trong bảng cơ sở dữ liệu, thay vì chỉ một
giá trị đơn lẻ.
