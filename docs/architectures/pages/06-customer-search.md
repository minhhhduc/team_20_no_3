# Tìm kiếm khách hàng

- **Mục nguồn:** `No6.[User] Khách hàng > tìm kiếm`
- **Phụ trách:** B
- **Trạng thái giao diện:** Giao diện trong đề chỉ mang tính minh họa. Có thể điều chỉnh bố cục, kiểu trình bày, điều hướng và câu chữ thông báo, đồng thời giữ nguyên quy tắc nghiệp vụ và phân quyền.

## Phạm vi trang

Tìm kiếm khách hàng của người dùng hiện tại theo từ khóa, loại, khoảng thời gian tạo và trạng thái chăm sóc. Hiển thị số đơn hàng, doanh thu và các thao tác.

## Ranh giới API

API áp dụng `user_id = :uid` trước khi nối bảng và tính tổng trên tất cả các dòng phù hợp, không chỉ trang hiện tại.

## Tiêu chí nghiệm thu

- Khách hàng của người dùng khác không bao giờ xuất hiện trong kết quả tìm kiếm hoặc số liệu tổng hợp.
- Các mốc giới hạn ngày được quy định rõ và kiểm thử.
- Chặn xóa khi khách hàng có bất kỳ đơn hàng nào.
