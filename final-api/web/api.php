<?php

require_once __DIR__ . '/../app/common/api.php';
require_once __DIR__ . '/../app/common/db.php';
require_once __DIR__ . '/../app/common/auth.php';
require_once __DIR__ . '/../app/controller/auth.php';
require_once __DIR__ . '/../app/controller/customers.php';

$origins = [];
if (isset($_SERVER['HTTP_HOST'])) {
    $scheme = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
    $origins[] = $scheme . '://' . $_SERVER['HTTP_HOST'];
}
api_init($origins);
start_session();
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
    case 'customers':
        customers_search(new CustomerModel($db), $db);
        break;
    default:
        throw new ApiException(404, 'Không tìm thấy chức năng.');
}
