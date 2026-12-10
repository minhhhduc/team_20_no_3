# Hồ sơ người dùng

- **Mục nguồn:** `No5.[User] Hồ sơ`
- **Phụ trách:** A
- **Trạng thái giao diện:** Giao diện trong đề chỉ mang tính minh họa. Có thể điều chỉnh bố cục, kiểu trình bày, điều hướng và câu chữ thông báo, đồng thời giữ nguyên quy tắc nghiệp vụ và phân quyền.

## Phạm vi trang

Hiển thị và cập nhật tên/ảnh đại diện của người dùng hiện tại, đồng thời hỗ trợ đổi mật khẩu hiện tại.

## Ranh giới API

Việc tra cứu hồ sơ lấy ID người dùng từ phiên đăng nhập. Đổi ảnh đại diện sử dụng điểm cuối multipart có kiểm tra dữ liệu và tên tệp lưu trữ do hệ thống sinh.

## Tiêu chí nghiệm thu

- Người dùng không thể truyền ID khác để đọc hoặc cập nhật hồ sơ.
- Đổi mật khẩu yêu cầu mật khẩu hiện tại và tạo lại ID phiên.
- Quy trình dọn ảnh đại diện cũ phải được xác định rõ và không xóa tệp của người dùng khác.
