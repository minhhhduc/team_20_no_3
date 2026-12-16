-- Chỉ nâng cấp hash SHA-256 cũ của tài khoản mẫu admin; không đổi mật khẩu đăng nhập.
-- Không thay đổi tài khoản đã có mật khẩu riêng. Chạy một lần trên DB crm đang dùng.
USE crm;

UPDATE admins
SET password = '$2y$10$37wfsOD1w/ikmRLtT.GhLeQPNEI9eTVZIaYJShvbsABy5Pqxbo48G', updated = NOW()
WHERE login_id = 'admin'
  AND password = '6f2cb9dd8f4b65e24e1c3f3fa5bc57982349237f11abceacd45bbcb74d621c25';
