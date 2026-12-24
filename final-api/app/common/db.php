<?php

require_once __DIR__ . '/api.php';
require_once __DIR__ . '/../../config.php';

// Tạo và dùng chung kết nối PDO trong một request.
function db(): PDO
{
    global $config;
    // Dùng chung một kết nối trong mỗi request.
    static $connection = null;
    if ($connection instanceof PDO) {
        return $connection;
    }

    $database = $config['database'];
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $database['host'],
        $database['port'],
        $database['name']
    );

    $connection = new PDO($dsn, $database['username'], $database['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_STRINGIFY_FETCHES => false,
    ]);
    $connection->exec("SET time_zone = '+07:00'");
    return $connection;
}

// Khóa dòng người dùng để xử lý trong giao dịch.
function lock_user(PDO $db, int $id): array
{
    $statement = $db->prepare('SELECT * FROM users WHERE id = :id FOR UPDATE');
    $statement->execute(['id' => $id]);
    $user = $statement->fetch();
    if (!$user) {
        throw new ApiException(404, 'Không tìm thấy tài khoản.');
    }
    return $user;
}
