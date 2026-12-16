# Tổng quan kiến trúc CRM

## 1. Trạng thái và phạm vi

- **Trạng thái:** kiến trúc mục tiêu để triển khai No03 CRM.
- **Nguồn:** `cuoi ky/No3_quan_ly_khach_hang_crm.md`.
- **Tham khảo giao diện:** HTML trong đề chỉ mang tính minh họa. Bố cục, kiểu trình bày, điều hướng và câu chữ thông báo không phải yêu cầu triển khai bắt buộc.
- **Nền tảng mã hiện tại:** `cuoi ky/final-api` chỉ chứa các hàm hỗ trợ PHP API dùng chung và ví dụ thông báo. Chưa triển khai xác thực, controller/model CRM, mã nguồn Vue và tác vụ xử lý theo lô. Lược đồ dữ liệu và dữ liệu mẫu đã có tại `database/schema.sql` và `database/seed.sql` (xem [database-setup.md](database-setup.md)).

## 2. Ranh giới hệ thống mục tiêu

```text
Giao diện Vue
    │ Yêu cầu JSON / tải lên multipart
    │ thông tin phiên + mã CSRF khi bật
    ▼
Controller PHP API
    │ phân quyền, kiểm tra dữ liệu, giao dịch
    ▼
Model PHP ─── Cơ sở dữ liệu MySQL
    │
    ├── Bộ tích hợp email để gửi thông báo kích hoạt/đặt lại mật khẩu
    └── Tác vụ PHP CLI để dọn người dùng chưa kích hoạt
```

Trình duyệt không được kết nối trực tiếp đến MySQL. API là ranh giới duy nhất được phép đọc hoặc thay đổi dữ liệu CRM.

### 2.1 Cấu trúc thư mục dự án mục tiêu

```text
project/
├── backend/
│   ├── app/
│   │   ├── common/
│   │   ├── controller/
│   │   └── model/
│   ├── batch/
│   └── web/
│       └── avatar/
├── frontend/
│   └── src/
│       ├── components/
│       ├── views/
│       │   ├── auth/
│       │   ├── admin/
│       │   ├── profile/
│       │   ├── customers/
│       │   ├── orders/
│       │   └── reports/
│       ├── services/
│       └── router/
├── database/
├── docs/
│   ├── architectures/
│   └── requirements/
└── .github/
    └── workflows/
```

Đây là cấu trúc thư mục dự kiến, chưa phải hệ thống tệp hiện tại. Bộ khung có sẵn tại `cuoi ky/final-api` sẽ làm nền tảng cho `backend/`; tên thư mục mục tiêu không có tiền tố `final`.

Tái sử dụng các hàm hỗ trợ trong bộ khung được cung cấp thay vì viết lại. Khi áp dụng cấu trúc này, cập nhật đồng bộ URL API, đường dẫn ảnh đại diện, liên kết kích hoạt và lệnh chạy tác vụ theo lô theo vị trí mới.

| Thư mục | Trách nhiệm |
|---|---|
| backend/app/common | Các hàm hỗ trợ cơ sở dữ liệu, JSON API, xác thực và gửi email dùng chung |
| backend/app/controller | Xử lý yêu cầu, phân quyền và kiểm tra dữ liệu đầu vào |
| backend/app/model | Truy vấn cơ sở dữ liệu, nhóm theo chức năng nghiệp vụ |
| backend/batch | Các tác vụ CLI |
| backend/web/avatar | Ảnh đại diện được tải lên |
| frontend/src/components | Các thành phần Vue dùng chung |
| frontend/src/views | Màn hình được nhóm theo chức năng nghiệp vụ |
| frontend/src/services | Bộ gọi API dùng chung và các lời gọi API |
| frontend/src/router | Các tuyến và điều hướng phía giao diện |
| database | Lược đồ SQL và dữ liệu mẫu |
| docs | Tài liệu yêu cầu, kiến trúc và làm việc nhóm |
| .github/workflows | Các quy trình CI |

Giữ cách tách controller/model của bộ khung trong `backend/app`. Nhóm màn hình và các lời gọi API theo chức năng nghiệp vụ được phân công; dự án này không cần thêm các lớp service/repository.

## 3. Các lớp và trách nhiệm

### 3.1 Giao diện Vue

