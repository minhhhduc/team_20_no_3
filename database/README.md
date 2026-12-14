# Cơ sở dữ liệu CRM

| Tệp | Nội dung |
|---|---|
| `schema.sql` | Tạo lại database `crm` với 5 bảng (55 trường), khóa chính/ngoại, UNIQUE và chỉ mục theo `docs/architectures/database-design.md` |
| `seed.sql` | Dữ liệu mẫu dùng chung cho cả nhóm |

## Cách chạy (XAMPP)

```bash
mysql -u root < database/schema.sql
mysql -u root < database/seed.sql
```

`schema.sql` chạy `DROP DATABASE IF EXISTS crm` nên sẽ xóa toàn bộ dữ liệu cũ của `crm`.

## Tài khoản mẫu

| Loại | Đăng nhập | Mật khẩu | Ghi chú |
|---|---|---|---|
| admin | `admin` | `Admin@12345` | Lưu SHA-256 (hex 64 ký tự) vì cột `admins.password` là `VARCHAR(64)` |
| user | `an@example.com`, `binh@example.com` | `User@12345` | Đang hoạt động, mỗi người có khách hàng/hoạt động/đơn hàng riêng; `binh` đang có yêu cầu đặt lại mật khẩu |
| user | `chua.kich.hoat@example.com` | `User@12345` | Chưa kích hoạt, token đã hết hạn: dùng cho batch xóa |
| user | `moi.dang.ky@example.com` | `User@12345` | Chưa kích hoạt, token còn hạn: batch không được xóa |
| user | `khoa@example.com` | `User@12345` | Bị khóa |

Mật khẩu user lưu bằng bcrypt (`password_hash`).

## Quy ước giá trị liệt kê

Đề gốc không kèm bảng ánh xạ cho hai trường dưới đây nên nhóm tạm thống nhất như sau (có thể đổi, nhưng phải sửa đồng bộ `schema.sql`, `seed.sql` và code):

| Trường | Giá trị |
|---|---|
| `users.status` | 0 = chưa kích hoạt, 1 = hoạt động, 2 = bị khóa |
| `customers.customer_type` | 1 = lead, 2 = customer |
| `customer_activities.activity_type` | 1 = gọi điện, 2 = email, 3 = gặp mặt, 4 = nhắn tin |
| `orders.payment_status` | 0 = chưa thanh toán, 1 = thanh toán một phần, 2 = đã thanh toán đủ, 3 = đã hủy |

## Phạm vi dữ liệu mẫu

- 2 user hoạt động, dữ liệu tách biệt; mã khách hàng, email, SĐT trùng giữa hai user để kiểm tra UNIQUE theo user.
- Lead chưa có đơn; khách hàng có nhiều đơn chưa hủy; có đơn hủy, thanh toán một phần và thanh toán đủ.
- Lịch hẹn liên hệ quá khứ (2026-12-10), hôm nay (2026-12-15) và tương lai.
- Đơn hàng của user `an` có ở đủ 13 tháng liên tiếp 2025-12 đến 2026-12.
