# CRM — Phần A: tài khoản và quản lý user (T4)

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

Trang chủ có khung menu theo đề; các màn hình nghiệp vụ chưa triển khai hiển thị vô hiệu hóa.

## Đăng ký và kích hoạt — T4 (#8)

Mở `#register`: nhập thông tin → xác nhận → hoàn tất. Email được kiểm tra trùng ở bước xác nhận và trước khi lưu. Tài khoản chưa kích hoạt quá 24 giờ được phép đăng ký lại. Avatar tùy chọn, tối đa 2MB; ảnh được lưu trong `storage/avatars/`.

API bổ sung: `registration_preview`, `registration_avatar_preview`, `register`, `activate`; đều dùng POST và token CSRF. Liên kết email mở `#activate?token=...`; token dùng một lần, có hạn 24 giờ. Gửi email lỗi sẽ hoàn tác tài khoản mới và dọn ảnh vừa tải.

`final-api/app/common/mail.php` dùng `mail()` của PHP. Cấu hình `mail_from` và `app_url` trong `final-api/config.php`; máy chủ PHP cần cấu hình gửi thư thật. Cấu hình hiện tại chưa có địa chỉ người gửi; chưa nghiệm thu email thật. Không cài thêm dịch vụ hoặc thư viện email.

## Quản lý user và quên mật khẩu — T4 (#9)

Admin mở `#users`: lọc trạng thái/từ khóa/yêu cầu reset, phân trang 10/20 dòng, xem avatar, khóa/mở khóa và xóa user chưa có khách hàng. Mọi thao tác quản trị đều kiểm tra quyền phía PHP. Khóa tài khoản sẽ thu hồi phiên user ở request kế tiếp.

`#forgot` chỉ ghi nhận yêu cầu, không gửi thư. Khi admin xác nhận reset, hệ thống sinh mật khẩu 10 ký tự đủ bốn nhóm, lưu bcrypt và gửi email. Gửi lỗi sẽ hoàn tác mật khẩu/cờ yêu cầu. Chức năng này dùng cấu hình mail chung của #8 và chưa nghiệm thu email thật.

API bổ sung: `forgot_password` (POST JSON) và `users` (GET, POST JSON, DELETE JSON); thao tác ghi dùng CSRF. Chưa gồm hồ sơ #10, batch #23 và nghiệp vụ B/C.

## Kiểm tra

```powershell
C:\xampp\php\php.exe tests\t2.php
C:\xampp\php\php.exe tests\t4.php
```

Test tạo database riêng rồi xóa trong `finally`, không sửa database `crm` đang dùng. Kiểm tra tài khoản mẫu, mật khẩu sai, trạng thái user, phân quyền, phiên và CSRF.

Đã kiểm tra trên PHP 8.1.25 của XAMPP hiện tại; chưa xác minh môi trường theo các phiên bản ghi trong đề gốc hoặc demo giao diện bằng trình duyệt.
