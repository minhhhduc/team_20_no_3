# Tìm kiếm khách hàng

- **Mục nguồn:** `No6.[User] Khách hàng > tìm kiếm`
- **Phụ trách:** B
- **Trạng thái giao diện:** Giao diện trong đề chỉ mang tính minh họa. Có thể điều chỉnh bố cục, kiểu trình bày, điều hướng và câu chữ thông báo, đồng thời giữ nguyên quy tắc nghiệp vụ và phân quyền.

## Phạm vi trang

Tìm kiếm khách hàng của người dùng hiện tại theo từ khóa, loại, khoảng thời gian tạo và trạng thái chăm sóc. Hiển thị số đơn hàng, doanh thu và các thao tác.

## Ranh giới API

API áp dụng `user_id = :uid` trước khi nối bảng và tính tổng trên tất cả các dòng phù hợp, không chỉ trang hiện tại.

## Quy tắc lọc và thống kê

Các quy tắc dưới đây do nhóm tạm thống nhất, cần đối chiếu lại với đề gốc:

- Từ khóa tìm trong mã, tên, email và số điện thoại.
- Khoảng ngày tạo tính cả ngày đầu và ngày cuối.
- Cần chăm sóc: có `next_contact_at` là hôm nay hoặc đã quá hạn.
- Doanh thu là tổng `total_amount` của đơn chưa hủy (`payment_status <> 4`).
- Phân trang 10 hoặc 20 dòng, khách mới tạo xếp trước.

Thao tác xóa, sửa, chi tiết và xuất CSV làm ở #13, #14 và #21.

## Tiêu chí nghiệm thu

- Khách hàng của người dùng khác không bao giờ xuất hiện trong kết quả tìm kiếm hoặc số liệu tổng hợp.
- Các mốc giới hạn ngày được quy định rõ và kiểm thử.
- Chặn xóa khi khách hàng có bất kỳ đơn hàng nào.
