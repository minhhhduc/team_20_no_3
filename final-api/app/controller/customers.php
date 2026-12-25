<?php

require_once __DIR__ . '/../common/api.php';
require_once __DIR__ . '/../common/auth.php';
require_once __DIR__ . '/../model/customer.php';

// Phân quyền user và trả danh sách khách hàng của chính họ.
function customers_search(CustomerModel $model, PDO $db): void
{
    $user = require_role($db, 'user');
    require_method(['GET']);
    [$filters, $page, $perPage] = customer_search_input($_GET);
    json_response(true, '', $model->search($user['id'], $filters, $page, $perPage, date('Y-m-d')));
}

// Kiểm tra tham số tìm kiếm; không nhận user_id từ trình duyệt.
function customer_search_input(array $query): array
{
    $keyword = $query['q'] ?? '';
    if (!is_string($keyword) || !mb_check_encoding($keyword, 'UTF-8') || mb_strlen($keyword, 'UTF-8') > 100) {
        customer_filter_error('q', 'Từ khóa phải là chuỗi UTF-8, tối đa 100 ký tự.');
    }
    $type = $query['type'] ?? '';
    if (!in_array($type, ['', '1', '2'], true)) {
        customer_filter_error('type', 'Phân loại không hợp lệ.');
    }
    $needsCare = $query['needs_care'] ?? '0';
    if (!in_array($needsCare, ['0', '1'], true)) {
        customer_filter_error('needs_care', 'Bộ lọc cần chăm sóc không hợp lệ.');
    }
    $from = customer_date($query, 'created_from');
    $to = customer_date($query, 'created_to');
    if ($from !== '' && $to !== '' && $from > $to) {
        customer_filter_error('created_to', 'Đến ngày phải từ ngày bắt đầu trở đi.');
    }
    $page = filter_var($query['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000000]]);
    if ($page === false) {
        customer_filter_error('page', 'Số trang không hợp lệ.');
    }
    $perPage = filter_var($query['per_page'] ?? 10, FILTER_VALIDATE_INT);
    if (!in_array($perPage, [10, 20], true)) {
        customer_filter_error('per_page', 'Mỗi trang chỉ nhận 10 hoặc 20 dòng.');
    }

    $filters = [
        'q' => trim($keyword),
        'type' => $type === '' ? null : (int) $type,
        'created_from' => $from,
        'created_to' => $to,
        'needs_care' => $needsCare === '1',
    ];
    return [$filters, $page, $perPage];
}

// Đọc ngày dạng YYYY-MM-DD, cho phép bỏ trống.
function customer_date(array $query, string $field): string
{
    $value = $query[$field] ?? '';
    if ($value === '') {
        return '';
    }
    if (!is_string($value) || !preg_match('/\A(\d{4})-(\d{2})-(\d{2})\z/', $value, $parts)
        || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
        customer_filter_error($field, 'Ngày phải hợp lệ theo dạng YYYY-MM-DD.');
    }
    return $value;
}

// Báo lỗi bộ lọc theo từng trường.
function customer_filter_error(string $field, string $message): never
{
    throw new ApiException(422, $message, [$field => $message]);
}
