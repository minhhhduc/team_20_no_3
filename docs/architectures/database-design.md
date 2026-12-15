# Thiết kế cơ sở dữ liệu

## Phạm vi

Nguồn: phần cơ sở dữ liệu của `cuoi ky/No3_quan_ly_khach_hang_crm.md`.

Giữ nguyên cả năm bảng và mọi trường trong đề. Thiết kế này bổ sung quan hệ, khóa, chỉ mục và quy định kiểu dữ liệu. Không thêm trường, tách trạng thái thanh toán, thêm bảng thanh toán hoặc thay đổi quy tắc nghiệp vụ.

## Kiểu dữ liệu

Dùng InnoDB và `utf8mb4`. Mọi ID khóa chính và khóa ngoại dùng `INT UNSIGNED` để cột tham chiếu và cột được tham chiếu khớp nhau. Mọi `id` đều là khóa chính `AUTO_INCREMENT`.

Dùng `TINYINT UNSIGNED` cho các cờ trạng thái/loại có giá trị nhỏ trong đề. Dùng `INT UNSIGNED` cho số lượng. Độ rộng trong `int(10)`, `int(6)` và `int(1)` không phải phép kiểm tra số chữ số; giữ các giới hạn đầu vào của đề trong phần kiểm tra dữ liệu của ứng dụng.

Giữ nguyên độ dài chuỗi, độ chính xác thập phân và các trường ngày/ngày giờ của đề. Giá trị tiền dùng `DECIMAL`, không dùng số thực dấu phẩy động.

### admins — A / Đức

| Trường | Kiểu dữ liệu | Khóa / quan hệ |
|---|---|---|
| id | INT UNSIGNED | Khóa chính, AUTO_INCREMENT |
| login_id | VARCHAR(20) | Khóa duy nhất |
| password | VARCHAR(64) | — |
| actived_flag | TINYINT UNSIGNED | — |
| reset_password_token | VARCHAR(100) | — |
| updated | DATETIME | — |
| created | DATETIME | — |

Bảng quản trị viên vẫn tách biệt với người dùng. Trường mật khẩu giữ nguyên `VARCHAR(64)` theo đề; lược đồ này không suy diễn hoặc thay đổi cơ chế mật khẩu quản trị viên hiện có.

### users — A / Đức

| Trường | Kiểu dữ liệu | Khóa / quan hệ |
|---|---|---|
| id | INT UNSIGNED | Khóa chính, AUTO_INCREMENT |
| email | VARCHAR(100) | Khóa duy nhất |
| password | VARCHAR(255) | — |
| name | VARCHAR(50) | — |
| avatar | VARCHAR(250) | — |
| status | TINYINT UNSIGNED | Cột đầu của chỉ mục ghép với created |
| activation_token | VARCHAR(64) | Chỉ mục không duy nhất |
| token_expired | DATETIME | — |
| last_login | DATETIME | — |
| reset_requested | TINYINT UNSIGNED | Cột đầu của chỉ mục ghép với created |
| reset_requested_at | DATETIME | — |
| updated | DATETIME | — |
| created | DATETIME | Chỉ mục |

`activation_token` có chỉ mục không dùng UNIQUE: đề xóa giá trị thành chuỗi rỗng sau khi kích hoạt, nên nhiều người dùng đã kích hoạt có thể có cùng giá trị rỗng.

### customers — B / Giáp

| Trường | Kiểu dữ liệu | Khóa / quan hệ |
|---|---|---|
| id | INT UNSIGNED | Khóa chính, AUTO_INCREMENT |
| user_id | INT UNSIGNED | Khóa ngoại tới users.id; cột đầu của khóa ghép |
| code | VARCHAR(20) | Duy nhất cùng user_id |
| name | VARCHAR(100) | — |
| customer_type | TINYINT UNSIGNED | Chỉ mục cùng user_id |
| email | VARCHAR(100) | Cho phép NULL; duy nhất cùng user_id |
| phone | VARCHAR(11) | Cho phép NULL; duy nhất cùng user_id |
| facebook_url | VARCHAR(255) | — |
| note | TEXT | — |
| next_contact_at | DATETIME | Chỉ mục cùng user_id |
| converted_at | DATETIME | Chỉ mục cùng user_id |
| updated | DATETIME | — |
| created | DATETIME | Chỉ mục cùng user_id |

