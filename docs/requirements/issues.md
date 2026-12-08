# Các lỗi mâu thuẫn và bất hợp lý trong đề CRM

Chỉ ghi quy định xung đột hoặc cho kết quả sai khi làm đúng theo đề. Không coi SQL, index, foreign key, endpoint hay các chi tiết nhóm phải tự thiết kế là lỗi chỉ vì đề chưa mô tả.

Nguồn: `cuoi ky/No3_quan_ly_khach_hang_crm.md`. Số dòng thuộc bản nguồn hiện tại; tên mục giúp tra lại khi số dòng thay đổi. Hướng xử lý dưới đây là đề xuất, chưa phải quyết định thay đề.

## 1. Tỷ lệ chuyển đổi có thể vượt 100%

**Vị trí:** No14 — Báo cáo, thẻ Tỷ lệ chuyển đổi, dòng 1369.

**Dẫn chứng nguyên văn trong đề** (trích đoạn):

Dòng 1369:

> COUNT customers có converted_at trong kỳ / Khách hàng mới × 100

Đề lấy số khách có `converted_at` trong kỳ chia số khách có `created` trong kỳ. Tử số và mẫu số không cùng nhóm khách.

**Ví dụ:** tháng này tạo 2 khách mới nhưng chuyển đổi 10 lead từ tháng trước. Kết quả là 500%. Nếu không tạo khách mới thì mẫu số bằng 0 dù vẫn có chuyển đổi.

**Vì sao là lỗi:** công thức không đo tỷ lệ chuyển đổi của một nhóm lead như tên gọi. Chặn kết quả ở 100% không sửa được vấn đề.

**Đề xuất:** chọn một nhóm lead theo ngày tạo và tính số đã chuyển đổi trong chính nhóm đó, với thời điểm quan sát rõ ràng; hoặc đổi tên chỉ số nếu giữ công thức cũ.

## 2. converted_at đếm cả bản ghi chưa từng chuyển từ Lead

**Vị trí:** khái niệm chuyển đổi dòng 25; bảng `customers` dòng 84; INSERT khách hàng dòng 781; Import CSV dòng 1023.

**Dẫn chứng nguyên văn trong đề** (trích đoạn):

Dòng 84:

> Thời điểm Lead → Khách hàng (báo cáo chuyển đổi); NULL nếu còn là Lead

Dòng 781:

> Thêm mới với phân loại Khách hàng: thời điểm hiện tại.

Dòng 1023:

> INSERT customers (user_id = :uid, created = NOW(), converted_at = NOW() nếu type = customer)

Cột được định nghĩa là thời điểm Lead chuyển thành Customer, nhưng tạo trực tiếp Customer hoặc import `type=customer` cũng gán `NOW()`.

**Ví dụ:** import 100 khách cũ đã mua từ trước vào hôm nay. Báo cáo ghi nhận 100 lượt chuyển đổi hôm nay dù không có lead nào vừa chuyển đổi.

**Vì sao là lỗi:** dữ liệu lưu không phản ánh sự kiện mà báo cáo tuyên bố đo lường.

**Đề xuất:** phân biệt chuyển đổi thực tế với tạo/import khách đã mua; hoặc đổi định nghĩa chỉ số thành số khách được ghi nhận là Customer.

## 3. File Export không đáp ứng điều kiện Import

**Vị trí:** No6 — Export CSV, dòng 682 và 690; No10 — Import CSV, dòng 985 và bảng định dạng dòng 993–999.

**Dẫn chứng nguyên văn trong đề** (trích đoạn):

Dòng 682:

> Tệp xuất ra dùng lại được để Import.

Dòng 690:

> code, name, type (lead / customer), email, phone, facebook, note, order_count, revenue, next_contact_at, created — 7 cột đầu giống tệp mẫu Import

Dòng 985:

> Dòng đầu đúng tiêu đề tệp mẫu

Export tuyên bố dùng lại được để Import nhưng xuất 11 cột. Import yêu cầu tiêu đề đúng tệp mẫu chỉ có 7 cột.

**Hậu quả:** file vừa export bị từ chối ở bước kiểm tra tiêu đề nếu làm đúng cả hai quy định.

**Đề xuất:** cho Import nhận header 7 hoặc 11 cột và bỏ qua cột thống kê; hoặc chỉ export 7 cột cho mục đích nhập lại.

## 4. Chống CSV injection làm thay đổi dữ liệu khi nhập lại

**Vị trí:** No6 — Export CSV, dòng 691; yêu cầu nhập lại ở dòng 682.

**Dẫn chứng nguyên văn trong đề** (trích đoạn):

Dòng 682:

> Tệp xuất ra dùng lại được để Import.

Dòng 691:

> Ô bắt đầu bằng = + - @ thì thêm dấu ' ở đầu (tên, ghi chú do người dùng nhập tự do)

Export thêm dấu nháy đơn trước ô bắt đầu bằng `=`, `+`, `-`, `@`. Nhập nguyên giá trị đó sẽ làm dữ liệu khác bản gốc.

