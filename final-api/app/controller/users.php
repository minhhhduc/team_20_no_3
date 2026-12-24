<?php

require_once __DIR__ . '/../common/api.php';
require_once __DIR__ . '/../common/auth.php';
require_once __DIR__ . '/../common/mail.php';
require_once __DIR__ . '/../common/validation.php';
require_once __DIR__ . '/../model/user.php';

// Phân quyền admin và điều phối thao tác quản lý user.
function users_request(UserModel $model, PDO $db): void
{
    require_role($db, 'admin');
    $method = require_method(['GET', 'POST', 'DELETE']);
    if ($method === 'GET') {
        users_search($model);
        return;
    }
    $input = read_json_body();
    $id = positive_integer($input['id'] ?? null, 'id');
    if ($method === 'DELETE') {
        users_delete($model, $id);
        return;
    }
    $operation = $input['operation'] ?? '';
    if ($operation === 'status') {
        users_change_status($model, $id, $input);
        return;
    }
    if ($operation === 'reset_password') {
        users_reset_password($model, $id);
        return;
    }
    throw new ApiException(422, 'Thao tác không hợp lệ.');
}

// Kiểm tra bộ lọc và trả danh sách user phân trang.
function users_search(UserModel $model): void
{
    $query = $_GET;
    $page = positive_integer($query['page'] ?? 1, 'page');
    $perPage = positive_integer($query['per_page'] ?? 10, 'per_page');
    if ($page > 1000000) {
        throw new ApiException(422, 'Số trang vượt quá giới hạn.');
    }
    if (!in_array($perPage, [10, 20], true)) {
        throw new ApiException(422, 'Mỗi trang chỉ nhận 10 hoặc 20 dòng.');
    }
    $status = $query['status'] ?? '';
    $reset = $query['reset_requested'] ?? '0';
    if (!in_array($status, ['', '0', '1', '2'], true) || !in_array($reset, ['0', '1'], true)) {
        throw new ApiException(422, 'Bộ lọc không hợp lệ.');
    }
    $keyword = $query['q'] ?? '';
    if (!is_string($keyword) || !mb_check_encoding($keyword, 'UTF-8') || mb_strlen($keyword, 'UTF-8') > 100) {
        throw new ApiException(422, 'Từ khóa phải là chuỗi UTF-8, tối đa 100 ký tự.');
    }
    $filters = [
        'q' => trim($keyword),
        'status' => $status,
        'reset_requested' => $reset === '1',
    ];
    $results = $model->search($filters, [
        'page' => $page,
        'per_page' => $perPage,
        'offset' => ($page - 1) * $perPage,
    ]);
    json_response(true, '', $results);
}

// Xóa user khi thỏa điều kiện nghiệp vụ.
function users_delete(UserModel $model, int $id): void
{
    $model->delete($id);
    json_response(true, 'Đã xóa tài khoản.');
}

// Khóa hoặc mở khóa tài khoản theo trạng thái hiện tại.
function users_change_status(UserModel $model, int $id, array $input): void
{
    $expected = $input['expected_status'] ?? null;
    if (!in_array($expected, [1, 2], true)) {
        throw new ApiException(422, 'Trạng thái phải là hoạt động hoặc bị khóa.');
    }
    $model->changeStatus($id, $expected);
    json_response(true, 'Đã cập nhật trạng thái tài khoản.');
}

// Cấp lại mật khẩu cho user đã gửi yêu cầu.
function users_reset_password(UserModel $model, int $id): void
{
    $model->resetPassword($id, 'send_reset_email');
    json_response(true, 'Đã gửi mật khẩu mới tới email của người dùng.');
}
