<?php

require_once __DIR__ . '/../common/api.php';
require_once __DIR__ . '/../common/auth.php';
require_once __DIR__ . '/../common/avatar.php';
require_once __DIR__ . '/../common/validation.php';
require_once __DIR__ . '/../common/mail.php';
require_once __DIR__ . '/../model/registration.php';

// Kiểm tra và giữ thông tin đăng ký để xác nhận.
function registration_preview(PDO $db): void
{
    require_method(['POST']);
    if (current_identity($db)) {
        throw new ApiException(409, 'Vui lòng đăng xuất trước khi đăng ký tài khoản.');
    }
    $input = read_json_body();
    $data = [
        'email' => email_field($input),
        'name' => text_field($input, 'name', 50),
        'password' => password_hash(password_fields($input), PASSWORD_BCRYPT),
    ];
    $model = new RegistrationModel($db);
    $model->checkEmail($data['email']);
    $_SESSION['registration'] = $data;
    json_response(true, '', ['email' => $data['email'], 'name' => $data['name']]);
}

// Kiểm tra avatar trước bước xác nhận đăng ký.
function registration_avatar_preview(PDO $db): void
{
    require_method(['POST']);
    if (current_identity($db)) {
        throw new ApiException(409, 'Vui lòng đăng xuất trước khi đăng ký tài khoản.');
    }
    validate_avatar($_FILES['avatar'] ?? []);
    json_response(true, 'Ảnh hợp lệ.');
}

// Lưu tài khoản đăng ký và gửi email kích hoạt.
function registration_store(RegistrationModel $model, PDO $db): void
{
    require_method(['POST']);
    if (current_identity($db) || !isset($_SESSION['registration'])) {
        throw new ApiException(409, 'Vui lòng nhập và xác nhận lại thông tin đăng ký.');
    }
    $data = $_SESSION['registration'];
    $data['avatar'] = '';
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
        $data['avatar'] = store_avatar($_FILES['avatar']);
    }
    try {
        $model->register($data, 'send_activation_email');
    } catch (Throwable $error) {
        delete_avatar($data['avatar']);
        throw $error;
    }
    unset($_SESSION['registration']);
    json_response(true, 'Đăng ký thành công. Email kích hoạt đã được gửi. Vui lòng kiểm tra hộp thư trong vòng 24 giờ.');
}

// Tiếp nhận token và kích hoạt tài khoản.
function registration_activate(RegistrationModel $model): void
{
    require_method(['POST']);
    $input = read_json_body();
    $model->activate(text_field($input, 'token', 64));
    json_response(true, 'Kích hoạt tài khoản thành công. Bạn có thể đăng nhập.');
}
