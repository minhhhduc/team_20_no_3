<?php

// Tạo hash mật khẩu rồi thêm dữ liệu mẫu trong một giao dịch.
function seed_data(PDO $db): void
{
    $db->beginTransaction();
    try {
        $statement = $db->prepare('SET @admin_password_hash = :admin, @user_password_hash = :user');
        $statement->execute([
            'admin' => password_hash('Admin@12345', PASSWORD_BCRYPT),
            'user' => password_hash('User@12345', PASSWORD_BCRYPT),
        ]);
        $db->exec(file_get_contents(__DIR__ . '/seed.sql'));
        $db->commit();
    } catch (Throwable $error) {
        $db->rollBack();
        throw $error;
    }
}