Lưu email/số điện thoại khách hàng không được cung cấp dưới dạng NULL theo đề. Cách này cho phép nhiều khách hàng không có giá trị đó, đồng thời bảo đảm các giá trị được cung cấp là duy nhất trong phạm vi một người dùng. Số điện thoại vẫn là chuỗi để giữ số 0 ở đầu.

### customer_activities — C / Hiếu

| Trường | Kiểu dữ liệu | Khóa / quan hệ |
|---|---|---|
| id | INT UNSIGNED | Khóa chính, AUTO_INCREMENT |
| user_id | INT UNSIGNED | Khóa ngoại tới users.id; cột đầu của khóa ngoại ghép |
| customer_id | INT UNSIGNED | Khóa ngoại ghép tới customers |
| activity_type | TINYINT UNSIGNED | — |
| activity_at | DATETIME | Chỉ mục cùng user_id, customer_id và id |
| content | VARCHAR(1000) | — |
| next_contact_at | DATETIME | — |
| created | DATETIME | — |

### orders — C / Hiếu

| Trường | Kiểu dữ liệu | Khóa / quan hệ |
|---|---|---|
| id | INT UNSIGNED | Khóa chính, AUTO_INCREMENT |
| user_id | INT UNSIGNED | Khóa ngoại tới users.id; cột đầu của khóa ghép |
| customer_id | INT UNSIGNED | Khóa ngoại ghép tới customers |
| order_code | VARCHAR(20) | Duy nhất cùng user_id |
| order_date | DATE | Chỉ mục cùng user_id và id |
| product_name | VARCHAR(200) | — |
| quantity | INT UNSIGNED | — |
| unit_price | DECIMAL(12,0) | — |
| total_amount | DECIMAL(15,0) | — |
| payment_status | TINYINT UNSIGNED | Chỉ mục cùng user_id và order_date |
| paid_amount | DECIMAL(15,0) | — |
| note | TEXT | — |
| updated | DATETIME | — |
| created | DATETIME | — |

`payment_status` giữ đủ bốn giá trị 1..4 của đề, bao gồm hủy. Việc kiểm tra tổng tiền và thanh toán vẫn thuộc trách nhiệm ứng dụng theo đề.

## Giá trị liệt kê

Đề quy định trực tiếp hai trường dưới đây; số và thứ tự phải giữ đúng đề:

| Trường | Giá trị |
|---|---|
| `customer_activities.activity_type` | 1 = gọi điện, 2 = gặp mặt, 3 = nhắn tin, 4 = email, 5 = khác |
| `orders.payment_status` | 1 = chưa thanh toán (mặc định), 2 = thanh toán một phần, 3 = đã thanh toán, 4 = đã hủy |

Hai trường còn lại do nhóm thống nhất: `users.status` 0 = chưa kích hoạt, 1 = hoạt động, 2 = bị khóa; `customers.customer_type` 1 = lead, 2 = customer. Cơ sở dữ liệu lưu số; nhãn hiển thị thuộc giao diện. Thay đổi ánh xạ phải sửa đồng bộ `database/schema.sql`, `database/seed.sql` và code.

## Quan hệ

```mermaid
erDiagram
    users ||--o{ customers : "sở hữu"
    users ||--o{ customer_activities : "sở hữu"
    users ||--o{ orders : "sở hữu"
    customers ||--o{ customer_activities : "có"
    customers ||--o{ orders : "có"
```

`admins` độc lập và không có quan hệ khóa ngoại với các bản ghi nghiệp vụ CRM.

### Khóa ngoại

| Bảng | Cột | Tham chiếu | ON DELETE | ON UPDATE |
|---|---|---|---|---|
| customers | user_id | users(id) | RESTRICT | RESTRICT |
| customer_activities | user_id | users(id) | RESTRICT | RESTRICT |
| customer_activities | user_id, customer_id | customers(user_id, id) | CASCADE | RESTRICT |
| orders | user_id | users(id) | RESTRICT | RESTRICT |
| orders | user_id, customer_id | customers(user_id, id) | RESTRICT | RESTRICT |

