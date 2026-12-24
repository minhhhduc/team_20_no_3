<?php

require_once __DIR__ . '/../final-api/app/common/auth.php';
require_once __DIR__ . '/../final-api/app/common/validation.php';
require_once __DIR__ . '/../final-api/app/common/db.php';
require_once __DIR__ . '/../final-api/app/model/auth.php';
require_once __DIR__ . '/../final-api/app/common/mail.php';
require_once __DIR__ . '/../final-api/app/model/registration.php';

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
    echo "PASS: đăng ký, email trùng, token, đăng ký lại và rollback email\n";
} finally {
    if ($created) {
        $db->exec("DROP DATABASE `$database`");
    }
    session_destroy();
}
