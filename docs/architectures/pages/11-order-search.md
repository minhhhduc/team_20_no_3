# Tìm kiếm đơn hàng

- **Mục nguồn:** `No11.[User] Đơn hàng > tìm kiếm`
- **Phụ trách:** C
- **Trạng thái giao diện:** Giao diện trong đề chỉ mang tính minh họa. Có thể điều chỉnh bố cục, kiểu trình bày, điều hướng và câu chữ thông báo, đồng thời giữ nguyên quy tắc nghiệp vụ và phân quyền.

## Phạm vi trang

Tìm kiếm đơn hàng của người dùng hiện tại theo khách hàng, sản phẩm, trạng thái và khoảng ngày đặt hàng. Hiển thị tổng trên toàn bộ tập kết quả.

## Ranh giới API

API chỉ nối với khách hàng có cùng chủ sở hữu và áp dụng điều kiện sở hữu trước khi lọc, tổng hợp.

## Tiêu chí nghiệm thu

- Tổng số liệu không bị giới hạn trong trang đang hiển thị.
- Việc xóa đơn hàng tuân theo chính sách lưu giữ và hủy cuối cùng.
- Liên kết khách hàng không bao giờ vượt qua ranh giới dữ liệu của người dùng.
