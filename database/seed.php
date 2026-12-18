<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/../final-api/app/common/db.php';
require_once __DIR__ . '/seed_data.php';

seed_data(db());
echo "Đã thêm dữ liệu mẫu.\n";