Các khóa ngoại ghép ngăn việc ghép ID khách hàng với ID của người dùng khác. Chỉ dùng khóa ngoại đơn `customer_id -> customers.id` không thể bảo đảm quan hệ đó.

RESTRICT khi xóa người dùng giữ đúng quy tắc của đề: không thể xóa người dùng đang có khách hàng. Đơn hàng chặn xóa khách hàng, kể cả đơn đã hủy. Hoạt động chăm sóc được xóa dây chuyền khi xóa khách hàng đủ điều kiện, phù hợp quy tắc dọn hoạt động chăm sóc của đề. ID và quyền sở hữu được giữ ổn định.

## Khóa duy nhất

| Bảng | Tên khóa | Cột | Mục đích |
|---|---|---|---|
| admins | uq_admins_login_id | login_id | Tên đăng nhập quản trị viên duy nhất |
| users | uq_users_email | email | Email đăng nhập người dùng duy nhất |
| customers | uq_customers_user_code | user_id, code | Mã khách hàng duy nhất trong phạm vi một người dùng |
| customers | uq_customers_user_email | user_id, email | Email được cung cấp duy nhất trong phạm vi một người dùng |
| customers | uq_customers_user_phone | user_id, phone | Số điện thoại được cung cấp duy nhất trong phạm vi một người dùng |
| customers | uq_customers_user_id | user_id, id | Khóa được tham chiếu bởi các khóa ngoại ghép tới khách hàng |
| orders | uq_orders_user_code | user_id, order_code | Mã đơn hàng duy nhất trong phạm vi một người dùng |

Khóa ghép chứa ID khách hàng hỗ trợ ràng buộc quan hệ; `id` vẫn là khóa chính của bảng. Các khóa này không thêm trường nào.

## Chỉ mục không duy nhất

| Bảng | Tên chỉ mục | Cột | Hỗ trợ |
|---|---|---|---|
| users | idx_users_created | created, id | Danh sách người dùng dành cho quản trị viên |
| users | idx_users_status_created | status, created, id | Lọc trạng thái và tác vụ xóa người dùng chưa kích hoạt |
| users | idx_users_reset_created | reset_requested, created, id | Lọc yêu cầu đặt lại mật khẩu đang chờ |
| users | idx_users_activation_token | activation_token | Tra cứu kích hoạt |
| customers | idx_customers_user_type | user_id, customer_type | Lọc phân loại khách hàng |
| customers | idx_customers_user_created | user_id, created | Lọc ngày tạo và báo cáo khách hàng theo tháng |
| customers | idx_customers_user_next_contact | user_id, next_contact_at | Nhắc chăm sóc |
| customers | idx_customers_user_converted | user_id, converted_at | Báo cáo chuyển đổi theo tháng |
| customer_activities | idx_activities_user_customer_time | user_id, customer_id, activity_at, id | Khóa ngoại ghép, lịch sử khách hàng và hoạt động chăm sóc mới nhất |
| orders | idx_orders_user_customer_date | user_id, customer_id, order_date, id | Khóa ngoại ghép và danh sách đơn hàng của khách hàng |
| orders | idx_orders_user_date | user_id, order_date, id | Danh sách đơn hàng và báo cáo theo tháng |
| orders | idx_orders_user_status_date | user_id, payment_status, order_date | Lọc thanh toán và nhắc đơn hàng chưa thanh toán |

Chỉ mục ghép bắt đầu bằng `user_id` cũng hỗ trợ các khóa ngoại người dùng một cột tương ứng; không thêm chỉ mục chỉ có user_id trùng lặp nếu không có nhu cầu riêng. Thiết kế này không bảo đảm tìm kiếm chuỗi con như `LIKE '%keyword%'` sẽ sử dụng chỉ mục.

## Trạng thái triển khai

Tài liệu này quy định thiết kế cơ sở dữ liệu. Lược đồ và dữ liệu mẫu đã được triển khai tại `database/schema.sql` và `database/seed.sql` (xem [database-setup.md](database-setup.md)). Giữ nguyên mọi trường gốc: admins (7), users (13), customers (13), customer_activities (8), orders (14).
