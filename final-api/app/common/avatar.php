<?php

require_once __DIR__ . '/api.php';
require_once __DIR__ . '/../../config.php';

// Kiểm tra dung lượng, phần mở rộng và nội dung ảnh.
function validate_avatar(array $file): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new ApiException(422, 'Không tải được ảnh đại diện.', ['avatar' => 'Ảnh không hợp lệ hoặc vượt quá 2MB.']);
    }
    $path = $file['tmp_name'] ?? '';
    if (!is_string($path) || !is_file($path) || filesize($path) > 2 * 1024 * 1024) {
        throw new ApiException(422, 'Ảnh không hợp lệ.', ['avatar' => 'Avatar không vượt quá 2MB.']);
    }
    $extension = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
    $types = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
    $image = @getimagesize($path);
    if (!isset($types[$extension]) || $types[$extension] !== $mime || !$image || $image['mime'] !== $mime) {
        throw new ApiException(422, 'Ảnh không hợp lệ.', ['avatar' => 'Avatar phải là ảnh jpg, jpeg, png hoặc gif.']);
    }
    return $extension === 'jpeg' ? 'jpg' : $extension;
}

// Đổi tên và lưu avatar vào thư mục cấu hình.
function store_avatar(array $file): string
{
    global $config;

    $extension = validate_avatar($file);
    $name = bin2hex(random_bytes(16)) . '.' . $extension;
    $directory = $config['paths']['avatars'];
    if (!is_dir($directory) && !mkdir($directory, 0770, true) && !is_dir($directory)) {
        throw new RuntimeException('Không tạo được thư mục ảnh đại diện.');
    }
    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $name)) {
        throw new RuntimeException('Không lưu được ảnh đại diện.');
    }
    return $name;
}

// Xóa avatar trong đúng thư mục đã cấu hình.
function delete_avatar(string $name): void
{
    global $config;

    if ($name === '') {
        return;
    }
    if (!preg_match('/\A[a-zA-Z0-9_-]+\.(?:jpg|jpeg|png|gif)\z/D', $name)) {
        error_log('Bỏ qua đường dẫn avatar không hợp lệ.');
        return;
    }
    $path = $config['paths']['avatars'] . '/' . $name;
    if (is_link($path)) {
        error_log('Bỏ qua avatar là liên kết.');
        return;
    }
    if (is_file($path) && !unlink($path)) {
        error_log('Không dọn được avatar: ' . $name);
    }
}
