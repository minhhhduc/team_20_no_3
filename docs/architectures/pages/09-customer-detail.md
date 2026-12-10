# Chi tiết và chăm sóc khách hàng

- **Mục nguồn:** `No9.[User] Khách hàng > Chi tiết`
- **Phụ trách:** B phụ trách tổng quan khách hàng/đơn hàng; C phụ trách lịch sử chăm sóc.
- **Trạng thái giao diện:** Giao diện trong đề chỉ mang tính minh họa. Có thể điều chỉnh bố cục, kiểu trình bày, điều hướng và câu chữ thông báo, đồng thời giữ nguyên quy tắc nghiệp vụ và phân quyền.

## Phạm vi trang

Hiển thị thông tin khách hàng, các thẻ chỉ số KPI, đơn hàng liên quan và lịch sử chăm sóc. Thêm/xóa hoạt động chăm sóc là thao tác tích hợp trong trang này.

## Ranh giới API

Các truy vấn khách hàng, hoạt động chăm sóc và đơn hàng đều áp dụng cùng chủ sở hữu lấy từ phiên. Việc ghi hoạt động chăm sóc cập nhật `next_contact_at` trong cùng giao dịch.

## Tiêu chí nghiệm thu

- Không thể mở trang bằng ID khách hàng của người dùng khác.
- Thêm hoặc xóa hoạt động chăm sóc phải giữ đúng giá trị thời điểm liên hệ tiếp theo được lưu đệm.
- Cửa sổ bật lên thuộc phần giao diện nâng cao; biểu mẫu ngay trên trang là phương án đáp ứng yêu cầu bắt buộc.
