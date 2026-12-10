# Sửa đơn hàng

- **Mục nguồn:** `No13.[User] Đơn hàng > Sửa`
- **Phụ trách:** C
- **Trạng thái giao diện:** Giao diện trong đề chỉ mang tính minh họa. Có thể điều chỉnh bố cục, kiểu trình bày, điều hướng và câu chữ thông báo, đồng thời giữ nguyên quy tắc nghiệp vụ và phân quyền.

## Phạm vi trang

Sửa đơn hàng hiện có của người dùng hiện tại mà không thay đổi mã đơn hàng bất biến hoặc chủ sở hữu.

## Ranh giới API

Truy vấn cập nhật dùng ID đơn hàng cùng chủ sở hữu lấy từ phiên. Máy chủ tính lại tổng tiền suy ra và kiểm tra các điều kiện bất biến về thanh toán.

## Tiêu chí nghiệm thu

- `user_id` và `order_code` không phải dữ liệu đầu vào để cập nhật.
- Việc sửa đơn hàng không thể truy cập khách hàng hoặc đơn hàng của người dùng khác.
- Hành vi chuyển đổi khách hàng tiềm năng được xác định rõ khi đơn hàng đổi trạng thái.
