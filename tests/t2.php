<?php

require_once __DIR__ . '/../final-api/app/common/auth.php';
require_once __DIR__ . '/../final-api/app/common/validation.php';
require_once __DIR__ . '/../final-api/app/common/db.php';
require_once __DIR__ . '/../final-api/app/model/auth.php';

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
$database = 'crm_t2_test_' . getmypid();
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
    $seed = file_get_contents(__DIR__ . '/../database/seed.sql');
    $db->exec(str_replace('USE crm;', "USE `$database`;", $seed));
    $model = new AuthModel($db);

    $lastLogin = $db->query('SELECT last_login FROM users WHERE id = 1')->fetchColumn();
    $user = $model->login('an@example.com', 'User@12345');
    check($user['role'] === 'user', 'Sai vai trò user.');
    check(!isset($user['password']), 'Không được trả hash mật khẩu.');
    check($db->query('SELECT last_login FROM users WHERE id = 1')->fetchColumn() !== $lastLogin, 'Chưa cập nhật last_login.');
    check($model->login('binh@example.com', 'User@12345')['role'] === 'user', 'User thứ hai không đăng nhập được.');
    $admin = $model->login('admin', 'Admin@12345');
    check($admin['role'] === 'admin', 'Admin mẫu không đăng nhập được.');
    fails(fn () => $model->login('an@example.com', 'Wrong@12345'), 403);
    fails(fn () => $model->login("' OR 1=1 --", 'User@12345'), 403);
    fails(fn () => $model->login('chua.kich.hoat@example.com', 'User@12345'), 403);
    fails(fn () => $model->login('khoa@example.com', 'User@12345'), 403);

    $statement = $db->prepare('UPDATE admins SET login_id = :login WHERE id = 1');
    $statement->execute(['login' => 'an@example.com']);
    fails(fn () => $model->login('an@example.com', 'Admin@12345'), 403);

    $_SESSION['user'] = $user;
    check(require_role($db, 'user')['id'] === $user['id'], 'Không đọc được user trong phiên.');
    fails(fn () => require_role($db, 'admin'), 403);
    $db->exec('UPDATE users SET status = 2 WHERE id = 1');
    fails(fn () => current_identity($db), 403);
    check(current_identity($db) === null, 'Phiên user bị khóa chưa được xóa.');
    fails(fn () => require_role($db, 'user'), 403);

    $_SESSION['admin'] = $admin;
    check(require_role($db, 'admin')['id'] === $admin['id'], 'Không đọc được admin trong phiên.');
    fails(fn () => require_role($db, 'user'), 403);
    $db->exec('UPDATE admins SET actived_flag = 0 WHERE id = 1');
    fails(fn () => current_identity($db), 403);
    check(current_identity($db) === null, 'Phiên admin vô hiệu chưa được xóa.');

    $_SERVER['HTTP_X_CSRF_TOKEN'] = 'invalid';
    fails(fn () => require_csrf(), 403);
    $_SERVER['HTTP_X_CSRF_TOKEN'] = $_SESSION['csrf_token'];
    require_csrf();
    $_SESSION['user'] = $user;
    $oldToken = $_SESSION['csrf_token'];
    clear_identity();
    check(current_identity($db) === null && $_SESSION['csrf_token'] !== $oldToken, 'Đăng xuất chưa xóa phiên hoặc đổi CSRF.');
    fails(fn () => text_field(['login' => []], 'login', 100), 422);
    fails(fn () => text_field(['login' => ''], 'login', 100), 422);

    echo "PASS: T2 seed, login, status, SQL injection, roles, session, logout, CSRF\n";
} finally {
    if ($created) {
        $db->exec("DROP DATABASE `$database`");
    }
    session_destroy();
}
