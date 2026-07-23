# cse485-ms-02 — Cấu trúc điều khiển, Hàm và báo cáo kho

## Mục tiêu

Bài tập sử dụng dữ liệu 8 sản phẩm của Phiếu 01 và bổ sung:

- Hàm xử lý nghiệp vụ trong `helpers.php`.
- Cấu trúc điều khiển `if`, `foreach`.
- Lọc sản phẩm bằng `$_GET`.
- Tính tổng giá trị kho.
- Xếp hạng quy mô kho.
- Báo cáo theo danh mục.
- Render các dòng sản phẩm bằng hàm riêng.

## Cấu trúc dự án

```text
cse485-ms-02/
├── data.php
├── helpers.php
├── index.php
└── README.md
```

## Các hàm trong helpers.php

### Năm hàm bắt buộc

```php
lineTotal(array $product): int
inventoryValue(array $products): int
findProductBySku(array $products, string $sku): ?array
countByCategory(array $products, int $categoryId): int
stockLevel(array $product): string
```

### Hàm mở rộng

```php
filterByCategory(array $products, ?int $categoryId): array
rankInventory(int $totalValue): string
renderProductRows(array $products, array $categoryMap): void
```

## Cách chạy

1. Start Apache trong XAMPP.
2. Giải nén dự án vào:

```text
C:\xampp\htdocs\cse485-ms-02
```

3. Truy cập:

```text
http://localhost/cse485-ms-02/
```

## Kiểm tra filter

Tất cả sản phẩm:

```text
http://localhost/cse485-ms-02/
```

Chỉ sản phẩm chuột:

```text
http://localhost/cse485-ms-02/?category_id=2
```

Kết quả phải có đúng 3 SKU:

```text
MS-01
MS-02
MS-03
```

## Kết quả chuẩn

```text
Tong gia tri kho: 41380000
Quy mo kho: Lon
```

Báo cáo theo danh mục:

| Danh mục | Số sản phẩm | Tổng giá trị |
|---|---:|---:|
| Ban phim | 3 | 17620000 |
| Chuot | 3 | 8860000 |
| Man hinh | 2 | 14900000 |

## Quy tắc mức tồn

```text
qty >= 5  => Du
qty >= 2  => Sap het
con lai   => Can nhap
```

## Vì sao tách helpers.php?

Tách hàm giúp:

- Tái sử dụng cùng một logic ở nhiều vị trí.
- Tránh copy-paste công thức.
- Chỉ cần sửa quy tắc nghiệp vụ tại một nơi.
- Làm cho `index.php` ngắn và dễ đọc hơn.
- Dễ chuyển các hàm thành method trong class ở Phiếu 03.
