# Tạo đơn hàng

- **Mục nguồn:** `No12.[User] Đơn hàng > Đăng ký`
- **Phụ trách:** C
- **Trạng thái giao diện:** Giao diện trong đề chỉ mang tính minh họa. Có thể điều chỉnh bố cục, kiểu trình bày, điều hướng và câu chữ thông báo, đồng thời giữ nguyên quy tắc nghiệp vụ và phân quyền.

## Phạm vi trang

Tạo đơn hàng gồm một sản phẩm/dịch vụ cho khách hàng thuộc người dùng hiện tại.

## Ranh giới API

Máy chủ tính `total_amount`, kiểm tra các giá trị thanh toán, tạo đơn hàng và chuyển đổi khách hàng tiềm năng trong một giao dịch.

## Tiêu chí nghiệm thu

- Không thể chọn khách hàng của người dùng khác bằng cách sửa yêu cầu.
- `order_code` được sinh một lần và bảo vệ bằng khóa duy nhất trong phạm vi người dùng.
- Đơn hàng đã hủy không chuyển đổi khách hàng tiềm năng hoặc làm tăng doanh thu.
