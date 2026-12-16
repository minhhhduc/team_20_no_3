# Yêu cầu CRM

## 1. Trạng thái tài liệu

- **Đặc tả nguồn:** `cuoi ky/No3_quan_ly_khach_hang_crm.md`.
- **Phạm vi:** CRM cho người dùng cá nhân trong hệ thống dùng chung theo mô hình SaaS.
- **Nền tảng triển khai hiện tại:** kho mã chỉ chứa bộ khung PHP API (`final-api/app/common`, `final-api/app/controller` và `final-api/app/model`). Chưa triển khai xác thực CRM, giao diện và các điểm cuối nghiệp vụ. Lược đồ dữ liệu và dữ liệu mẫu đã có tại `database/schema.sql` và `database/seed.sql` (xem [Cài đặt cơ sở dữ liệu](../architectures/database-setup.md)).
- **Phân công nhóm liên quan:** `docs/team-assignment.md`.

Tài liệu này tóm tắt nội dung triển khai. Đặc tả nguồn vẫn là tài liệu tham chiếu chi tiết về giao diện và kiểm tra dữ liệu.

## 1.1 Phạm vi giao diện trong mốc này

- Bản minh họa HTML tại `cuoi ky/No3_quan_ly_khach_hang_crm.html` chỉ dùng để tham khảo trực quan; bố cục, kiểu trình bày và câu chữ thông báo không bắt buộc.
- Mốc tài liệu này không triển khai hoặc thiết kế lại các màn hình Vue.
- Màn hình Vue phải giữ nguyên quy tắc nghiệp vụ CRM, kiểm tra dữ liệu và phân quyền, đồng thời gọi JSON API đã thống nhất. Nhóm có thể điều chỉnh bố cục màn hình và điều hướng.
- Khi hành vi giao diện xung đột với phân công nhóm, áp dụng thứ tự ưu tiên trong phân công: phần bắt buộc trước; Chart.js, cửa sổ bật lên và các phần mở rộng CSV vẫn thuộc phần nâng cao trừ khi nhóm quyết định đưa vào phần bắt buộc.

## 2. Mục tiêu sản phẩm

Cho phép người dùng đã đăng ký quản lý khách hàng tiềm năng và khách hàng của mình, ghi nhận hoạt động chăm sóc, tạo và theo dõi đơn hàng, nhập/xuất dữ liệu khách hàng và xem báo cáo. Người dùng tuyệt đối không được đọc hoặc sửa dữ liệu nghiệp vụ của người dùng khác.

## 3. Tác nhân và quy tắc truy cập

| Tác nhân | Quyền truy cập |
|---|---|
| Quản trị viên | Đăng nhập qua bảng `admins`; quản lý trạng thái người dùng, xóa người dùng đủ điều kiện và xử lý yêu cầu đặt lại mật khẩu. Không được xem dữ liệu khách hàng, hoạt động chăm sóc hoặc đơn hàng. |
| Người dùng | Đăng ký, kích hoạt qua email, quản lý hồ sơ, khách hàng, hoạt động chăm sóc, đơn hàng, thao tác CSV và báo cáo. |
| Tiến trình cron | Xóa người dùng chưa kích hoạt quá thời hạn lưu giữ đã cấu hình. Không truy cập qua trình duyệt. |

Mọi truy vấn nghiệp vụ của người dùng phải lấy `user_id` từ phiên đã xác thực ở phía máy chủ. Không bao giờ tin `user_id` từ URL, biểu mẫu, nội dung JSON hoặc trường nhập ẩn. Tài nguyên của người dùng khác phải được xử lý như không tồn tại, thay vì trả về phản hồi làm lộ thông tin phân quyền.

## 4. Phạm vi chức năng

| Mảng | Màn hình / tiến trình | Phụ trách |
|---|---|---|
| Xác thực | Đăng nhập, hai trang chủ, đăng ký, kích hoạt qua email, hồ sơ, đổi mật khẩu, yêu cầu đặt lại mật khẩu, quản trị người dùng, cron xóa người dùng chưa kích hoạt | A |
| Khách hàng | Tìm kiếm, tạo, sửa, chi tiết khách hàng, lịch sử chăm sóc, nhập/xuất CSV | B, phối hợp C về lịch sử chăm sóc |
| Đơn hàng | Tìm kiếm, tạo, sửa, xóa đơn hàng, chuyển đổi khách hàng trong giao dịch | C |
| Báo cáo | Thẻ KPI, chuỗi dữ liệu theo tháng, năm khách hàng đứng đầu, hiển thị bằng Chart.js | C |
| Nền tảng dùng chung | Dữ liệu mẫu, định dạng phản hồi API, hàm hỗ trợ phân quyền, hàm hỗ trợ gửi email và bộ gọi API phía giao diện | Cả nhóm; thống nhất người phụ trách trước khi triển khai |

