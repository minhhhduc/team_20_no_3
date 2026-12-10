# Tạo khách hàng

- **Mục nguồn:** `No7.[User] Khách hàng > Đăng ký`
- **Phụ trách:** B
- **Trạng thái giao diện:** Giao diện trong đề chỉ mang tính minh họa. Có thể điều chỉnh bố cục, kiểu trình bày, điều hướng và câu chữ thông báo, đồng thời giữ nguyên quy tắc nghiệp vụ và phân quyền.

## Phạm vi trang

Tạo khách hàng tiềm năng hoặc khách hàng với dữ liệu liên hệ đã chuẩn hóa; mã và ghi chú là tùy chọn.

## Ranh giới API

Máy chủ xác định `user_id`, kiểm tra có ít nhất một thông tin liên hệ và sinh mã với cơ chế thử lại khi vi phạm khóa duy nhất.

## Tiêu chí nghiệm thu

- Email và số điện thoại phải duy nhất trong phạm vi người dùng hiện tại, được cơ sở dữ liệu bảo đảm.
- Việc tạo trực tiếp khách hàng tuân theo quyết định cuối cùng về `converted_at`.
- Bỏ qua tổng tiền hoặc trường xác định chủ sở hữu do phía máy khách cung cấp.
