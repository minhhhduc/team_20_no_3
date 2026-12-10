# Yêu cầu mô hình dữ liệu CRM

## 1. Các bảng

| Bảng | Mục đích | Chủ sở hữu / quan hệ bắt buộc |
|---|---|---|
| `admins` | Tài khoản quản trị viên được tạo sẵn | Độc lập với `users`; không có quyền truy cập dữ liệu CRM |
| `users` | Tài khoản người dùng và trạng thái kích hoạt/tài khoản | Một người dùng sở hữu nhiều `customers` và `orders` |
| `customers` | Khách hàng tiềm năng và khách hàng | `user_id` xác định chủ sở hữu; một khách hàng có nhiều hoạt động chăm sóc và đơn hàng |
| `customer_activities` | Lịch sử chăm sóc | Phải tham chiếu cả `user_id` và `customer_id` thuộc cùng một người dùng |
| `orders` | Đơn hàng gồm một sản phẩm/dịch vụ | `user_id` xác định chủ sở hữu; `customer_id` phải thuộc cùng người dùng |

## 2. Các trường và điều kiện bất biến bắt buộc

### `users`

- `id` là khóa chính.
- `email` là duy nhất và được chuẩn hóa thành chữ thường.
- `password` lưu giá trị băm của mật khẩu, không bao giờ lưu văn bản thuần.
- `status`: `0 = inactive` (chưa kích hoạt), `1 = active` (đang hoạt động), `2 = locked` (bị khóa).
- `activation_token` chỉ dùng một lần và hết hạn sau 24 giờ.
- `reset_requested` và `reset_requested_at` biểu thị yêu cầu đặt lại mật khẩu do quản trị viên xử lý.
- `created`, `updated` dùng chung một múi giờ ứng dụng đã được ghi rõ trong tài liệu.

### `customers`

- `user_id` là bắt buộc và không bao giờ được lấy từ phía máy khách làm căn cứ xác định quyền sở hữu.
- `code` là duy nhất theo từng người dùng. Mã tự sinh dùng định dạng `KH` đã thống nhất.
- `customer_type`: `1 = lead` (khách hàng tiềm năng), `2 = customer` (khách hàng).
- `email`, `phone` và `facebook_url` có thể để trống, nhưng phải có ít nhất một thông tin liên hệ khi tạo/nhập dữ liệu.
- `email` và số điện thoại đã chuẩn hóa phải duy nhất trong phạm vi một người dùng.
- `converted_at` tuân theo quy tắc của đề khi tạo, nhập dữ liệu và cập nhật từ khách hàng tiềm năng thành khách hàng.
- `next_contact_at` lưu đệm thời điểm liên hệ tiếp theo từ hoạt động chăm sóc mới nhất và phải được tính lại khi xóa hoạt động mới nhất.

### `customer_activities`

- `user_id` và `customer_id` là bắt buộc.
- `activity_type` dùng ánh xạ giá trị liệt kê cố định đã được ghi rõ trong tài liệu.
- `next_contact_at` phải sau `activity_at` khi có cung cấp thời điểm liên hệ tiếp theo.
- Các thao tác đọc, thêm và xóa phải kiểm tra cả ID khách hàng lẫn ID người dùng hiện tại.

### `orders`

- `user_id` và `customer_id` là bắt buộc.
- `order_code` là duy nhất theo từng người dùng và không thay đổi sau khi tạo.
- `quantity`, `unit_price`, `total_amount` và `paid_amount` được kiểm tra giá trị số ở phía máy chủ.
- `total_amount = quantity * unit_price` được tính ở phía máy chủ.
- `paid_amount` phải nhất quán với trạng thái thanh toán/đơn hàng đã chọn.
- Khách hàng và đơn hàng của họ phải có cùng `user_id`.

## 3. Ràng buộc và chỉ mục cần có trong DDL