- Triển khai các chức năng nghiệp vụ CRM và quy tắc phân quyền. Nhóm có thể điều chỉnh cách tổ chức và trình bày màn hình độc lập với bản minh họa HTML.
- Gọi các điểm cuối JSON thông qua một bộ gọi API dùng chung.
- Dùng `credentials: 'include'` để gửi cookie phiên khi giao diện và API chạy ở các nguồn cục bộ khác nhau.
- Chỉ dùng `multipart/form-data` cho điểm cuối tải ảnh đại diện/CSV; các điểm cuối JSON tiếp tục dùng `application/json`.
- Không gửi `user_id` làm căn cứ xác định quyền sở hữu; máy chủ lấy chủ sở hữu từ phiên.
- Kiểm tra dữ liệu trên giao diện để phản hồi cho người dùng, nhưng kết quả kiểm tra phía máy chủ là quyết định cuối cùng.

### 3.2 PHP API

- Khởi tạo xử lý lỗi, CORS và các tiêu đề phản hồi qua hàm hỗ trợ API dùng chung hiện có.
- Khởi động phiên trước khi đọc hoặc ghi trạng thái phiên.
- Kiểm tra quyền của người thực hiện và kiểm tra lại trạng thái người dùng ở mọi yêu cầu của người dùng.
- Kiểm tra dữ liệu đầu vào tại ranh giới tiếp nhận yêu cầu và dùng câu lệnh truy vấn chuẩn bị sẵn.
- Trả về cấu trúc phản hồi chung:

```json
{
  "success": true,
  "code": 200,
  "message": "...",
  "data": {},
  "errors": {}
}
```

- Xử lý tài nguyên của người dùng khác như không tìm thấy sau khi áp dụng điều kiện sở hữu `user_id = :uid`.

### 3.3 Model và cơ sở dữ liệu

- Model nhận các giá trị đã được kiểm tra và ID chủ sở hữu đã xác thực từ lớp controller/service.
- Model không đọc `$_GET`, `$_POST`, trạng thái phiên hoặc xuất JSON.
- Các thao tác ghi khách hàng, hoạt động chăm sóc và đơn hàng làm thay đổi nhiều bảng phải dùng một giao dịch cơ sở dữ liệu.
- Cơ sở dữ liệu bảo đảm tính duy nhất theo chủ sở hữu và hành vi khóa ngoại được định nghĩa trong `docs/requirements/data-model.md`.
- Kiểu dữ liệu đầy đủ của các trường, quan hệ, khóa và chỉ mục được định nghĩa trong [Thiết kế cơ sở dữ liệu](database-design.md). Giữ nguyên mọi trường của đề.

### 3.4 Bộ tích hợp email

- Bộ tích hợp email dùng chung xử lý thông báo kích hoạt và đặt lại mật khẩu do quản trị viên thực hiện.
- Cấu hình SMTP/nhà cung cấp lấy từ môi trường, không đặt trong mã nguồn.
- Phải quyết định cách xử lý khi gửi email thất bại trước khi triển khai giao dịch đăng ký/đặt lại mật khẩu.

### 3.5 Tác vụ CLI theo lô

- `delete_inactive_users.php` chỉ được gọi bằng PHP CLI.
- Dùng chung kết nối/cấu hình cơ sở dữ liệu nhưng không phụ thuộc trình duyệt/phiên.
- Ghi nhật ký thành công/thất bại và áp dụng chính sách xóa người dùng cuối cùng.

## 4. Xác thực và cách ly dữ liệu

Hai vai trò phiên được giữ tách biệt:

- `$_SESSION['user']` dành cho người dùng thông thường.
- `$_SESSION['admin']` dành cho quản trị viên.

Máy chủ phải từ chối truy cập chéo vai trò. Với mọi truy vấn khách hàng, hoạt động chăm sóc và đơn hàng:

1. Đọc ID người dùng đã xác thực từ phiên phía máy chủ.
2. Thêm điều kiện sở hữu vào truy vấn.
3. Khi ghi, kiểm tra các bản ghi liên quan thuộc cùng chủ sở hữu trong cùng giao dịch.
4. Không trả lỗi khác nhau giữa trường hợp “không tìm thấy” và “thuộc người dùng khác”.

## 5. Tổ chức các điểm cuối

