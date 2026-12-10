# Tìm kiếm người dùng dành cho quản trị viên

- **Mục nguồn:** `No2.[Admin] Quản lý user > tìm kiếm`
- **Phụ trách:** A
- **Trạng thái giao diện:** Giao diện trong đề chỉ mang tính minh họa. Có thể điều chỉnh bố cục, kiểu trình bày, điều hướng và câu chữ thông báo, đồng thời giữ nguyên quy tắc nghiệp vụ và phân quyền.

## Phạm vi trang

Tìm kiếm và thao tác với người dùng chỉ dành cho quản trị viên: lọc, khóa/mở khóa, xóa khi được phép và xử lý yêu cầu đặt lại mật khẩu.

## Ranh giới API

Mọi thao tác đều yêu cầu phiên quản trị viên và sử dụng ID người dùng ở phía máy chủ. Email đặt lại mật khẩu được gửi qua `mail.php`.

## Tiêu chí nghiệm thu

- Phiên người dùng nhận mã 403 và không thể gọi các thao tác quản trị.
- Thao tác khóa/mở khóa chỉ cập nhật khi trạng thái hiện tại đúng như dự kiến.
- Thao tác xóa và đặt lại mật khẩu được bảo vệ trước các thao tác quản trị đồng thời.
