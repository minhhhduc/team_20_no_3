<?php

require_once __DIR__ . '/api.php';

// Kiểm tra trường văn bản bắt buộc và độ dài tối đa.
function text_field(array $input, string $field, int $max, bool $trim = true): string
{
    $value = $input[$field] ?? '';
    if (!is_string($value) || !mb_check_encoding($value, 'UTF-8')) {
        throw new ApiException(422, 'Dữ liệu không hợp lệ.', [$field => 'Giá trị phải là chuỗi UTF-8.']);
    }
    $value = $trim ? trim($value) : $value;
    if ($value === '' || mb_strlen($value, 'UTF-8') > $max) {
        throw new ApiException(422, 'Vui lòng kiểm tra thông tin.', [$field => "Bắt buộc nhập, tối đa $max ký tự."]);
    }
    return $value;
}