Đề mô tả tính duy nhất về mặt logic nhưng không cung cấp DDL có thể thực thi. Khi triển khai lược đồ phải xác định rõ:

- Khóa chính cho mọi bảng.
- Khóa ngoại cho `customers.user_id`, `customer_activities.user_id`, `customer_activities.customer_id`, `orders.user_id` và `orders.customer_id`.
- Khóa duy nhất ghép cho `(user_id, code)` và `(user_id, order_code)`.
- Tính duy nhất của email và số điện thoại khách hàng đã chuẩn hóa trong phạm vi người dùng.
- Chỉ mục hỗ trợ `user_id`, trạng thái/loại khách hàng, `created`, `next_contact_at`, `order_date`, `payment_status` và các phép nối theo khóa ngoại.
- Hành vi khi xóa khách hàng, hoạt động chăm sóc, đơn hàng và người dùng. Không dựa vào mặc định của cơ sở dữ liệu.

## 4. Ranh giới giao dịch

| Thao tác | Công việc phải thực hiện nguyên tử |
|---|---|
| Tạo/cập nhật khách hàng | Kiểm tra tính duy nhất, ghi khách hàng và đặt các trường chuyển đổi cùng nhau. |
| Thêm hoạt động chăm sóc | Thêm hoạt động và cập nhật `customers.next_contact_at`. |
| Xóa hoạt động chăm sóc | Xóa hoạt động và tính lại thời điểm liên hệ tiếp theo được lưu đệm. |
| Xóa khách hàng | Xác nhận không có đơn hàng, xóa hoạt động chăm sóc và xóa khách hàng. |
| Tạo/cập nhật đơn hàng | Kiểm tra quyền sở hữu, tính tổng tiền và cập nhật chuyển đổi khách hàng tiềm năng trong một giao dịch. |
| Nhập CSV | Kiểm tra bản xem trước, sau đó thêm/cập nhật tất cả các dòng được chấp nhận trong một giao dịch. |
| Đăng ký người dùng | Thêm người dùng và gửi email kích hoạt theo chiến lược xử lý lỗi gửi email đã chọn. |
| Quản trị viên đặt lại mật khẩu | Ngăn các thao tác đặt lại cạnh tranh và gửi thông tin đăng nhập mới theo chiến lược xử lý lỗi gửi email đã chọn. |

## 5. Yêu cầu dữ liệu mẫu

- Ít nhất hai người dùng đang hoạt động, có khách hàng, hoạt động chăm sóc và đơn hàng tách biệt.
- Khách hàng tiềm năng chưa có đơn hàng và khách hàng có nhiều đơn hàng chưa hủy.
- Đơn hàng đã hủy, thanh toán một phần và thanh toán đầy đủ.
- Hoạt động chăm sóc có ngày liên hệ tiếp theo trong quá khứ, hôm nay và tương lai.
- Dữ liệu trải dài ít nhất 12 tháng để kiểm tra mọi chuỗi báo cáo.
- Mã, email và số điện thoại giống nhau ở các người dùng khác nhau để chứng minh tính duy nhất trong phạm vi người dùng hoạt động đúng.
- Ít nhất một người dùng chưa kích hoạt đủ lâu để tác vụ xử lý theo lô có thể xóa.

## 6. Thiết kế cơ sở dữ liệu

Xem [Thiết kế cơ sở dữ liệu](../architectures/database-design.md) để biết mọi trường gốc, kiểu dữ liệu, quan hệ, khóa và chỉ mục. Thiết kế giữ nguyên cả năm bảng và các trường của đề, bao gồm trường gộp trạng thái thanh toán/hủy và quy tắc chuyển đổi của đề.

Hành vi khóa ngoại và tính duy nhất trong cơ sở dữ liệu được quy định tại đó. Các cột tiền giữ nguyên độ chính xác thập phân của đề; máy chủ áp dụng giới hạn tổng tiền 999,999,999,999 VND theo đề.
