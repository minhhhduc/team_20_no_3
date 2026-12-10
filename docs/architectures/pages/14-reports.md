# Báo cáo

- **Mục nguồn:** `No14.[User] Báo cáo`
- **Phụ trách:** C
- **Trạng thái giao diện:** Chỉ để tham khảo; bảng/các chỉ số KPI là bắt buộc, còn Chart.js thuộc phần nâng cao.

## Phạm vi trang

Trả về dữ liệu theo tháng về khách hàng, chuyển đổi, doanh thu, số tiền đã thanh toán, đơn hàng, công nợ và khách hàng đứng đầu cho người dùng hiện tại.

## Ranh giới API

API trả về chuỗi tháng đầy đủ, kể cả tháng có giá trị bằng 0. Phía giao diện có thể bổ sung biểu đồ Chart.js sau mà không thay đổi quy ước dữ liệu.

## Tiêu chí nghiệm thu

- Công thức chuyển đổi và cách xử lý mẫu số bằng 0 được quyết định rõ ràng.
- Báo cáo nêu rõ doanh thu/số tiền đã thanh toán được nhóm theo ngày đặt hàng khi không có bảng thanh toán.
- Đơn hàng đã hủy và các dòng của người dùng khác được loại trừ nhất quán.
