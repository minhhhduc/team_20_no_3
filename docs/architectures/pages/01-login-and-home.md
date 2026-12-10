# Đăng nhập và trang chủ

- **Mục nguồn:** `No1.Login + Home`
- **Phụ trách:** A
- **Trạng thái giao diện:** Giao diện trong đề chỉ mang tính minh họa. Có thể điều chỉnh bố cục, kiểu trình bày, điều hướng và câu chữ thông báo, đồng thời giữ nguyên quy tắc nghiệp vụ và phân quyền.

## Phạm vi trang

Một điểm đăng nhập chung hỗ trợ email của người dùng và `login_id` của quản trị viên. Sau khi xác thực, API trả về vai trò và phía giao diện hiển thị trang chủ tương ứng.

## Trách nhiệm

- `auth.php` phụ trách tạo phiên, tách biệt vai trò và kiểm tra trạng thái.
- Trang chủ người dùng nhận dữ liệu nhắc chăm sóc và nhắc đơn hàng chưa thanh toán từ các API do C phụ trách.
- Trang chủ quản trị viên chỉ hiển thị thông tin quản trị.

## Tiêu chí nghiệm thu

- Phiên người dùng và phiên quản trị viên không thể truy cập trang của nhau.
- Người dùng bị khóa phải bị từ chối ở yêu cầu tiếp theo.
- Lỗi đăng nhập không tiết lộ tài khoản khớp với bảng nào.
