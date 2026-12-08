# Phân công công việc và quy định làm việc nhóm

## 1. Công nghệ sử dụng

- **Frontend (UI/UX):** Vue.js.
- **Backend:** PHP.
- **Môi trường máy chủ:** XAMPP.
- **Quản lý mã nguồn:** Git và GitHub.

## 2. Phân công công việc

### A — Tài khoản và phân quyền (10 + 1)

**Phạm vi phụ trách:**

- Login, hai trang chủ và `auth.php`.
- Quản lý user: khóa, mở khóa, xóa, reset mật khẩu và gửi email.
- Đăng ký, kích hoạt tài khoản và `mail.php`.
- Hồ sơ và đổi mật khẩu.
- Nâng cao: cron xóa user chưa kích hoạt.

**Mốc hoàn thành:**

- **T2:** Login, phân quyền và khung trang chủ.
- **T4:** Đăng ký, kích hoạt, quên mật khẩu và quản lý user.
- **T5:** Hồ sơ người dùng.

### B — Khách hàng (8 + 4)

**Phạm vi phụ trách:**

- Schema và seed dữ liệu cho `customers`.
- Tìm kiếm khách hàng: bộ lọc, số đơn hàng và doanh thu.
- Đăng ký khách hàng.
- Sửa thông tin khách hàng.
- Chi tiết khách hàng: thông tin, các thẻ số liệu và bảng đơn hàng.
- Nâng cao: Export CSV và Import CSV.

**Mốc hoàn thành:**

- **T2:** Danh sách khách hàng cơ bản.
- **T4:** Đầy đủ bộ lọc, đăng ký, sửa và chi tiết khách hàng.

### C — Chăm sóc khách hàng, đơn hàng và báo cáo (10 + 2)

**Phạm vi phụ trách:**

- Đơn hàng: tìm kiếm và dòng tổng.
- Đăng ký đơn hàng.
- Sửa đơn hàng; tự chuyển lead trong transaction khi cần.
- Lịch sử chăm sóc trong trang chi tiết khách hàng.
- Báo cáo.
- Nhắc việc trên trang chủ.
- Nâng cao: Chart.js và popup.

**Mốc hoàn thành:**

- **T2:** Tìm kiếm đơn hàng cơ bản.
- **T4:** Đăng ký, sửa đơn hàng và chăm sóc khách hàng.
- **T5:** Báo cáo và nhắc việc.

## 3. Quy định coding và đặt tên

### 3.1. Language rules

- Code descriptions, API descriptions, function descriptions and technical documentation must be written in **English**.
- Coding conventions and naming rules must be written in **English**.
- Comments may be written in **Vietnamese** when they clarify business context or explain why an implementation is necessary.
- Comments should be concise and must not describe code that is already self-explanatory.

### 3.2. File and folder naming

- All file names and folder names must use **English**.
- Use lowercase `snake_case` for PHP files, database-related files and backend folders, for example `auth.php`, `mail.php` and `customer_orders`.
- Use the existing Vue.js naming convention consistently for frontend components, views and services.
- Do not use Vietnamese words, accents or spaces in file and folder names.

### 3.3. Code quality

- Follow the existing project structure and reuse shared helpers before creating new ones.
- Validate input at the API boundary and enforce authorization on the server side.
- Keep database writes that must succeed together inside a transaction.
- Use clear English names for variables, functions, classes, components and API fields.

## 4. Nguyên tắc làm việc

### 4.1. Quản lý mã nguồn

- Nghiêm cấm thực hiện `force push` trên nhánh `main`.
- Không được push trực tiếp lên nhánh `main`.
- Mọi thay đổi đối với nhánh `main` phải được thực hiện thông qua Pull Request (PR).
- Thành viên thực hiện công việc trên nhánh riêng trước khi tạo Pull Request.

### 4.2. Quy trình review và merge

- Thành viên được yêu cầu review Pull Request có trách nhiệm kiểm tra, đánh giá và phản hồi.
- Review phải đảm bảo tính chính xác, chất lượng mã nguồn và khả năng tích hợp với hệ thống.
- Pull Request chỉ được merge khi nhận được ít nhất **01 lượt Approval**.
- Người tạo Pull Request có trách nhiệm tiếp nhận phản hồi và xử lý các vấn đề được chỉ ra trong quá trình review.

### 4.3. Quy định về Issue và Pull Request

- Tiêu đề và nội dung của Issue, Pull Request phải được viết bằng **tiếng Việt**.
- Issue phải mô tả rõ yêu cầu, nhiệm vụ hoặc vấn đề cần giải quyết.
- Pull Request phải trình bày rõ các thay đổi đã thực hiện và liên kết với Issue tương ứng nếu có.

## 5. Trách nhiệm chung

- Chủ động thực hiện công việc được phân công và đảm bảo tiến độ.
- Phối hợp với các thành viên khác trong quá trình phát triển và tích hợp hệ thống.
- Chủ động thông báo khi gặp khó khăn hoặc phát sinh vấn đề ảnh hưởng đến tiến độ chung.
- Tuân thủ đầy đủ các nguyên tắc làm việc và coding convention đã thống nhất.
