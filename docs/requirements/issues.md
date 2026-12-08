# Kết quả rà soát mâu thuẫn trong đề CRM

## Phạm vi và tiêu chí

Nguồn: `cuoi ky/No3_quan_ly_khach_hang_crm.md`, đề tài 03 — Quản lý khách hàng.

Đã đối chiếu cấu trúc dữ liệu và các luồng tài khoản, khách hàng, chăm sóc, CSV, đơn hàng, báo cáo và batch.

Chỉ xác nhận mâu thuẫn khi cùng một trường hợp hợp lệ bị yêu cầu thực hiện hai hành vi đối nghịch, sau khi đã xét validation, thứ tự xử lý và ngữ cảnh. Giao diện mẫu chỉ là tham khảo. Chi tiết nhóm tự thiết kế không được tính là lỗi của đề.

## Kết quả

**Chưa xác nhận được mâu thuẫn nghiệp vụ đáp ứng tiêu chí trên.**

Danh sách lỗi trước đây đã được rút lại. Kết quả này không khẳng định đề hoàn hảo; chỉ xác nhận chưa có đủ căn cứ để báo một mâu thuẫn chắc chắn.

## Hai kết luận gần nhất được rút lại

### Export 11 cột và Import 7 cột

**Dẫn chứng:** mục Export CSV, dòng 682 và 690:

> Tệp xuất ra dùng lại được để Import.

> code, name, type (lead / customer), email, phone, facebook, note, order_count, revenue, next_contact_at, created — 7 cột đầu giống tệp mẫu Import

Mục Import CSV, dòng 985:

> Dòng đầu đúng tiêu đề tệp mẫu

**Đánh giá lại:** đề không nói cấm nhận thêm các cột thống kê. Code có thể nhận diện và ánh xạ 7 cột nhập liệu, bỏ qua cột bổ sung. Chưa đủ căn cứ kết luận file Export bắt buộc bị từ chối như báo cáo cũ.

### Mã khách hàng bắt buộc khi sửa và câu tự sinh trong UPDATE

**Dẫn chứng:** mục Khách hàng > Sửa, dòng 814:

> Không bắt buộc khi thêm (bắt buộc khi sửa)

Bảng UPDATE cùng mục, dòng 873:

> giá trị của item "Mã khách hàng"; để trống thì mã tự sinh

**Đánh giá lại:** validation đã chặn mã trống trước bước UPDATE. Trong luồng sửa hợp lệ, nhánh tự sinh không được chạy. Câu này thừa trong ngữ cảnh sửa, chưa chứng minh hai hành vi đối nghịch phải cùng thực hiện.

## Phân biệt với quyết định triển khai

Các trường hợp như tỷ lệ chuyển đổi có mẫu số bằng 0, xử lý đồng thời khi sinh mã, ràng buộc DB và ánh xạ CSV vẫn cần xử lý khi lập trình. Chúng không được ghi thành mâu thuẫn của đề chỉ vì chưa mô tả đầy đủ hoặc cần thêm code.
