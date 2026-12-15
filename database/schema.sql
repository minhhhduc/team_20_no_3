-- Schema CRM (issue #6) - theo docs/architectures/database-design.md
-- 5 bảng, giữ nguyên 55 field: admins (7), users (13), customers (13),
-- customer_activities (8), orders (14).
-- Chạy: mysql -u root --default-character-set=utf8mb4 < database/schema.sql
-- Script chỉ tạo DB/bảng còn thiếu, KHÔNG xóa dữ liệu. Muốn xóa sạch thì chạy
-- database/reset.sql trước. Không có cơ chế migration: đổi cấu trúc bảng thì
-- phải reset rồi tạo lại.

CREATE DATABASE IF NOT EXISTS crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crm;

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------------
-- admins: độc lập với users, không có FK tới dữ liệu CRM
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  login_id VARCHAR(20) NOT NULL,
  password VARCHAR(64) NOT NULL,
  actived_flag TINYINT UNSIGNED NOT NULL DEFAULT 1,
  reset_password_token VARCHAR(100) NULL,
  updated DATETIME NOT NULL,
  created DATETIME NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admins_login_id (login_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- users
-- status: 0 = chưa kích hoạt, 1 = đang hoạt động, 2 = bị khóa
-- activation_token không UNIQUE vì được xóa thành '' sau khi kích hoạt
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  email VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(50) NOT NULL,
  avatar VARCHAR(250) NOT NULL DEFAULT '',
  status TINYINT UNSIGNED NOT NULL DEFAULT 0,
  activation_token VARCHAR(64) NOT NULL DEFAULT '',
  token_expired DATETIME NULL,
  last_login DATETIME NULL,
  reset_requested TINYINT UNSIGNED NOT NULL DEFAULT 0,
  reset_requested_at DATETIME NULL,
  updated DATETIME NOT NULL,
  created DATETIME NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email),
  KEY idx_users_created (created, id),
  KEY idx_users_status_created (status, created, id),
  KEY idx_users_reset_created (reset_requested, created, id),
  KEY idx_users_activation_token (activation_token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- customers
-- customer_type: 1 = lead (tiềm năng), 2 = customer (khách hàng)
-- email/phone lưu NULL khi không có để UNIQUE theo user_id vẫn cho phép nhiều dòng trống
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS customers (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  code VARCHAR(20) NOT NULL,
  name VARCHAR(100) NOT NULL,
  customer_type TINYINT UNSIGNED NOT NULL DEFAULT 1,
  email VARCHAR(100) NULL,
  phone VARCHAR(11) NULL,
  facebook_url VARCHAR(255) NULL,
  note TEXT NULL,
  next_contact_at DATETIME NULL,
  converted_at DATETIME NULL,
  updated DATETIME NOT NULL,
  created DATETIME NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_customers_user_code (user_id, code),
  UNIQUE KEY uq_customers_user_email (user_id, email),
  UNIQUE KEY uq_customers_user_phone (user_id, phone),
  UNIQUE KEY uq_customers_user_id (user_id, id),
  KEY idx_customers_user_type (user_id, customer_type),
  KEY idx_customers_user_created (user_id, created),
  KEY idx_customers_user_next_contact (user_id, next_contact_at),
  KEY idx_customers_user_converted (user_id, converted_at),
  CONSTRAINT fk_customers_user
    FOREIGN KEY (user_id) REFERENCES users (id)
    ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- customer_activities
-- activity_type: 1 = gọi điện, 2 = gặp mặt, 3 = nhắn tin, 4 = email, 5 = khác
-- FK ghép (user_id, customer_id) đảm bảo khách hàng cùng chủ sở hữu
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS customer_activities (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  customer_id INT UNSIGNED NOT NULL,
  activity_type TINYINT UNSIGNED NOT NULL,
  activity_at DATETIME NOT NULL,
  content VARCHAR(1000) NOT NULL,
  next_contact_at DATETIME NULL,
  created DATETIME NOT NULL,
  PRIMARY KEY (id),
  KEY idx_activities_user_customer_time (user_id, customer_id, activity_at, id),
  CONSTRAINT fk_activities_user
    FOREIGN KEY (user_id) REFERENCES users (id)
    ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT fk_activities_customer
    FOREIGN KEY (user_id, customer_id) REFERENCES customers (user_id, id)
    ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- orders
-- payment_status: 1 = chưa thanh toán, 2 = thanh toán một phần,
--                 3 = đã thanh toán, 4 = đã hủy
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  customer_id INT UNSIGNED NOT NULL,
  order_code VARCHAR(20) NOT NULL,
  order_date DATE NOT NULL,
  product_name VARCHAR(200) NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  unit_price DECIMAL(12,0) NOT NULL,
  total_amount DECIMAL(15,0) NOT NULL,
  payment_status TINYINT UNSIGNED NOT NULL DEFAULT 1,
  paid_amount DECIMAL(15,0) NOT NULL DEFAULT 0,
  note TEXT NULL,
  updated DATETIME NOT NULL,
  created DATETIME NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_orders_user_code (user_id, order_code),
  KEY idx_orders_user_customer_date (user_id, customer_id, order_date, id),
  KEY idx_orders_user_date (user_id, order_date, id),
  KEY idx_orders_user_status_date (user_id, payment_status, order_date),
  CONSTRAINT fk_orders_user
    FOREIGN KEY (user_id) REFERENCES users (id)
    ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT fk_orders_customer
    FOREIGN KEY (user_id, customer_id) REFERENCES customers (user_id, id)
    ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
