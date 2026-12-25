<?php

require_once __DIR__ . '/../final-api/app/common/db.php';
require_once __DIR__ . '/../final-api/app/controller/customers.php';
require_once __DIR__ . '/../database/seed_data.php';

// Dừng kiểm thử nếu điều kiện không đúng.
function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

// Kiểm tra tham số sai bị từ chối đúng trường.
function rejects(array $query, string $field): void
{
    try {
        customer_search_input($query);
    } catch (ApiException $error) {
        check($error->status === 422 && isset($error->errors[$field]), "Sai lỗi cho $field.");
        return;
    }
    throw new RuntimeException("Tham số $field sai phải bị từ chối.");
}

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
$database = 'crm_customers_test_' . getmypid();
$created = false;
try {
    $db->exec("CREATE DATABASE `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $created = true;
    $schema = str_replace(
        ['CREATE DATABASE IF NOT EXISTS crm ', 'USE crm;'],
        ["CREATE DATABASE IF NOT EXISTS `$database` ", "USE `$database`;"],
        file_get_contents(__DIR__ . '/../database/schema.sql')
    );
    $db->exec($schema);
    seed_data($db);

    // Dữ liệu riêng của bài kiểm thử, gắn với user mới để số liệu cố định.
    $db->exec("INSERT INTO users (id, email, password, name, status, updated, created)
        VALUES (900, 'owner@test.local', 'x', 'Owner', 1, NOW(), NOW())");
    $db->exec("INSERT INTO customers (id, user_id, code, name, customer_type, email, phone, next_contact_at, updated, created) VALUES
        (900, 900, 'T1', 'Alpha 100%', 2, 'alpha@test.local', '0990000001', '2030-05-10 23:59:59', NOW(), '2030-01-01 00:00:00'),
        (901, 900, 'T2', 'Beta_x', 1, 'beta@test.local', '0990000002', '2030-05-11 00:00:00', NOW(), '2030-01-31 23:59:59'),
        (902, 900, 'T3', 'Gamma', 1, NULL, '0990000003', NULL, NOW(), '2030-02-01 00:00:00')");
    $db->exec("INSERT INTO orders (user_id, customer_id, order_code, order_date, product_name, quantity, unit_price, total_amount, payment_status, updated, created) VALUES
        (900, 900, 'A', '2030-01-02', 'p', 1, 100, 100, 1, NOW(), NOW()),
        (900, 900, 'B', '2030-01-02', 'p', 1, 200, 200, 2, NOW(), NOW()),
        (900, 900, 'C', '2030-01-02', 'p', 1, 300, 300, 3, NOW(), NOW()),
        (900, 900, 'D', '2030-01-02', 'p', 1, 999, 999, 4, NOW(), NOW()),
        (900, 901, 'E', '2030-01-02', 'p', 1, 50, 50, 1, NOW(), NOW())");

    $model = new CustomerModel($db);
    // Tìm kiếm với tham số giống request thật.
    $search = function (array $query = [], int $userId = 900) use ($model): array {
        [$filters, $page, $perPage] = customer_search_input($query);
        return $model->search($userId, $filters, $page, $perPage, '2030-05-10');
    };
    $ids = fn (array $query) => array_column($search($query)['items'], 'id');

    $all = $search();
    check(array_column($all['items'], 'id') === [902, 901, 900], 'Sai danh sách hoặc thứ tự.');
    check($all['pagination']['total'] === 3, 'Sai tổng số khách.');
    check($all['summary'] === ['order_count' => 4, 'revenue' => 650], 'Tổng phải loại đơn hủy.');
    check($all['items'][2]['order_count'] === 3 && $all['items'][2]['revenue'] === 600, 'Sai số đơn/doanh thu.');
    check($all['items'][0]['order_count'] === 0 && $all['items'][0]['revenue'] === 0, 'Khách chưa có đơn phải là 0.');

    foreach ([1, 2] as $userId) {
        $result = $search(['per_page' => '20'], $userId);
        $owned = $db->query("SELECT id FROM customers WHERE user_id = $userId ORDER BY created DESC, id DESC LIMIT 20")
            ->fetchAll(PDO::FETCH_COLUMN);
        check(array_column($result['items'], 'id') === $owned, 'Lộ khách của user khác.');
        $expected = $db->query("SELECT COUNT(*) AS order_count, SUM(total_amount) AS revenue FROM orders
            WHERE user_id = $userId AND payment_status <> 4")->fetch();
        check($result['summary']['order_count'] === (int) $expected['order_count']
            && $result['summary']['revenue'] === (int) $expected['revenue'], 'Sai tổng theo user.');
    }
    check($ids(['q' => 'shared@example.com']) === [], 'Tìm được khách của user khác.');
    check($search(['user_id' => '1'])['pagination']['total'] === 3, 'Không được nhận user_id từ request.');

    check($ids(['q' => ' t2 ']) === [901], 'Sai tìm theo mã.');
    check($ids(['q' => 'gamm']) === [902], 'Sai tìm theo tên.');
    check($ids(['q' => 'alpha@']) === [900], 'Sai tìm theo email.');
    check($ids(['q' => '000003']) === [902], 'Sai tìm theo số điện thoại.');
    check($ids(['q' => '%']) === [900] && $ids(['q' => '_']) === [901], 'Ký tự đại diện phải tìm nguyên văn.');
    check($ids(['q' => "' OR 1=1 --"]) === [], 'Từ khóa không được chèn SQL.');
    check($ids(['type' => '1']) === [902, 901] && $ids(['type' => '2']) === [900], 'Sai lọc phân loại.');
    check($ids(['created_from' => '2030-01-31']) === [902, 901], 'Sai biên từ ngày.');
    check($ids(['created_to' => '2030-01-31']) === [901, 900], 'Sai biên đến ngày.');
    check($ids(['created_from' => '2030-01-01', 'created_to' => '2030-01-01']) === [900], 'Sai lọc một ngày.');
    check($ids(['needs_care' => '1']) === [900], 'Sai lọc cần chăm sóc.');
    check($search(['type' => '2'])['summary'] === ['order_count' => 3, 'revenue' => 600], 'Tổng phải theo bộ lọc.');
    check($search(['q' => 'none'])['summary'] === ['order_count' => 0, 'revenue' => 0], 'Kết quả rỗng phải là 0.');

    $insert = $db->prepare("INSERT INTO customers (user_id, code, name, updated, created)
        VALUES (900, :code, 'Page', NOW(), '2029-01-01 00:00:00')");
    for ($i = 1; $i <= 8; $i++) {
        $insert->execute(['code' => "P$i"]);
    }
    $second = $search(['page' => '2']);
    check(count($second['items']) === 1 && $second['pagination']['total_pages'] === 2, 'Sai phân trang.');
    check($second['summary']['revenue'] === 650, 'Tổng không được phụ thuộc trang.');
    check(count($search(['per_page' => '20'])['items']) === 11, 'Sai kích thước trang.');

    rejects(['q' => ['x']], 'q');
    rejects(['q' => str_repeat('a', 101)], 'q');
    rejects(['type' => '3'], 'type');
    rejects(['needs_care' => 'yes'], 'needs_care');
    rejects(['created_from' => '2030-02-30'], 'created_from');
    rejects(['created_to' => ['x']], 'created_to');
    rejects(['created_from' => '2030-02-02', 'created_to' => '2030-02-01'], 'created_to');
    rejects(['page' => '0'], 'page');
    rejects(['per_page' => '15'], 'per_page');

    echo "PASS: customer search, ownership, filters, totals, pagination, validation\n";
} finally {
    if ($created) {
        $db->exec("DROP DATABASE `$database`");
    }
}
