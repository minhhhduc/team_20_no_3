<?php

require_once __DIR__ . '/../final-api/app/common/auth.php';
require_once __DIR__ . '/../final-api/app/common/validation.php';
require_once __DIR__ . '/../final-api/app/common/db.php';
require_once __DIR__ . '/../final-api/app/model/auth.php';
require_once __DIR__ . '/../final-api/app/common/mail.php';
require_once __DIR__ . '/../final-api/app/model/registration.php';
require_once __DIR__ . '/../final-api/app/model/user.php';

// Dừng kiểm thử nếu điều kiện không đúng.
function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

// Kiểm tra thao tác bị từ chối với đúng mã lỗi.
function fails(callable $action, int $status): void
{
    try {
        $action();
    } catch (ApiException $error) {
        check($error->status === $status, 'Sai mã lỗi.');
        return;
    }
    throw new RuntimeException('Thao tác phải bị từ chối.');
}

start_session();
$settings = $config['database'];
$db = new PDO(
    'mysql:host=' . $settings['host'] . ';port=' . $settings['port'] . ';charset=utf8mb4',
    $settings['username'],
    $settings['password'],
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_STRINGIFY_FETCHES => false,
    ]
);
$database = 'crm_t4_test_' . getmypid();
$created = false;
try {
    $db->exec("CREATE DATABASE `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $created = true;
    $schema = file_get_contents(__DIR__ . '/../database/schema.sql');
    $schema = str_replace(
        ['CREATE DATABASE IF NOT EXISTS crm ', 'USE crm;'],
        ["CREATE DATABASE IF NOT EXISTS `$database` ", "USE `$database`;"],
        $schema
    );
    $db->exec($schema);
    $registration = new RegistrationModel($db);
    $auth = new AuthModel($db);
    $password = password_fields(['password' => 'Password@123', 'password_confirmation' => 'Password@123']);
    $data = [
        'email' => 'test@example.com',
        'name' => 'Người thử',
        'password' => password_hash($password, PASSWORD_BCRYPT),
        'avatar' => '',
    ];
    $token = '';
    // Giữ token email thử nghiệm để kiểm tra kích hoạt.
    $send = function (array $user, string $value) use (&$token): void {
        $token = $value;
    };
    $registration->checkEmail($data['email']);
    $registration->register($data, $send);
    check(strlen($token) === 64, 'Token phải có 64 ký tự.');
    fails(fn () => $registration->checkEmail($data['email']), 422);
    fails(fn () => $registration->register($data, $send), 422);
    fails(fn () => $auth->login($data['email'], $password), 403);
    $registration->activate($token);
    check($auth->login($data['email'], $password)['role'] === 'user', 'Kích hoạt chưa cho phép đăng nhập.');
    fails(fn () => $registration->activate($token), 422);

    $data['email'] = 'expired@example.com';
    $registration->register($data, $send);
    $expiredToken = $token;
    $db->exec("UPDATE users SET created = NOW() - INTERVAL 2 DAY, token_expired = NOW() - INTERVAL 1 DAY WHERE email = 'expired@example.com'");
    fails(fn () => $registration->activate($expiredToken), 422);
    $registration->checkEmail($data['email']);
    $registration->register($data, $send);
    check($token !== $expiredToken, 'Đăng ký lại phải tạo token mới.');
    $registration->activate($token);

    $data['email'] = 'mail-failed@example.com';
    try {
        $registration->register($data, fn () => throw new RuntimeException('Email thử nghiệm bị lỗi.'));
        throw new LogicException('Phải từ chối khi gửi email lỗi.');
    } catch (RuntimeException $error) {
        check($error->getMessage() === 'Email thử nghiệm bị lỗi.', 'Sai lỗi gửi email.');
    }
    check($db->query("SELECT COUNT(*) FROM users WHERE email = 'mail-failed@example.com'")->fetchColumn() === 0, 'Email lỗi phải hoàn tác user.');
    fails(fn () => password_fields(['password' => 'password123', 'password_confirmation' => 'password123']), 422);
    fails(fn () => email_field(['email' => 'invalid']), 422);
    $users = new UserModel($db);
    $identity = $auth->login('test@example.com', 'Password@123');
    $id = $identity['id'];
    $auth->requestReset('test@example.com');
    $oldHash = $db->query("SELECT password FROM users WHERE id = $id")->fetchColumn();
    try {
        $users->resetPassword($id, fn () => throw new RuntimeException('Email reset bị lỗi.'));
        throw new LogicException('Reset phải báo lỗi gửi email.');
    } catch (RuntimeException $error) {
        check($error->getMessage() === 'Email reset bị lỗi.', 'Sai lỗi reset.');
    }
    $stored = $db->query("SELECT password, reset_requested FROM users WHERE id = $id")->fetch();
    check($stored['password'] === $oldHash && $stored['reset_requested'] === 1, 'Reset lỗi phải giữ mật khẩu và cờ yêu cầu.');
    $users->resetPassword($id, $send);
    check(strlen($token) === 10, 'Mật khẩu cấp lại phải có 10 ký tự.');
    validate_password_strength($token);
    check($auth->login('test@example.com', $token)['id'] === $id, 'Không đăng nhập được bằng mật khẩu cấp lại.');
    fails(fn () => $users->resetPassword($id, $send), 409);

    $result = $users->search(['q' => 'test@example.com', 'status' => '1', 'reset_requested' => false], ['page' => 1, 'per_page' => 10, 'offset' => 0]);
    check($result['pagination']['total'] === 1 && count($result['items']) === 1, 'Tìm kiếm/phân trang không đúng.');
    $_SESSION['user'] = $identity;
    fails(fn () => require_role($db, 'admin'), 403);
    $users->changeStatus($id, 1);
    fails(fn () => current_identity($db), 403);
    $users->changeStatus($id, 2);
    $db->exec("INSERT INTO customers (user_id, code, name, created, updated) VALUES ($id, 'KH00001', 'Khách', NOW(), NOW())");
    fails(fn () => $users->delete($id), 409);
    $emptyUser = $db->query("SELECT id FROM users WHERE email = 'expired@example.com'")->fetchColumn();
    $users->delete($emptyUser);
    check($db->query("SELECT COUNT(*) FROM users WHERE id = $emptyUser")->fetchColumn() === 0, 'Không xóa được user chưa có khách hàng.');

    $_SESSION['reset_attempts'] = [];
    for ($i = 0; $i < 5; $i++) {
        limit_reset_requests();
    }
    fails(fn () => limit_reset_requests(), 429);
    echo "PASS: đăng ký, kích hoạt, quản lý user, reset và rollback email\n";
} finally {
    if ($created) {
        $db->exec("DROP DATABASE `$database`");
    }
    session_destroy();
}
