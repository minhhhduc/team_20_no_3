<?php

require_once __DIR__ . '/../common/api.php';

class AuthModel
{
    // Nhận kết nối PDO dùng cho model.
    public function __construct(private PDO $db)
    {
    }

    // Xác thực user trước, sau đó mới kiểm tra admin.
    public function login(string $login, string $password): array
    {
        $user = $this->findUserByEmail($login);
        if ($user) {
            $this->verifyPassword($password, $user['password']);
            $this->verifyUserStatus($user['status']);
            $this->updateLastLogin($user['id']);

            return [
                'id' => $user['id'],
                'email' => $user['email'],
                'name' => $user['name'],
                'avatar' => $user['avatar'],
                'role' => 'user',
            ];
        }

        $admin = $this->findActiveAdminByLoginId($login);
        if (!$admin) {
            throw new ApiException(403, 'Tài khoản hoặc mật khẩu không đúng.');
        }
        $this->verifyPassword($password, $admin['password']);

        return [
            'id' => $admin['id'],
            'login_id' => $admin['login_id'],
            'role' => 'admin',
        ];
    }

    // Tìm tài khoản người dùng theo email.
    private function findUserByEmail(string $email): array|false
    {
        $statement = $this->db->prepare('SELECT id, email, name, avatar, password, status FROM users WHERE email = :email');
        $statement->execute(['email' => $email]);
        return $statement->fetch();
    }

    // Tìm quản trị viên đang được kích hoạt theo login ID.
    private function findActiveAdminByLoginId(string $loginId): array|false
    {
        $statement = $this->db->prepare('SELECT id, login_id, password FROM admins WHERE login_id = :login AND actived_flag = 1');
        $statement->execute(['login' => $loginId]);
        return $statement->fetch();
    }

    // Kiểm tra mật khẩu nhập vào với hash đã lưu.
    private function verifyPassword(string $password, string $hash): void
    {
        if (!password_verify($password, $hash)) {
            throw new ApiException(403, 'Tài khoản hoặc mật khẩu không đúng.');
        }
    }

    // Chặn tài khoản chưa kích hoạt hoặc bị khóa.
    private function verifyUserStatus(int $status): void
    {
        if ($status === 0) {
            throw new ApiException(403, 'Tài khoản chưa được kích hoạt. Vui lòng kiểm tra email.');
        }
        if ($status !== 1) {
            throw new ApiException(403, 'Tài khoản đã bị khóa. Vui lòng liên hệ quản trị viên.');
        }
    }

    // Cập nhật thời điểm đăng nhập của user hoạt động.
    private function updateLastLogin(int $id): void
    {
        $statement = $this->db->prepare('UPDATE users SET last_login = NOW() WHERE id = :id AND status = 1');
        $statement->execute(['id' => $id]);
    }

    // Ghi nhận yêu cầu cấp lại mật khẩu cho user hoạt động.
    public function requestReset(string $email): void
    {
        $statement = $this->db->prepare('UPDATE users SET reset_requested = 1, reset_requested_at = NOW(), updated = NOW()
            WHERE email = :email AND status = 1');
        $statement->execute(['email' => $email]);
    }
}