### 4.1 Phân công chi tiết theo màn hình

| Nhóm yêu cầu | Phụ trách chính | Sản phẩm bàn giao cụ thể | Phụ thuộc / phối hợp |
|---|---|---|---|
| No1 — Đăng nhập và trang chủ | A | Đăng nhập, đăng xuất, thiết lập phiên, tách vai trò, `auth.php`, trang chủ quản trị viên, khung trang chủ người dùng và kiểm tra phân quyền | C cung cấp quy ước dữ liệu nhắc việc trên trang chủ người dùng; mọi thành viên dùng hàm hỗ trợ phân quyền của A. |
| No2 — Quản trị người dùng | A | Tìm kiếm, khóa/mở khóa người dùng, kiểm tra điều kiện xóa, xử lý yêu cầu đặt lại mật khẩu và email đặt lại mật khẩu | Dùng `mail.php` của A; quy tắc xóa phải tuân theo mô hình dữ liệu chung. |
| No3 — Đăng ký người dùng | A | Kiểm tra đăng ký, băm mật khẩu, tạo mã kích hoạt, email kích hoạt và luồng tạo dữ liệu mẫu người dùng | Phụ thuộc lược đồ `users` đã thống nhất và cấu hình email. |
| No4 — Kích hoạt qua email | A | Kiểm tra mã, thời hạn, kích hoạt một lần và các trạng thái kết quả kích hoạt | Phải tương thích với quy tắc thời hạn lưu giữ của tác vụ theo lô. |
| No5 — Hồ sơ người dùng | A | Hiển thị/cập nhật hồ sơ, xử lý ảnh đại diện và đổi mật khẩu | Quy tắc bảo mật ảnh đại diện là yêu cầu triển khai chung. |
| Tác vụ theo lô — Xóa người dùng chưa kích hoạt | A | `delete_inactive_users.php` chỉ chạy qua CLI, giao dịch, dọn ảnh đại diện và nhật ký tác vụ | Phải dùng chính sách khóa ngoại/xóa `users` cuối cùng. |
| Lược đồ và dữ liệu mẫu khách hàng | B | Lược đồ `customers`, dữ liệu mẫu khách hàng và tính duy nhất trong phạm vi người dùng | C phụ thuộc ID khách hàng cho hoạt động chăm sóc và đơn hàng; A cung cấp ID người dùng đã xác thực. |
| No6 — Tìm kiếm khách hàng | B | Bộ lọc, phân trang, số đơn hàng, doanh thu, cột nhắc việc, thao tác xóa/sửa/chi tiết và xuất CSV | C cung cấp quy tắc tổng hợp đơn hàng và dữ liệu nhắc việc. |
| No7 — Tạo khách hàng | B | Luồng tạo, kiểm tra dữ liệu, sinh mã, chuẩn hóa liên hệ và các trường chuyển đổi | Phải dùng quy tắc giao dịch và tính duy nhất chung. |
| No8 — Sửa khách hàng | B | Luồng sửa, kiểm tra quyền sở hữu, kiểm tra trùng và cập nhật các trường chuyển đổi | Phải thông báo cho C về ý nghĩa cuối cùng của việc chuyển đổi khách hàng. |
| No9 — Phần cơ bản của chi tiết khách hàng | B | Thông tin khách hàng, thẻ KPI, bảng đơn hàng và điều hướng tạo/sửa đơn hàng | C phụ trách phần hoạt động chăm sóc tích hợp trong trang này. |
| No9 — Lịch sử chăm sóc | C | Danh sách hoạt động, cửa sổ thêm hoạt động, xóa hoạt động và tính lại `next_contact_at` | Phụ thuộc trang chi tiết khách hàng của B và quy ước API hoạt động chăm sóc chung. |
| No10 — Nhập khách hàng từ CSV | B | Tệp mẫu, tải lên/xem trước, kiểm tra từng dòng, xử lý trùng, nhập trong giao dịch và báo cáo lỗi | Phải dùng cùng quy tắc kiểm tra dữ liệu với No7 và quy ước CSV cuối cùng. |
| No11 — Tìm kiếm đơn hàng | C | Bộ lọc, phân trang, nối bảng khách hàng, tổng trên toàn bộ kết quả và thao tác xóa | Phụ thuộc lược đồ khách hàng của B và mô hình trạng thái đơn hàng/thanh toán cuối cùng. |
| No12 — Tạo đơn hàng | C | Luồng tạo, tính tổng phía máy chủ và giao dịch chuyển khách hàng tiềm năng thành khách hàng | Cần dữ liệu khách hàng của B và hàm hỗ trợ phân quyền của A. |
| No13 — Sửa đơn hàng | C | Luồng sửa, mã đơn hàng bất biến, kiểm tra trạng thái/thanh toán, quyền sở hữu và cập nhật chuyển đổi | Phải tuân theo mô hình chuyển trạng thái đơn hàng và quy tắc giao dịch cuối cùng. |
| No14 — Báo cáo | C | API KPI, chuỗi tháng điền 0 cho tháng không có dữ liệu, năm khách hàng đứng đầu và hiển thị Chart.js | Phụ thuộc định nghĩa cuối cùng về chuyển đổi, doanh thu, thanh toán và công nợ. |
| Nhắc việc trên trang chủ người dùng | C | Nhắc chăm sóc khách hàng và nhắc đơn hàng chưa thanh toán trên trang chủ người dùng | Tích hợp vào khung trang chủ của A; dữ liệu vẫn giới hạn theo `user_id`. |

