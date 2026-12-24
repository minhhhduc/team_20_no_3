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

// Kiểm tra địa chỉ email được nhập.
function email_field(array $input): string
{
    $email = text_field($input, 'email', 100);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new ApiException(422, 'Vui lòng kiểm tra email.', ['email' => 'Email không đúng định dạng.']);
    }
    return $email;
}

// Kiểm tra mật khẩu mới và phần nhập lại.
function password_fields(array $input): string
{
    $password = text_field($input, 'password', 32, false);
    validate_password_strength($password);
    if ($password !== ($input['password_confirmation'] ?? null)) {
        throw new ApiException(422, 'Vui lòng kiểm tra mật khẩu.', ['password_confirmation' => 'Mật khẩu nhập lại không khớp.']);
    }
    return $password;
}

// Kiểm tra độ dài và bốn nhóm ký tự của mật khẩu.
function validate_password_strength(string $password): void
{
    $validLength = mb_strlen($password, 'UTF-8') >= 8 && strlen($password) <= 72;
    $hasNullByte = str_contains($password, "\0");
    $hasLowercase = preg_match('/[a-z]/', $password);
    $hasUppercase = preg_match('/[A-Z]/', $password);
    $hasNumber = preg_match('/[0-9]/', $password);
    $hasSpecialCharacter = preg_match('/[^\p{L}\p{N}\s]/u', $password);

    if (!$validLength || $hasNullByte || !$hasLowercase || !$hasUppercase || !$hasNumber || !$hasSpecialCharacter) {
        throw new ApiException(422, 'Vui lòng kiểm tra mật khẩu.', [
            'password' => 'Mật khẩu từ 8 đến 32 ký tự, có chữ thường, chữ hoa, số và ký tự đặc biệt.',
        ]);
    }
}

// Tạo mật khẩu ngẫu nhiên 10 ký tự đủ bốn nhóm.
function random_password(): string
{
    $groups = ['ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz', '0123456789', '!@#$%^&*()-_=+?'];
    $characters = [];
    foreach ($groups as $group) {
        $characters[] = $group[random_int(0, strlen($group) - 1)];
    }
    $alphabet = implode('', $groups);
    while (count($characters) < 10) {
        $characters[] = $alphabet[random_int(0, strlen($alphabet) - 1)];
    }
    for ($i = count($characters) - 1; $i > 0; $i--) {
        $j = random_int(0, $i);
        [$characters[$i], $characters[$j]] = [$characters[$j], $characters[$i]];
    }
    return implode('', $characters);
}

// Kiểm tra và lấy giá trị số nguyên dương.
function positive_integer(mixed $value, string $field): int
{
    if ((!is_int($value) && !is_string($value))
        || filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
        throw new ApiException(422, 'Invalid input.', [$field => 'Must be a positive integer.']);
    }
    return (int) $value;
}
