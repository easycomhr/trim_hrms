# Laragon MySQL/MariaDB — Sao lưu `trim` và tạo database `trim` mới

## Thông tin

- Database hiện tại: `trim`
- Database lưu dữ liệu cũ: `trim_backup_20261114`
- Database mới cần tạo: `trim` (trống)
- Tài khoản MySQL: `root` (thay nếu bạn dùng tài khoản khác)
- Mật khẩu MySQL: `%TRIM%`

> **Quan trọng:** MySQL/MariaDB không hỗ trợ `RENAME DATABASE` trực tiếp. Quy trình an toàn là xuất dữ liệu, nhập sang database backup, kiểm tra, rồi mới xóa và tạo lại database gốc. Không đặt mật khẩu trực tiếp trên dòng lệnh; dùng `-p` để nhập khi được hỏi. Giữ file này riêng tư vì có chứa mật khẩu.

## 1. Xuất database cũ

Mở **Laragon → Terminal**, chuyển tới thư mục muốn lưu bản sao, rồi chạy:

```bash
mysqldump -u root -p --single-transaction --routines --triggers --events --default-character-set=utf8mb4 trim > E:\VTM_PM\trim_backup_20261114.sql
```

Khi được hỏi `Enter password:`, nhập mật khẩu MySQL đã nêu ở trên. Kiểm tra lệnh hoàn thành không lỗi và file SQL có nội dung trước khi tiếp tục.

## 2. Tạo database backup

Trong **HeidiSQL → Query**, chạy:

```sql
CREATE DATABASE `trim_backup_20261114`;
```

> Nếu database này đã tồn tại, **dừng lại** và kiểm tra trước, không ghi đè. Để bảo toàn charset/collation, có thể dùng `SHOW CREATE DATABASE \`trim\`;` rồi áp dụng cấu hình tương ứng cho database backup.

## 3. Nhập dữ liệu vào database backup

Trong Laragon Terminal, tại thư mục chứa file SQL:

```bash
mysql -u root -p trim_backup_20261114 < E:\VTM_PM\trim_backup_20261114.sql
mysql -u root -p trim < E:\VTM_PM\trim_db.sql
```

Nhập mật khẩu khi được hỏi. Nếu báo lỗi, không thực hiện bước xóa database.

## 4. Xác minh bản sao

Trong HeidiSQL, chạy:

```sql
SELECT table_schema, COUNT(*) AS total_tables
FROM information_schema.tables
WHERE table_schema IN ('trim', 'trim_backup_20261114')
GROUP BY table_schema;
```

Kiểm tra thêm số dòng ở các bảng quan trọng, view, trigger, stored procedure, function, event và các khóa ngoại. Lưu ý: số bảng bằng nhau **chưa đủ** để xác nhận dữ liệu đã được sao lưu hoàn chỉnh. Nếu ứng dụng đang ghi dữ liệu, hãy tạm dừng ghi trước khi xuất và giữ nguyên trạng thái đó cho đến khi chuyển đổi xong để tránh mất thay đổi phát sinh.

## 5. Xóa database cũ và tạo lại `trim` trống

**CHỈ thực hiện sau khi đã xác minh bản sao và file SQL có thể phục hồi.**

```sql
DROP DATABASE `trim`;
CREATE DATABASE `trim` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Nếu database cũ có charset/collation riêng, hãy tạo lại `trim` với cấu hình đã ghi nhận từ `SHOW CREATE DATABASE`.

## 6. Kiểm tra kết quả

```sql
SHOW DATABASES LIKE 'trim%';

SELECT table_schema, COUNT(*) AS total_tables
FROM information_schema.tables
WHERE table_schema IN ('trim', 'trim_backup_20261114')
GROUP BY table_schema;
```

Kết quả mong đợi:

| Database | Trạng thái |
|---|---|
| `trim_backup_20261114` | Có toàn bộ dữ liệu cũ |
| `trim` | Mới tạo, chưa có bảng |

## 7. Lưu ý sau khi hoàn tất

- Giữ lại file `trim_backup_20261114.sql` tại nơi an toàn.
- Kiểm tra cấu hình kết nối database của ứng dụng.
- Nếu dùng Laravel và cấu hình database thay đổi, chạy `php artisan config:clear`.
- Chỉ cho ứng dụng ghi dữ liệu trở lại sau khi xác nhận database mới sẵn sàng.