Đặc tả nguồn dùng tên kiểu trang cũ như `report.php`, `customer_activity.php` và `activate.php`. Bộ khung dùng các tệp controller trong `app/controller`. Trước khi triển khai, chọn một quy ước:

- **Khuyến nghị:** giữ controller trong `app/controller`, cung cấp các tuyến API ổn định và để Vue phụ trách điều hướng.
- Ghi tên và phương thức điểm cuối trong một bảng ánh xạ chung; không để từng thành viên tự suy ra ở màn hình của mình.
- Dùng cấu trúc JSON hiện có cho mọi điểm cuối JSON.
- Dùng điểm cuối multipart riêng cho việc tải lên ảnh đại diện và CSV.

Tài liệu này chủ ý chưa đặt ra bảng tuyến cụ thể vì các điểm cuối đó chưa tồn tại trong bộ khung hiện tại.

## 6. Các luồng ghi chính

### Tạo/cập nhật khách hàng

Kiểm tra các giá trị liên hệ đã chuẩn hóa, lấy chủ sở hữu từ phiên, bảo đảm tính duy nhất trong phạm vi người dùng và cập nhật `converted_at` theo quy tắc của đề.

### Thêm/xóa hoạt động chăm sóc

Thêm/xóa hoạt động và tính lại `customers.next_contact_at` một cách nguyên tử. Phía máy khách không bao giờ cung cấp `user_id` làm căn cứ xác định quyền sở hữu.

### Tạo/cập nhật đơn hàng

Kiểm tra khách hàng thuộc người dùng hiện tại, tính `total_amount` trên máy chủ, giữ nguyên `order_code` khi cập nhật và cập nhật chuyển đổi khách hàng tiềm năng trong cùng giao dịch.

### Nhập CSV

Tải lên và xem trước mà không ghi cơ sở dữ liệu, hiển thị lỗi theo từng dòng, sau đó ghi tất cả các dòng được chấp nhận trong một giao dịch. Quy ước CSV phải được thống nhất với chức năng xuất trước khi triển khai.

## 7. Phân công nhóm

| Phạm vi | Phụ trách | Trách nhiệm tích hợp |
|---|---|---|
| Xác thực, phiên, phân quyền, email và tác vụ theo lô | A | Cung cấp hàm hỗ trợ xác thực và quy ước phiên. |
| Lược đồ khách hàng, dữ liệu mẫu, tạo/đọc/sửa/xóa khách hàng và CSV | B | Cung cấp các trường khách hàng và ràng buộc sở hữu. |
| Hoạt động chăm sóc, đơn hàng, báo cáo và nhắc việc | C | Cung cấp quy ước dữ liệu đơn hàng/báo cáo và sử dụng quy ước khách hàng. |
| Cấu trúc phản hồi chung và bộ gọi API phía giao diện | Cả nhóm | Thống nhất một lần; mọi thành viên dùng cùng quy ước. |

## 8. Quyết định giao diện cho mốc hiện tại

HTML trong đề là tài liệu tham khảo trực quan, không phải quy ước giao diện cố định. Nhóm có thể thay đổi bố cục, màu sắc, lựa chọn thành phần, điều hướng và câu chữ thông báo. Giữ nguyên các chức năng nghiệp vụ, kiểm tra đầu vào và cách ly dữ liệu bắt buộc. Tài liệu từng trang mô tả trách nhiệm chức năng; không yêu cầu sao chép bản minh họa chính xác từng điểm ảnh.

## 9. Các quyết định cần có trước khi triển khai

- Giữ nguyên trạng thái thanh toán, các trường chuyển đổi và công thức của đề; thiết kế cơ sở dữ liệu không thay đổi quy tắc nghiệp vụ.
- [ ] Chốt các tuyến API, luồng tải lên multipart và ranh giới điều hướng Vue/API.
- [ ] Quyết định cách xử lý CSRF cho yêu cầu dùng thông tin xác thực phiên.
- Kiểu dữ liệu, khóa, chỉ mục và hành vi khóa ngoại được quy định trong [Thiết kế cơ sở dữ liệu](database-design.md); DDL có thể thực thi sẽ được làm ở bước triển khai sau.
- [ ] Chốt cách xử lý lỗi gửi email và cấu hình môi trường.