**Ví dụ:** tên `=ABC` trở thành `'=ABC` sau export/import. Bỏ mọi dấu nháy đơn đầu chuỗi cũng không đúng vì dữ liệu gốc có thể đã chứa dấu này.

**Vì sao là lỗi:** quy tắc hiện tại không bảo toàn giá trị khi dùng file export để nhập lại.

**Đề xuất:** tách file phục vụ bảng tính khỏi file trao đổi dữ liệu, hoặc thiết kế escape có thể đảo ngược. Vẫn phải bảo vệ người mở file bằng bảng tính.

## 5. Mã khách hàng khi sửa vừa bắt buộc vừa được để trống

**Vị trí:** No8 — trường Mã khách hàng dòng 814; bảng UPDATE dòng 873.

**Dẫn chứng nguyên văn trong đề** (trích đoạn):

Dòng 814:

> Không bắt buộc khi thêm (bắt buộc khi sửa)

Dòng 873:

> giá trị của item "Mã khách hàng"; để trống thì mã tự sinh

Validation ghi mã bắt buộc khi sửa. Bảng UPDATE lại ghi để trống thì tự sinh.

**Hậu quả:** cùng một biểu mẫu có hai hành vi trái nhau: từ chối mã trống hoặc chấp nhận để sinh mã mới.

**Đề xuất:** chỉ áp dụng tự sinh khi thêm mới, bỏ hướng dẫn đó khỏi UPDATE.

## 6. Bảng sửa đơn hàng chứa hướng dẫn của thao tác thêm mới

**Vị trí:** No13 — bảng UPDATE, dòng 1325.

**Dẫn chứng nguyên văn trong đề** (trích đoạn):

Dòng 1325:

> Thêm mới: tự sinh DH + 6 chữ số = số lớn nhất trong các mã của user + 1 (không sửa)

Dòng `order_code` trong UPDATE vẫn ghi “Thêm mới: tự sinh … (không sửa)”.

**Vì sao là lỗi:** hướng dẫn copy-paste đặt sai thao tác; sinh lại mã khi UPDATE sẽ trái yêu cầu không sửa mã.

**Đề xuất:** ghi giữ nguyên mã hiện tại và bỏ `order_code` khỏi các giá trị cần cập nhật.

## 7. Transaction không tự bảo đảm MAX + 1 không trùng

**Vị trí:** Đối chiếu nghiệp vụ dòng 144; mã khách hàng dòng 717; mã đơn hàng dòng 1220.

**Dẫn chứng nguyên văn trong đề** (trích đoạn):

Dòng 144:

> Sinh mã trong transaction để 2 request cùng lúc không ra trùng mã.

Dòng 717:

> hệ thống tự sinh KH + 5 chữ số = số lớn nhất trong các mã KHxxxxx của user + 1.

Dòng 1220:

> Thêm mới: tự sinh DH + 6 chữ số = số lớn nhất trong các mã của user + 1 (không sửa)

Đề nói sinh mã trong transaction để hai request không ra cùng mã, nhưng thuật toán được nêu là lấy mã lớn nhất cộng 1.

**Ví dụ:** hai transaction cùng đọc mã lớn nhất là `KH00010`; cả hai tính ra `KH00011`. Chỉ bọc transaction không loại được tình huống này.

**Vì sao là lỗi:** bảo đảm được tuyên bố không suy ra từ thuật toán. UNIQUE chặn lưu trùng nhưng một request vẫn thất bại nếu không xử lý xung đột.

**Đề xuất:** UNIQUE theo user kèm retry có giới hạn, hoặc khóa một bản ghi cấp số theo user.

## 8. Thêm chăm sóc cũ nhưng luôn đưa lên đầu lịch sử

**Vị trí:** No9 — sắp theo `activity_at` giảm dần dòng 929; thêm vào đầu bảng dòng 958; quy tắc ghi đè hẹn dòng 148.

**Dẫn chứng nguyên văn trong đề** (trích đoạn):

Dòng 929:

> sắp activity_at giảm dần

Dòng 958:

> thêm dòng mới vào đầu bảng lịch sử

Dòng 148:

> Thêm lần chăm sóc mới thì ghi đè hẹn cũ.

Dòng 958:

> chỉ khi activity_at là lần chăm sóc mới nhất.

Đề cho nhập thời điểm chăm sóc trong quá khứ nhưng mọi lần thêm đều đưa dòng mới lên đầu. Tổng quan còn nói ghi đè hẹn mỗi lần thêm, trong khi dòng 958 chỉ cập nhật hẹn nếu bản ghi thực sự mới nhất theo `activity_at`.

**Ví dụ:** đã có lần chăm sóc ngày 10, sau đó bổ sung lần ngày 5. Đưa ngày 5 lên đầu sai thứ tự; lấy hẹn từ ngày 5 cũng sai quy tắc lấy hẹn của lần mới nhất.

