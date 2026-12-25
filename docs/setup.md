# CRM — Cài đặt và chạy

Mốc T2 gồm đăng nhập/đăng xuất bằng tài khoản mẫu, phân quyền phía PHP và khung trang chủ admin/user. Frontend Vue 3 online dùng Options API, HTML tách khỏi JavaScript; backend PHP API dùng PDO prepared statements.

## Chạy trên XAMPP

1. Bật Apache và MySQL.
2. Cài SQL theo [hướng dẫn database](architectures/database-setup.md). Chỉ nhập seed trên database mới; không chạy reset trên dữ liệu cần giữ.
3. Đặt repo tại `C:\xampp\htdocs\crm` hoặc tạo liên kết thư mục tương ứng, rồi mở <http://localhost/crm/>.
4. Cấu hình kết nối DB và đường dẫn session trong `final-api/config.php`.

Sau khi tạo schema trên database mới, chạy `php database/seed.php`. Script dùng `password_hash(..., PASSWORD_BCRYPT)` để tạo hash lúc thêm dữ liệu; không cần chép hash vào SQL.

Tài khoản mẫu: admin `admin` / `Admin@12345`; user `an@example.com` hoặc `binh@example.com` / `User@12345`. Admin và user xác thực bằng `password_verify()`.

Vue được tải qua CDN, cần Internet. Không cần npm hoặc bước build. Điểm vào là `index.html`; frontend gọi `final-api/web/api.php`.

## API T2

- `GET ?action=session`: đọc danh tính, thời điểm đăng nhập và token CSRF.
- `POST ?action=login`: JSON gồm `login`, `password`.
- `POST ?action=logout`: xóa phiên đăng nhập.

Yêu cầu POST gửi `X-CSRF-Token` lấy từ session. Quyền admin/user và trạng thái tài khoản được kiểm tra phía server ở mỗi request. Các phần nghiệp vụ khác dùng chung `require_role($db, 'user')` hoặc `require_role($db, 'admin')`.

Trang chủ có khung menu theo đề; màn hình nghiệp vụ chưa đến mốc T2 của A hiển thị vô hiệu hóa. PR này không triển khai đăng ký, email, quên mật khẩu, quản lý user, hồ sơ, batch hoặc nghiệp vụ B/C.

## Kiểm tra

```powershell
C:\xampp\php\php.exe tests\t2.php
```

Test tạo database riêng rồi xóa trong `finally`, không sửa database `crm` đang dùng. Kiểm tra tài khoản mẫu, mật khẩu sai, trạng thái user, phân quyền, phiên và CSRF.

Đã kiểm tra trên PHP 8.1.25 của XAMPP hiện tại; chưa xác minh môi trường theo các phiên bản ghi trong đề gốc hoặc demo giao diện bằng trình duyệt.

## Danh sách khách hàng (#11)

Đăng nhập bằng tài khoản user rồi mở **Khách hàng** (`#customers`).

`GET ?action=customers` chỉ dành cho user; chủ sở hữu lấy từ phiên. Tham số đều tùy chọn:

| Tham số | Giá trị |
|---|---|
| `q` | Tối đa 100 ký tự |
| `type` | Rỗng, `1` (tiềm năng), `2` (khách hàng) |
| `created_from`, `created_to` | `YYYY-MM-DD` |
| `needs_care` | `0` hoặc `1` |
| `page`, `per_page` | Trang từ 1; `10` hoặc `20` dòng |

Trả về `items`, `pagination` và `summary` (số đơn, doanh thu của mọi khách khớp bộ lọc). Tham số sai trả 422.

Kiểm tra: `C:\xampp\php\php.exe tests\customers.php` (tạo database riêng rồi xóa).
