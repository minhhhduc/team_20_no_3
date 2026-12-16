# Cài đặt và vận hành cơ sở dữ liệu

Runbook cho phần cơ sở dữ liệu CRM. Thiết kế bảng, khóa và chỉ mục nằm ở [database-design.md](database-design.md).

## Tệp

| Tệp | Nội dung |
|---|---|
| `database/schema.sql` | Tạo database `crm` nếu chưa có và tạo 5 bảng (55 trường), khóa chính/ngoại, UNIQUE và chỉ mục theo `database-design.md`. Không xóa dữ liệu đang có |
| `database/seed.sql` | Dữ liệu mẫu dùng chung cho cả nhóm; chỉ chạy trên database vừa tạo |
| `database/reset.sql` | **Xóa toàn bộ** database `crm`. Chỉ dùng trên máy dev cá nhân |

## Cách chạy (XAMPP)

Chạy từ thư mục gốc của repo. Cài mới hoặc cập nhật khi database chưa có dữ liệu cần giữ:

```bash
mysql -u root --default-character-set=utf8mb4 < database/schema.sql
mysql -u root --default-character-set=utf8mb4 < database/seed.sql
```

Làm lại từ đầu, **xóa sạch dữ liệu `crm`**:

```bash
mysql -u root < database/reset.sql
mysql -u root --default-character-set=utf8mb4 < database/schema.sql
mysql -u root --default-character-set=utf8mb4 < database/seed.sql
```

`reset.sql` không hỏi xác nhận và xóa mọi dữ liệu của database `crm` trên server đang kết nối, kể cả khi database đó không phải của dự án này. Không chạy trên database dùng chung hoặc có dữ liệu cần giữ.

`schema.sql` dùng `CREATE ... IF NOT EXISTS` nên chạy lại là no-op, không phát hiện được bảng cũ sai cấu trúc. Dự án chưa có migration: khi đổi cấu trúc bảng phải `reset.sql` rồi tạo lại.

`seed.sql` không idempotent: chạy lần thứ hai trên cùng database sẽ lỗi `ERROR 1062 ... Duplicate entry` do khóa chính cố định.

## Tài khoản mẫu

| Loại | Đăng nhập | Mật khẩu | Ghi chú |
|---|---|---|---|
| admin | `admin` | `Admin@12345` | Bcrypt 60 ký tự, vừa cột `admins.password` là `VARCHAR(64)` |
| user | `an@example.com`, `binh@example.com` | `User@12345` | Đang hoạt động, mỗi người có khách hàng/hoạt động/đơn hàng riêng; `binh` đang có yêu cầu đặt lại mật khẩu |
| user | `chua.kich.hoat@example.com` | `User@12345` | Chưa kích hoạt từ 2026-11-01, đã quá hạn từ lâu: luôn đủ điều kiện cho batch xóa |
| user | `moi.dang.ky@example.com` | `User@12345` | Chưa kích hoạt, đăng ký lúc 2026-12-14 20:00: **chỉ là ca "batch không được xóa" khi thời điểm chạy trước 2026-12-15 20:00**; sau mốc đó đủ điều kiện xóa như user trên (xem cách làm mới bên dưới) |
| user | `khoa@example.com` | `User@12345` | Bị khóa |

Muốn kiểm tra lại ca "chưa đủ hạn, batch không được xóa" vào bất kỳ ngày nào, đặt lại thời điểm đăng ký của user này về gần hiện tại:

```sql
UPDATE crm.users
SET created = NOW() - INTERVAL 2 HOUR,
    updated = NOW() - INTERVAL 2 HOUR,
    token_expired = NOW() + INTERVAL 22 HOUR
WHERE email = 'moi.dang.ky@example.com';
```

Mật khẩu user và admin đều lưu bằng bcrypt (`password_hash`, tiền tố `$2y$`), xác thực bằng `password_verify()`.

Nếu đã nhập seed SHA-256 cũ cho admin mẫu, chạy `database/upgrade_admin_password.sql`. Script chỉ đổi đúng hash mẫu cũ, không sửa mật khẩu đã tùy chỉnh và không cần nhập lại seed.

## Quy ước giá trị liệt kê

Hai trường đầu do đề quy định trực tiếp (`cuoi ky/No3_quan_ly_khach_hang_crm.md`, mục bảng dữ liệu); hai trường sau do nhóm thống nhất. Mọi thay đổi phải sửa đồng bộ `database/schema.sql`, `database/seed.sql`, [database-design.md](database-design.md) và code:

| Trường | Giá trị |
|---|---|
| `customer_activities.activity_type` | 1 = gọi điện, 2 = gặp mặt, 3 = nhắn tin, 4 = email, 5 = khác |
| `orders.payment_status` | 1 = chưa thanh toán (mặc định), 2 = thanh toán một phần, 3 = đã thanh toán, 4 = đã hủy |
| `users.status` | 0 = chưa kích hoạt, 1 = hoạt động, 2 = bị khóa |
| `customers.customer_type` | 1 = lead, 2 = customer |

## Phạm vi dữ liệu mẫu

- 2 user hoạt động, dữ liệu tách biệt; mã khách hàng, email, SĐT trùng giữa hai user để kiểm tra UNIQUE theo user.
- Mã khách hàng dạng `KH` + 5 chữ số, khớp quy tắc sinh mã của đề.
- Lead chưa có đơn; khách hàng có nhiều đơn chưa hủy; có đơn hủy (`payment_status = 4`), thanh toán một phần và thanh toán đủ.
- Đủ 5 loại hoạt động; lịch hẹn liên hệ quá khứ (2026-12-10), hôm nay (2026-12-15) và tương lai.
- Đơn hàng của user `an` có ở đủ 13 tháng liên tiếp 2025-12 đến 2026-12; user `binh` trải 12 tháng 2026-01 đến 2026-12.
- Dữ liệu gắn với ngày tham chiếu 2026-12-15; sau ngày này các mốc "hôm nay", "quá hạn" và điều kiện batch xóa user `moi.dang.ky` sẽ lệch dần.

## Kiểm tra tự động

Job `sql` trong `.github/workflows/ci.yml` dựng MariaDB 10.4, chạy `schema.sql` và `seed.sql`, rồi kiểm 5 bảng/55 cột, đủ giá trị liệt kê và khóa ngoại ghép chặn dữ liệu chéo người dùng.
