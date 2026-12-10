# Đăng ký người dùng

- **Mục nguồn:** `No3.[User] Đăng ký`
- **Phụ trách:** A
- **Trạng thái giao diện:** Giao diện trong đề chỉ mang tính minh họa. Có thể điều chỉnh bố cục, kiểu trình bày, điều hướng và câu chữ thông báo, đồng thời giữ nguyên quy tắc nghiệp vụ và phân quyền.

## Phạm vi trang

Thu thập email, mật khẩu, tên hiển thị và ảnh đại diện tùy chọn, sau đó tạo người dùng chưa kích hoạt và gửi thông báo kích hoạt.

## Ranh giới API

Dùng JSON cho các trường văn bản và một luồng tải lên multipart riêng cho ảnh đại diện. Máy chủ băm mật khẩu và quản lý mã kích hoạt.

## Tiêu chí nghiệm thu

- Không hiển thị mật khẩu xác nhận dưới dạng văn bản thuần ở bước xác nhận.
- Cách xử lý email trùng không tiết lộ sự tồn tại của tài khoản.
- Khi gửi email thất bại, trạng thái đăng ký phải được xác định rõ và có thể khôi phục.
