# Tác vụ xóa người dùng chưa kích hoạt

- **Mục nguồn:** `BATCH.Xóa user chưa kích hoạt`
- **Phụ trách:** A
- **Trạng thái giao diện:** Không có giao diện; chỉ là tiến trình CLI.

## Phạm vi trang

Xóa người dùng chưa kích hoạt đã quá thời hạn lưu giữ và dọn các tệp ảnh đại diện của họ.

## Ranh giới thực thi

Tập lệnh chỉ chạy bằng PHP CLI, sử dụng cấu hình cơ sở dữ liệu chung và ghi nhật ký riêng cho tác vụ. Không được phụ thuộc vào phiên trình duyệt.

## Tiêu chí nghiệm thu

- Câu lệnh DELETE kiểm tra lại điều kiện chưa kích hoạt để không xóa người dùng vừa kích hoạt.
- Cách hoàn tác cơ sở dữ liệu và ghi nhật ký được xác định rõ.
- Việc dọn tệp không thể vượt ra ngoài thư mục ảnh đại diện đã cấu hình.
