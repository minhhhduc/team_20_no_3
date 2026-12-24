<?php

require_once __DIR__ . '/../common/api.php';
require_once __DIR__ . '/../common/auth.php';
require_once __DIR__ . '/../common/validation.php';
require_once __DIR__ . '/../model/auth.php';

// Trả thông tin phiên đăng nhập và token CSRF.
function auth_session(PDO $db): void
{
    global $config;

    require_method(['GET']);
    json_response(true, '', [
        'identity' => current_identity($db),
        'csrf_token' => $_SESSION['csrf_token'],
        'login_at' => $_SESSION['login_at'] ?? null,
        'avatar_base_url' => $config['avatar_url'],
    ]);
}

// Xác thực tài khoản và thiết lập phiên đăng nhập.
function auth_login(AuthModel $model, PDO $db): void
{
    global $config;

    require_method(['POST']);
    $input = read_json_body();
    $login = text_field($input, 'login', 100);
    $password = text_field($input, 'password', 128, false);
    if (mb_strlen($login, 'UTF-8') < 4 || mb_strlen($password, 'UTF-8') < 8) {
        throw new ApiException(422, 'Login id tối thiểu 4 ký tự, mật khẩu tối thiểu 8 ký tự.');
    }
    $identity = $model->login($login, $password);
    clear_identity();
    $_SESSION[$identity['role']] = $identity;
    $_SESSION['login_at'] = date('Y-m-d H:i');
    // Đọc lại trạng thái sau xác thực để chặn khóa đồng thời.
    $identity = current_identity($db);
    json_response(true, 'Đăng nhập thành công.', [
        'identity' => $identity,
        'csrf_token' => $_SESSION['csrf_token'],
        'login_at' => $_SESSION['login_at'],
        'avatar_base_url' => $config['avatar_url'],
    ]);
}

// Xóa phiên đăng nhập và đổi token CSRF.
function auth_logout(): void
{
    require_method(['POST']);
    clear_identity();
    unset($_SESSION['registration']);
    json_response(true, 'Đã đăng xuất.', ['csrf_token' => $_SESSION['csrf_token']]);
}

// Ghi nhận yêu cầu cấp lại mật khẩu của người dùng.
function auth_forgot_password(AuthModel $model): void
{
    require_method(['POST']);
    limit_reset_requests();
    $model->requestReset(email_field(read_json_body()));
    json_response(true, 'Đã ghi nhận yêu cầu. Nếu email đã đăng ký, mật khẩu mới sẽ được gửi tới email sau khi quản trị viên xác nhận.');
}
