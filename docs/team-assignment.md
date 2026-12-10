# Phân công công việc và quy định làm việc nhóm

## 1. Công nghệ sử dụng

- **Frontend (UI/UX):** Vue.js.
- **Backend:** PHP.
- **Môi trường máy chủ:** XAMPP.
- **Quản lý mã nguồn:** Git và GitHub.

## 2. Phân công công việc

### A — Tài khoản và phân quyền (10 + 1)

**Phạm vi phụ trách:**

- Đăng nhập, hai trang chủ và `auth.php`.
- Quản lý người dùng: khóa, mở khóa, xóa, đặt lại mật khẩu và gửi email.
- Đăng ký, kích hoạt tài khoản và `mail.php`.
- Hồ sơ và đổi mật khẩu.
- Nâng cao: cron xóa người dùng chưa kích hoạt.

**Mốc hoàn thành:**

- **T2:** Đăng nhập, phân quyền và khung trang chủ.
- **T4:** Đăng ký, kích hoạt, quên mật khẩu và quản lý người dùng.
- **T5:** Hồ sơ người dùng.

### B — Khách hàng (8 + 4)

**Phạm vi phụ trách:**

- Lược đồ và dữ liệu mẫu cho `customers`.
- Tìm kiếm khách hàng: bộ lọc, số đơn hàng và doanh thu.
- Đăng ký khách hàng.
- Sửa thông tin khách hàng.
- Chi tiết khách hàng: thông tin, các thẻ số liệu và bảng đơn hàng.
- Nâng cao: Xuất CSV và nhập CSV.

**Mốc hoàn thành:**

- **T2:** Danh sách khách hàng cơ bản.
- **T4:** Đầy đủ bộ lọc, đăng ký, sửa và chi tiết khách hàng.

### C — Chăm sóc khách hàng, đơn hàng và báo cáo (10 + 2)

**Phạm vi phụ trách:**

- Đơn hàng: tìm kiếm và dòng tổng.
- Đăng ký đơn hàng.
- Sửa đơn hàng; tự chuyển khách hàng tiềm năng thành khách hàng trong giao dịch khi cần.
- Lịch sử chăm sóc trong trang chi tiết khách hàng.
- Báo cáo.
- Nhắc việc trên trang chủ.
- Nâng cao: Chart.js và cửa sổ bật lên.

**Mốc hoàn thành:**

- **T2:** Tìm kiếm đơn hàng cơ bản.
- **T4:** Đăng ký, sửa đơn hàng và chăm sóc khách hàng.
- **T5:** Báo cáo và nhắc việc.

## 3. Quy định viết mã và đặt tên

### 3.1. Quy định ngôn ngữ

- Mô tả mã nguồn, API, hàm và tài liệu kỹ thuật được viết bằng **tiếng Việt** theo yêu cầu tài liệu hiện tại của nhóm. Giữ nguyên các định danh kỹ thuật bằng tiếng Anh.
- Quy ước viết mã và quy tắc đặt tên được viết bằng **tiếng Việt**.
- Chú thích có thể viết bằng **tiếng Việt** khi giúp làm rõ ngữ cảnh nghiệp vụ hoặc giải thích lý do cần cách triển khai đó.
- Chú thích phải ngắn gọn và không mô tả lại đoạn mã vốn đã rõ nghĩa.

### 3.2. Đặt tên tệp và thư mục

- Mọi tên tệp và thư mục phải dùng **tiếng Anh**.
- Dùng `snake_case` viết thường cho tệp PHP, tệp liên quan cơ sở dữ liệu và thư mục phía máy chủ, ví dụ `auth.php`, `mail.php` và `customer_orders`.
- Sử dụng nhất quán quy ước đặt tên Vue.js hiện có cho các thành phần, màn hình và dịch vụ phía giao diện.
- Không dùng từ tiếng Việt, dấu tiếng Việt hoặc khoảng trắng trong tên tệp và thư mục.

### 3.3. Chất lượng mã nguồn

- Tuân theo cấu trúc dự án hiện có và tái sử dụng hàm hỗ trợ dùng chung trước khi tạo mới.
- Kiểm tra dữ liệu đầu vào tại ranh giới API và thực thi phân quyền ở phía máy chủ.
- Đặt các thao tác ghi cơ sở dữ liệu phải thành công cùng nhau trong một giao dịch.
- Đặt tên rõ ràng bằng tiếng Anh cho biến, hàm, lớp, thành phần và trường API.

## 4. Nguyên tắc làm việc

### 4.1. Quản lý mã nguồn

- Nghiêm cấm thực hiện `force push` trên nhánh `main`.
- Không được push trực tiếp lên nhánh `main`.
- Mọi thay đổi đối với nhánh `main` phải được thực hiện thông qua Pull Request (PR).
- Thành viên thực hiện công việc trên nhánh riêng trước khi tạo Pull Request.

### 4.2. Quy trình rà soát và hợp nhất

- Thành viên được yêu cầu rà soát Pull Request có trách nhiệm kiểm tra, đánh giá và phản hồi.
- Việc rà soát phải đảm bảo tính chính xác, chất lượng mã nguồn và khả năng tích hợp với hệ thống.
- Pull Request chỉ được hợp nhất khi nhận được ít nhất **01 lượt phê duyệt (Approval)**.
- Người tạo Pull Request có trách nhiệm tiếp nhận phản hồi và xử lý các vấn đề được chỉ ra trong quá trình rà soát.

### 4.3. Quy định về Issue và Pull Request

- Tiêu đề và nội dung của Issue, Pull Request phải được viết bằng **tiếng Việt**.
- Issue phải mô tả rõ yêu cầu, nhiệm vụ hoặc vấn đề cần giải quyết.
- Pull Request phải trình bày rõ các thay đổi đã thực hiện và liên kết với Issue tương ứng nếu có.

## 5. Trách nhiệm chung

- Chủ động thực hiện công việc được phân công và đảm bảo tiến độ.
- Phối hợp với các thành viên khác trong quá trình phát triển và tích hợp hệ thống.
- Chủ động thông báo khi gặp khó khăn hoặc phát sinh vấn đề ảnh hưởng đến tiến độ chung.
- Tuân thủ đầy đủ các nguyên tắc làm việc và quy ước viết mã đã thống nhất.