**Đề xuất:** sắp lại theo thời điểm chăm sóc và chỉ cập nhật hẹn khi bản ghi mới thực sự mới nhất.

## 9. Tháng không phát sinh khách mới không có nghĩa lũy kế bằng 0

**Vị trí:** No14 — biểu đồ lũy kế dòng 1382; quy định tháng không có dữ liệu trả 0 dòng 150 và 1389.

**Dẫn chứng nguyên văn trong đề** (trích đoạn):

Dòng 1382:

> Số khách hàng có created ≤ cuối tháng (= số trước kỳ + cộng dồn khách hàng mới)

Dòng 1389:

> Tháng không có dữ liệu vẫn hiển thị với giá trị 0 (PHP tạo sẵn mảng đủ các tháng rồi mới đổ số liệu vào).

Công thức lũy kế đếm khách tạo trước cuối tháng, nhưng quy định chung yêu cầu tháng không có dữ liệu nhận giá trị 0.

**Ví dụ:** tháng 1 có 10 khách, tháng 2 không thêm khách. Lũy kế tháng 2 phải là 10; áp dụng điền 0 cho mọi chuỗi sẽ sai.

**Đề xuất:** chỉ điền 0 cho số phát sinh trong tháng; chuỗi lũy kế giữ số cộng dồn từ trước.

## 10. Bước xác nhận đăng ký hướng dẫn hiển thị lại mật khẩu

**Vị trí:** No3 — Xác nhận thông tin đăng ký, dòng 449–450.

**Dẫn chứng nguyên văn trong đề** (trích đoạn):

Dòng 449:

> | 2 | Mật khẩu | Nhãn hiển thị | Giá trị đã nhập ở bước NHẬP THÔNG TIN |

Dòng 450:

> | 3 | Nhập lại mật khẩu | Nhãn hiển thị | Giá trị đã nhập ở bước NHẬP THÔNG TIN |

Mật khẩu và nhập lại mật khẩu được mô tả là nhãn hiển thị giá trị đã nhập. Làm nguyên văn sẽ đưa mật khẩu ra màn hình xác nhận.

**Vì sao không hợp lý:** mật khẩu được che ở bước nhập nhưng bị lộ cho người đứng cạnh hoặc ảnh chụp ở bước xác nhận.

**Đề xuất:** bỏ hai dòng này hoặc chỉ hiển thị ký hiệu che.

## 11. Thông báo sai tài khoản/mật khẩu không thống nhất

**Vị trí:** No1 — bảng validation dòng 170; xử lý đăng nhập dòng 201–207.

**Dẫn chứng nguyên văn trong đề** (trích đoạn):

Dòng 170:

> login id và password không đúng

Dòng 207:

> thông báo sai luôn là “Tài khoản hoặc mật khẩu không đúng.”

Bảng validation dùng “login id và password không đúng”, còn xử lý yêu cầu thông báo sai luôn là “Tài khoản hoặc mật khẩu không đúng.”

**Vì sao là lỗi:** cùng tình huống có hai thông báo được chỉ định khác nhau. Đây là lỗi nhất quán nhỏ.

**Đề xuất:** dùng một thông báo thống nhất.

## Các nhận định đã loại khỏi danh sách lỗi

- **Tạo Customer bằng tay:** đề đã ghi “hoặc user tự đánh dấu”; việc chọn Customer không tự mâu thuẫn. Vấn đề ở cách ghi nhận conversion.
- **Đã hủy nằm trong payment_status:** tên cột chưa chuẩn nhưng giá trị và cách dùng đã định nghĩa, chấp nhận được cho project nhỏ.
- **CSV dùng type/facebook, DB dùng customer_type/facebook_url:** ánh xạ tên khác nhau là bình thường.
- **UPDATE ghi lại user_id từ session:** dư thừa nhưng không tự chuyển chủ nếu truy vấn đã lọc đúng owner; không đồng nghĩa nhận owner từ client.
- **Thiếu SQL, index, FK, endpoint, cấu hình mail, upload hay CSRF:** là phần nhóm tự thiết kế, không phải mâu thuẫn chỉ vì đề không ghi hết.
- **Đã thu nhóm theo ngày đặt đơn và báo cáo đổi khi sửa/xóa:** là giới hạn mô hình hiện tại, không tự là lỗi theo định nghĩa đề.
- **Popup, CSV, Chart.js và batch xuất hiện trong đặc tả:** phân công đã xác định NC làm sau BB, không có nghĩa tất cả đều bắt buộc.
- **Admin dùng cơ chế mật khẩu cũ:** chưa biết cơ chế cụ thể nên không đủ căn cứ kết luận hash đang yếu chỉ từ varchar(64).
- **Version PHP/Node/Vue:** không xét theo yêu cầu của nhóm.

Các trường hợp như một dòng CSV trùng nhiều khách, đổi Customer lại Lead hay giữ file tạm cần nhóm tự chọn cách xử lý; không được ghi thành lỗi chắc chắn chỉ vì thiếu hướng dẫn chi tiết.
