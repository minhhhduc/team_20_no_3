-- Dữ liệu mẫu CRM (issue #6). Chạy sau database/schema.sql trên database vừa tạo.
-- Chạy lại seed.sql sẽ lỗi trùng khóa chính; muốn làm lại từ đầu thì chạy
-- database/reset.sql rồi database/schema.sql.
-- Mật khẩu user mẫu: User@12345 (bcrypt). Mật khẩu admin mẫu: Admin@12345 (bcrypt).
-- Ngày tham chiếu của dữ liệu: 2026-12-15; dữ liệu trải 13 tháng 2025-12 -> 2026-12.
USE crm;
SET NAMES utf8mb4;

INSERT INTO admins (id, login_id, password, actived_flag, reset_password_token, updated, created) VALUES
(1, 'admin', '$2y$10$37wfsOD1w/ikmRLtT.GhLeQPNEI9eTVZIaYJShvbsABy5Pqxbo48G', 1, NULL, '2025-11-01 08:00:00', '2025-11-01 08:00:00');

INSERT INTO users (id, email, password, name, avatar, status, activation_token, token_expired, last_login, reset_requested, reset_requested_at, updated, created) VALUES
(1, 'an@example.com', '$2y$10$TOkb3ZMjhuH9mE5krRU43Od2i2sUfx6yAjwOEhmFJE3hRDwNM1T3u', 'Nguyễn Văn An', '', 1, '', NULL, '2026-12-14 08:30:00', 0, NULL, '2025-11-20 09:00:00', '2025-11-20 09:00:00'),
(2, 'binh@example.com', '$2y$10$TOkb3ZMjhuH9mE5krRU43Od2i2sUfx6yAjwOEhmFJE3hRDwNM1T3u', 'Trần Thị Bình', '', 1, '', NULL, '2026-12-13 14:10:00', 1, '2026-12-14 16:45:00', '2025-11-25 09:00:00', '2025-11-25 09:00:00'),
(3, 'chua.kich.hoat@example.com', '$2y$10$TOkb3ZMjhuH9mE5krRU43Od2i2sUfx6yAjwOEhmFJE3hRDwNM1T3u', 'Lê Chưa Kích Hoạt', '', 0, 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa', '2026-11-02 10:00:00', NULL, 0, NULL, '2026-11-01 10:00:00', '2026-11-01 10:00:00'),
(4, 'moi.dang.ky@example.com', '$2y$10$TOkb3ZMjhuH9mE5krRU43Od2i2sUfx6yAjwOEhmFJE3hRDwNM1T3u', 'Phạm Mới Đăng Ký', '', 0, 'bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb', '2026-12-15 20:00:00', NULL, 0, NULL, '2026-12-14 20:00:00', '2026-12-14 20:00:00'),
(5, 'khoa@example.com', '$2y$10$TOkb3ZMjhuH9mE5krRU43Od2i2sUfx6yAjwOEhmFJE3hRDwNM1T3u', 'Hoàng Bị Khóa', '', 2, '', NULL, '2026-10-01 09:00:00', 0, NULL, '2026-02-10 09:00:00', '2026-02-10 09:00:00');

INSERT INTO customers (id, user_id, code, name, customer_type, email, phone, facebook_url, note, next_contact_at, converted_at, updated, created) VALUES
(1, 1, 'KH00001', 'Công ty TNHH Minh Phát', 2, 'shared@example.com', '0901234567', NULL, 'Khách hàng lâu năm', '2026-12-20 09:00:00', '2025-12-20 10:00:00', '2025-12-01 09:00:00', '2025-12-01 09:00:00'),
(2, 1, 'KH00002', 'Cửa hàng Hoa Mai', 2, 'hoamai@example.com', '0902345678', NULL, NULL, '2026-12-18 10:00:00', '2026-01-15 10:00:00', '2025-12-20 09:00:00', '2025-12-20 09:00:00'),
(3, 1, 'KH00003', 'Nguyễn Thu Hà', 2, 'thuha@example.com', '0903456789', 'https://facebook.com/thuha.nguyen', NULL, NULL, '2026-04-12 10:00:00', '2026-03-05 09:00:00', '2026-03-05 09:00:00'),
(4, 1, 'KH00004', 'Lê Quốc Việt', 1, 'quocviet@example.com', '0904567890', NULL, 'Liên hệ quá hạn', '2026-12-10 09:00:00', NULL, '2026-09-15 09:00:00', '2026-09-15 09:00:00'),
(5, 1, 'KH00005', 'Trần Mỹ Linh', 1, 'mylinh@example.com', NULL, NULL, 'Hẹn gọi hôm nay', '2026-12-15 09:00:00', NULL, '2026-10-20 09:00:00', '2026-10-20 09:00:00'),
(6, 1, 'KH00006', 'Đỗ Anh Tuấn', 1, NULL, '0905678901', NULL, 'Hẹn gọi tuần sau', '2026-12-22 09:00:00', NULL, '2026-11-10 09:00:00', '2026-11-10 09:00:00'),
(7, 1, 'KH00007', 'Phạm Gia Bảo', 2, NULL, '0906789012', NULL, 'Chỉ có số điện thoại', NULL, '2026-08-05 10:00:00', '2026-07-01 09:00:00', '2026-07-01 09:00:00'),
(8, 1, 'KH00008', 'Vũ Ngọc Anh', 1, NULL, NULL, 'https://facebook.com/ngocanh.vu', 'Chỉ có Facebook', NULL, NULL, '2026-12-01 09:00:00', '2026-12-01 09:00:00'),
(9, 2, 'KH00001', 'Công ty CP Bình Minh', 2, 'shared@example.com', '0901234567', NULL, 'Trùng email/SĐT với KH của user 1', '2026-12-12 10:00:00', '2026-01-08 10:00:00', '2026-01-02 09:00:00', '2026-01-02 09:00:00'),
(10, 2, 'KH00002', 'Siêu thị Tân Tiến', 2, 'tantien@example.com', '0911111111', NULL, NULL, NULL, '2026-02-25 10:00:00', '2026-02-15 09:00:00', '2026-02-15 09:00:00'),
(11, 2, 'KH00003', 'Bùi Thanh Sơn', 1, 'thanhson@example.com', '0912222222', NULL, 'Khách tiềm năng, chưa có đơn', '2026-12-15 15:00:00', NULL, '2026-10-05 09:00:00', '2026-10-05 09:00:00'),
(12, 2, 'KH00004', 'Đặng Hải Yến', 2, 'haiyen@example.com', NULL, 'https://facebook.com/haiyen.dang', NULL, NULL, '2026-03-17 10:00:00', '2026-03-01 09:00:00', '2026-03-01 09:00:00'),
(13, 2, 'KH00005', 'Ngô Văn Long', 1, NULL, '0913333333', NULL, 'Cần gọi lại', '2026-12-25 09:00:00', NULL, '2026-11-20 09:00:00', '2026-11-20 09:00:00');

INSERT INTO customer_activities (id, user_id, customer_id, activity_type, activity_at, content, next_contact_at, created) VALUES
(1, 1, 1, 1, '2025-12-05 10:00:00', 'Gọi giới thiệu gói CRM cơ bản', '2025-12-15 10:00:00', '2025-12-05 10:00:00'),
(2, 1, 1, 2, '2026-02-01 14:00:00', 'Gặp trực tiếp chốt hợp đồng bảo trì', NULL, '2026-02-01 14:00:00'),
(3, 1, 1, 4, '2026-11-28 09:30:00', 'Gửi email báo giá gia hạn', '2026-12-20 09:00:00', '2026-11-28 09:30:00'),
(4, 1, 2, 1, '2026-01-10 11:00:00', 'Gọi tư vấn phần mềm kho', '2026-03-01 11:00:00', '2026-01-10 11:00:00'),
(5, 1, 2, 3, '2026-12-02 16:00:00', 'Nhắn tin nhắc thanh toán', '2026-12-18 10:00:00', '2026-12-02 16:00:00'),
(6, 1, 3, 4, '2026-03-10 08:45:00', 'Gửi tài liệu giới thiệu sản phẩm', NULL, '2026-03-10 08:45:00'),
(7, 1, 3, 1, '2026-10-12 15:20:00', 'Gọi xác nhận đơn', NULL, '2026-10-12 15:20:00'),
(8, 1, 4, 1, '2026-09-20 10:15:00', 'Gọi lần đầu, hẹn gọi lại', '2026-12-10 09:00:00', '2026-09-20 10:15:00'),
(9, 1, 5, 3, '2026-12-10 13:00:00', 'Nhắn tin hẹn gọi', '2026-12-15 09:00:00', '2026-12-10 13:00:00'),
(10, 1, 6, 1, '2026-12-12 09:00:00', 'Gọi giới thiệu dịch vụ', '2026-12-22 09:00:00', '2026-12-12 09:00:00'),
(11, 1, 7, 2, '2026-08-01 10:00:00', 'Gặp khảo sát nhu cầu', NULL, '2026-08-01 10:00:00'),
(12, 2, 9, 2, '2026-01-05 09:00:00', 'Gặp ký hợp đồng khung', NULL, '2026-01-05 09:00:00'),
(13, 2, 9, 1, '2026-11-15 10:00:00', 'Gọi nhắc công nợ', '2026-12-12 10:00:00', '2026-11-15 10:00:00'),
(14, 2, 10, 4, '2026-02-20 14:00:00', 'Gửi email báo giá', NULL, '2026-02-20 14:00:00'),
(15, 2, 11, 1, '2026-10-08 11:00:00', 'Gọi giới thiệu sản phẩm', '2026-12-15 15:00:00', '2026-10-08 11:00:00'),
(16, 2, 12, 3, '2026-03-10 10:30:00', 'Nhắn tin xác nhận lịch giao hàng', NULL, '2026-03-10 10:30:00'),
(17, 2, 13, 1, '2026-12-14 09:15:00', 'Gọi lần đầu', '2026-12-25 09:00:00', '2026-12-14 09:15:00'),
(18, 2, 13, 5, '2026-12-11 11:00:00', 'Nhắn qua Zalo, khách hẹn liên hệ lại sau Tết', NULL, '2026-12-11 11:00:00');

INSERT INTO orders (id, user_id, customer_id, order_code, order_date, product_name, quantity, unit_price, total_amount, payment_status, paid_amount, note, updated, created) VALUES
(1, 1, 1, 'DH000001', '2025-12-20', 'Gói tư vấn CRM cơ bản', 1, 5000000, 5000000, 3, 5000000, NULL, '2025-12-20 10:00:00', '2025-12-20 10:00:00'),
(2, 1, 2, 'DH000002', '2026-01-15', 'Phần mềm quản lý kho', 1, 4000000, 4000000, 3, 4000000, NULL, '2026-01-15 10:00:00', '2026-01-15 10:00:00'),
(3, 1, 1, 'DH000003', '2026-02-10', 'Phần mềm quản lý kho', 2, 3500000, 7000000, 3, 7000000, NULL, '2026-02-10 10:00:00', '2026-02-10 10:00:00'),
(4, 1, 2, 'DH000004', '2026-03-22', 'Máy quét mã vạch', 5, 850000, 4250000, 3, 4250000, NULL, '2026-03-22 10:00:00', '2026-03-22 10:00:00'),
(5, 1, 3, 'DH000005', '2026-04-12', 'Gói đào tạo nhân viên', 2, 1500000, 3000000, 3, 3000000, NULL, '2026-04-12 10:00:00', '2026-04-12 10:00:00'),
(6, 1, 1, 'DH000006', '2026-05-18', 'Bảo trì hệ thống', 3, 1200000, 3600000, 2, 1500000, 'Đã thanh toán đợt 1', '2026-05-18 10:00:00', '2026-05-18 10:00:00'),
(7, 1, 3, 'DH000007', '2026-06-30', 'Gói tư vấn CRM cơ bản', 1, 5000000, 5000000, 3, 5000000, NULL, '2026-06-30 10:00:00', '2026-06-30 10:00:00'),
(8, 1, 2, 'DH000008', '2026-07-07', 'Bảo trì hệ thống', 2, 1200000, 2400000, 2, 1000000, NULL, '2026-07-07 10:00:00', '2026-07-07 10:00:00'),
(9, 1, 7, 'DH000009', '2026-08-05', 'Máy in hóa đơn', 1, 2800000, 2800000, 3, 2800000, NULL, '2026-08-05 10:00:00', '2026-08-05 10:00:00'),
(10, 1, 1, 'DH000010', '2026-09-09', 'Nâng cấp phần mềm', 1, 6000000, 6000000, 1, 0, 'Chưa thanh toán', '2026-09-09 10:00:00', '2026-09-09 10:00:00'),
(11, 1, 3, 'DH000011', '2026-10-14', 'Bảo trì hệ thống', 1, 1200000, 1200000, 2, 600000, NULL, '2026-10-14 10:00:00', '2026-10-14 10:00:00'),
(12, 1, 1, 'DH000012', '2026-11-25', 'Gói tư vấn nâng cao', 1, 9000000, 9000000, 4, 0, 'Khách hủy đơn', '2026-11-25 10:00:00', '2026-11-25 10:00:00'),
(13, 1, 2, 'DH000013', '2026-12-01', 'Máy quét mã vạch', 3, 850000, 2550000, 1, 0, NULL, '2026-12-01 10:00:00', '2026-12-01 10:00:00'),
(14, 2, 9, 'DH000001', '2026-01-08', 'Hợp đồng khung dịch vụ', 1, 12000000, 12000000, 3, 12000000, NULL, '2026-01-08 10:00:00', '2026-01-08 10:00:00'),
(15, 2, 10, 'DH000002', '2026-02-25', 'Bộ thiết bị bán hàng', 2, 7500000, 15000000, 3, 15000000, NULL, '2026-02-25 10:00:00', '2026-02-25 10:00:00'),
(16, 2, 12, 'DH000003', '2026-03-17', 'Gói tư vấn CRM cơ bản', 1, 5000000, 5000000, 3, 5000000, NULL, '2026-03-17 10:00:00', '2026-03-17 10:00:00'),
(17, 2, 9, 'DH000004', '2026-04-02', 'Bảo trì hệ thống', 4, 1200000, 4800000, 3, 4800000, NULL, '2026-04-02 10:00:00', '2026-04-02 10:00:00'),
(18, 2, 10, 'DH000005', '2026-06-14', 'Phần mềm quản lý kho', 1, 4000000, 4000000, 3, 4000000, NULL, '2026-06-14 10:00:00', '2026-06-14 10:00:00'),
(19, 2, 9, 'DH000006', '2026-08-19', 'Nâng cấp phần mềm', 1, 6000000, 6000000, 2, 3000000, NULL, '2026-08-19 10:00:00', '2026-08-19 10:00:00'),
(20, 2, 10, 'DH000007', '2026-10-03', 'Gói tư vấn nâng cao', 1, 9000000, 9000000, 4, 0, 'Đơn bị hủy', '2026-10-03 10:00:00', '2026-10-03 10:00:00'),
(21, 2, 9, 'DH000008', '2026-11-11', 'Bảo trì hệ thống', 2, 1200000, 2400000, 1, 0, NULL, '2026-11-11 10:00:00', '2026-11-11 10:00:00'),
(22, 2, 12, 'DH000009', '2026-12-05', 'Máy in hóa đơn', 2, 2800000, 5600000, 2, 2000000, NULL, '2026-12-05 10:00:00', '2026-12-05 10:00:00');
