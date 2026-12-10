# Sửa khách hàng

- **Mục nguồn:** `No8.[User] Khách hàng > Sửa`
- **Phụ trách:** B
- **Trạng thái giao diện:** Giao diện trong đề chỉ mang tính minh họa. Có thể điều chỉnh bố cục, kiểu trình bày, điều hướng và câu chữ thông báo, đồng thời giữ nguyên quy tắc nghiệp vụ và phân quyền.

## Phạm vi trang

Sửa khách hàng đã chọn, giữ nguyên chủ sở hữu và áp dụng cùng quy tắc kiểm tra dữ liệu như khi tạo.

## Ranh giới API

Truy vấn cập nhật bao gồm cả ID khách hàng và chủ sở hữu lấy từ phiên. Kiểm tra trùng lặp loại trừ bản ghi đang sửa.

## Tiêu chí nghiệm thu

- Không bao giờ cập nhật `user_id` từ biểu mẫu.
- Email, số điện thoại hoặc mã không đổi không bị báo trùng với chính bản ghi đó.
- Việc chuyển ngược giữa khách hàng tiềm năng và khách hàng tuân theo quy tắc nghiệp vụ cuối cùng, không âm thầm làm sai `converted_at`.