### 4.2 Công việc chung và rà soát

| Hạng mục chung | Điều phối phụ trách | Thành viên cần tham gia |
|---|---|---|
| Lược đồ SQL và dữ liệu mẫu nền tảng | B điều phối các bảng khách hàng | A định nghĩa `admins/users`; C định nghĩa các trường hợp dữ liệu mẫu cho hoạt động chăm sóc/đơn hàng/báo cáo. |
| `auth.php` và phân quyền phía máy chủ | A | B và C rà soát lỗi truy cập đối tượng qua ID (IDOR) và cách ly vai trò. |
| `mail.php` và cấu hình email | A | B/C cung cấp yêu cầu về thông báo kích hoạt, đặt lại mật khẩu và nghiệp vụ. |
| Phản hồi API và bộ gọi API phía giao diện | Cả nhóm, thống nhất trước khi làm chức năng | Mọi người phụ trách điểm cuối phải dùng chung cấu trúc JSON và định dạng lỗi. |
| Rà soát chéo | A rà soát C, B rà soát A, C rà soát B | Mỗi người rà soát kiểm tra ranh giới sở hữu và ID không hợp lệ, không chỉ luồng thành công. |

## 5. Màn hình và kết quả bắt buộc

### 5.1 Xác thực và quản trị

- Đăng nhập người dùng nhận email; đăng nhập quản trị viên nhận `login_id`.
- Người dùng chưa kích hoạt hoặc bị khóa không thể đăng nhập.
- Đăng ký tạo người dùng chưa kích hoạt, gửi liên kết kích hoạt có hiệu lực 24 giờ và không tiết lộ email đã tồn tại hay chưa.
- Hồ sơ hỗ trợ xem thông tin tài khoản, cập nhật ảnh đại diện và đổi mật khẩu.
- Quản trị viên có thể tìm kiếm, khóa/mở khóa người dùng, chỉ xóa người dùng được phép theo quy tắc lưu giữ dữ liệu và xử lý yêu cầu đặt lại mật khẩu.
- Người dùng bị khóa bị từ chối ở mọi yêu cầu tiếp theo sau khi máy chủ kiểm tra lại trạng thái.

### 5.2 Khách hàng và hoạt động chăm sóc

- Tìm kiếm hỗ trợ từ khóa, loại khách hàng, khoảng ngày tạo và bộ lọc cần chăm sóc.
- Kết quả tìm kiếm có số đơn hàng và doanh thu tính từ các đơn hàng chưa hủy.
- Tạo/sửa kiểm tra dữ liệu liên hệ và yêu cầu ít nhất một trong email, số điện thoại hoặc URL Facebook.
- Chi tiết khách hàng hiển thị thông tin, thẻ KPI, toàn bộ hoạt động chăm sóc và đơn hàng liên quan.
- Thêm hoạt động chăm sóc thực hiện thêm hoạt động và cập nhật thời điểm liên hệ tiếp theo được lưu đệm một cách nguyên tử.
- Xóa hoạt động chăm sóc tính lại thời điểm liên hệ tiếp theo được lưu đệm khi hoạt động mới nhất bị xóa.
- Chặn xóa khách hàng có bất kỳ đơn hàng nào; khi được phép xóa thì phải xóa các hoạt động chăm sóc một cách nguyên tử.
- Nhập CSV kiểm tra từng dòng trước khi ghi. Khi thành công, ghi tất cả các dòng được chấp nhận trong một giao dịch; bất kỳ lỗi ghi nào cũng hoàn tác toàn bộ lần nhập.
- Xuất CSV trả về tất cả các dòng theo bộ lọc, không chỉ trang hiện tại, và dùng UTF-8 có BOM.

