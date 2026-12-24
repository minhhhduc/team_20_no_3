<?php

require_once __DIR__ . '/../app/common/api.php';
require_once __DIR__ . '/../app/common/db.php';
require_once __DIR__ . '/../app/common/auth.php';
require_once __DIR__ . '/../app/controller/auth.php';
require_once __DIR__ . '/../app/controller/registration.php';
require_once __DIR__ . '/../app/controller/users.php';

$origins = [];
if (isset($_SERVER['HTTP_HOST'])) {
    $scheme = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
    $origins[] = $scheme . '://' . $_SERVER['HTTP_HOST'];
}
api_init($origins);
start_session();
if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 3 * 1024 * 1024) {
    throw new ApiException(413, 'Avatar không vượt quá 2MB.');
}
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (!in_array($method, ['GET', 'HEAD', 'OPTIONS'], true)) {
    require_csrf();
}
$action = $_GET['action'] ?? 'session';
if (!is_string($action)) {
    throw new ApiException(400, 'Chức năng không hợp lệ.');
}
$db = db();
switch ($action) {
    case 'session':
        auth_session($db);
        break;
    case 'login':
        auth_login(new AuthModel($db), $db);
        break;
    case 'logout':
        auth_logout();
        break;
    case 'registration_preview':
        registration_preview($db);
        break;
    case 'registration_avatar_preview':
        registration_avatar_preview($db);
        break;
    case 'register':
        registration_store(new RegistrationModel($db), $db);
        break;
    case 'activate':
        registration_activate(new RegistrationModel($db));
        break;
    case 'forgot_password':
        auth_forgot_password(new AuthModel($db));
        break;
    case 'users':
        users_request(new UserModel($db), $db);
        break;
    default:
        throw new ApiException(404, 'Không tìm thấy chức năng.');
}
