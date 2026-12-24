<?php

require_once __DIR__ . '/api.php';
require_once __DIR__ . '/../../config.php';

// Khởi tạo phiên đăng nhập và token CSRF.
function start_session(): void
{
    global $config;

    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    $directory = $config['paths']['sessions'];
    if (!is_dir($directory) && !mkdir($directory, 0770, true) && !is_dir($directory)) {
        throw new RuntimeException('Không tạo được thư mục phiên đăng nhập.');
    }
    session_save_path($directory);
    session_name('crm_session');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    session_start();
    $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
}

// Kiểm tra token CSRF trước thao tác ghi dữ liệu.
function require_csrf(): void
{
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        throw new ApiException(403, 'Phiên yêu cầu không hợp lệ. Vui lòng tải lại trang.');
    }
}

// Xóa danh tính đăng nhập và đổi mã phiên.
function clear_identity(): void
{
    unset($_SESSION['user'], $_SESSION['admin'], $_SESSION['login_at']);
    session_regenerate_id(true);
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Lấy danh tính đăng nhập theo vai trò trong phiên.
function current_identity(PDO $db): ?array
{
    if (isset($_SESSION['user'])) {
        $_SESSION['user'] = read_user_session($db, $_SESSION['user']['id']);
        return $_SESSION['user'];
    }
    if (isset($_SESSION['admin'])) {
        $_SESSION['admin'] = read_admin_session($db, $_SESSION['admin']['id']);
        return $_SESSION['admin'];
    }
    return null;
}

// Đọc lại người dùng và kiểm tra trạng thái phiên.
function read_user_session(PDO $db, int $id): array
{
    $query = $db->prepare('SELECT id, email, name, avatar, status FROM users WHERE id = :id');
    $query->execute(['id' => $id]);
    $user = $query->fetch();
    if (!$user || $user['status'] !== 1) {
        clear_identity();
        throw new ApiException(403, 'Tài khoản không còn hoạt động. Vui lòng đăng nhập lại.');
    }
    unset($user['status']);
    $user['role'] = 'user';
    return $user;
}

// Đọc lại quản trị viên và kiểm tra trạng thái phiên.
function read_admin_session(PDO $db, int $id): array
{
    $query = $db->prepare('SELECT id, login_id FROM admins WHERE id = :id AND actived_flag = 1');
    $query->execute(['id' => $id]);
    $admin = $query->fetch();
    if (!$admin) {
        clear_identity();
        throw new ApiException(403, 'Tài khoản không còn hoạt động. Vui lòng đăng nhập lại.');
    }
    $admin['role'] = 'admin';
    return $admin;
}

// Chặn truy cập khi vai trò đăng nhập không phù hợp.
function require_role(PDO $db, string $role): array
{
    $identity = current_identity($db);
    if (!$identity || $identity['role'] !== $role) {
        throw new ApiException(403, 'Bạn không có quyền truy cập chức năng này.');
    }
    return $identity;
}

// Giới hạn yêu cầu quên mật khẩu trong mỗi phiên.
function limit_reset_requests(): void
{
    $now = time();
    $attempts = array_filter($_SESSION['reset_attempts'] ?? [], fn ($at) => $at > $now - 600);
    if (count($attempts) >= 5) {
        throw new ApiException(429, 'Vui lòng thử lại sau.');
    }
    $attempts[] = $now;
    $_SESSION['reset_attempts'] = $attempts;
}
