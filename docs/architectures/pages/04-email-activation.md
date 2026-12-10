# Kích hoạt qua email

- **Mục nguồn:** `No4.[User] Kích hoạt email`
- **Phụ trách:** A
- **Trạng thái giao diện:** Giao diện trong đề chỉ mang tính minh họa. Có thể điều chỉnh bố cục, kiểu trình bày, điều hướng và câu chữ thông báo, đồng thời giữ nguyên quy tắc nghiệp vụ và phân quyền.

## Phạm vi trang

Tiếp nhận mã kích hoạt dùng một lần, kiểm tra thời hạn và kích hoạt người dùng mà không yêu cầu có sẵn phiên đăng nhập.

## Ranh giới API

Liên kết trong email phải trỏ đến một điểm cuối API đã được mô tả hoặc một tuyến Vue gọi API đó. Không được gán cứng tuyến cuối cùng thành `localhost`.

## Tiêu chí nghiệm thu

- Mã hết hạn, bị thiếu hoặc đã sử dụng đều bị từ chối an toàn.
- Việc xóa mã kích hoạt và đổi trạng thái phải diễn ra nguyên tử.
- Phản hồi không tiết lộ thông tin tài khoản của người dùng khác.
