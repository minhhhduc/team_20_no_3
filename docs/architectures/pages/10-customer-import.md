# Nhập khách hàng

- **Mục nguồn:** `No10.[User] Khách hàng > Import CSV`
- **Phụ trách:** B
- **Trạng thái giao diện:** Giao diện trong đề chỉ mang tính minh họa. Có thể điều chỉnh bố cục, kiểu trình bày, điều hướng và câu chữ thông báo, đồng thời giữ nguyên quy tắc nghiệp vụ và phân quyền.

## Phạm vi trang

Tải lên, kiểm tra và xem trước các dòng khách hàng, sau đó thêm/cập nhật các dòng được chấp nhận trong một giao dịch.

## Ranh giới API

Dùng điểm cuối tải lên multipart và mã xem trước/trạng thái phiên ở phía máy chủ. Quy ước nhập dữ liệu phải tương thích với định dạng xuất đã chọn.

## Tiêu chí nghiệm thu

- Máy chủ kiểm tra kích thước tệp, bảng mã, dòng tiêu đề, số dòng và các trường của từng dòng.
- Từ chối trường hợp khớp trùng không rõ ràng thay vì cập nhật một khách hàng tùy ý.
- Bất kỳ lỗi ghi nào cũng hoàn tác toàn bộ lô dữ liệu được chấp nhận.