### 5.3 Đơn hàng

- Tìm kiếm hỗ trợ khách hàng, tên sản phẩm, trạng thái thanh toán và khoảng ngày đặt hàng.
- Kết quả có tổng của tất cả các dòng phù hợp, không chỉ trang hiện tại.
- Máy chủ tính `total_amount`; giá trị do máy khách tính chỉ dùng để hiển thị.
- Tạo đơn hàng chưa hủy cho khách hàng tiềm năng sẽ chuyển họ thành khách hàng trong cùng giao dịch.
- Sửa đơn hàng phải giữ nguyên mã đơn hàng bất biến và tính lại các giá trị suy ra ở phía máy chủ.
- Không thể đọc, sửa hoặc xóa đơn hàng của người dùng khác bằng cách thay đổi ID.

### 5.4 Báo cáo

- Người dùng chọn khoảng tháng tối đa 24 tháng và không được yêu cầu tháng trong tương lai.
- API trả về mảng tháng đầy đủ, gồm cả các tháng có giá trị bằng 0.
- Dữ liệu báo cáo giới hạn cho người dùng hiện tại và loại trừ đơn hàng đã hủy khỏi doanh thu và số đơn hàng.
- Báo cáo có tổng khách hàng, khách hàng mới, chuyển đổi, doanh thu, số tiền đã thanh toán, số đơn hàng, công nợ và năm khách hàng đứng đầu.
- Phía giao diện hủy các đối tượng Chart.js cũ trước khi hiển thị kết quả mới.

### 5.5 Tác vụ xử lý theo lô

- `batch/delete_inactive_users.php` chỉ chạy qua PHP CLI.
- Xóa người dùng có `status = 0` đã quá thời hạn lưu giữ và ghi nhật ký thành công/lỗi.
- Không được xóa người dùng đã kích hoạt trước khi câu lệnh xóa thực thi.

## 6. Ngoài phạm vi

- Danh mục sản phẩm, tồn kho và đơn hàng nhiều mặt hàng.
- Quyền quản trị viên truy cập dữ liệu CRM thuộc người dùng.
- Bảng công ty/đơn vị thuê riêng trong phiên bản này; người dùng là ranh giới sở hữu dữ liệu.
- Tự động gửi email khi người dùng yêu cầu đặt lại mật khẩu; đặc tả nguồn giao việc xử lý đặt lại cuối cùng cho quản trị viên.

## 7. Thứ tự bàn giao

1. Thống nhất lược đồ, ràng buộc, dữ liệu mẫu và định dạng phản hồi API chung.
2. Triển khai xác thực, phân quyền theo phiên và hàm hỗ trợ gửi email.
3. Triển khai lược đồ, tìm kiếm và các thao tác tạo/đọc/sửa/xóa khách hàng.
4. Triển khai chi tiết khách hàng và hoạt động chăm sóc.
5. Triển khai đơn hàng và giao dịch chuyển đổi khách hàng tiềm năng.
6. Triển khai nhập/xuất và báo cáo.
7. Triển khai cron, kiểm tra bảo mật và kiểm thử nghiệm thu cách ly dữ liệu giữa người dùng.

## 8. Điều kiện nghiệm thu

- Người dùng thứ hai không thể xem, cập nhật hoặc xóa khách hàng, hoạt động chăm sóc hay đơn hàng của người dùng thứ nhất bằng cách thay đổi bất kỳ ID hoặc trường yêu cầu nào.
- Mã khách hàng, email và số điện thoại trùng bị từ chối trong phạm vi một người dùng, kể cả khi có yêu cầu đồng thời.
- Lỗi gửi email hoặc lỗi ghi một dòng CSV không được để lại trạng thái đăng ký/nhập dữ liệu dở dang.
- Tổng tiền đơn hàng và tổng báo cáo được tính ở phía máy chủ và khớp với dữ liệu mẫu.
- Không thể gọi điểm cuối quản trị bằng phiên người dùng và không thể gọi điểm cuối người dùng bằng phiên quản trị.
