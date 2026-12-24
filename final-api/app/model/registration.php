<?php

require_once __DIR__ . '/../common/api.php';
require_once __DIR__ . '/../common/avatar.php';

class RegistrationModel
{
    // Nhận kết nối PDO dùng cho model.
    public function __construct(private PDO $db)
    {
    }

    // Tạo tài khoản chờ kích hoạt và gửi email trong giao dịch.
    public function register(array $data, callable $send): void
    {
        $oldAvatar = '';
        $this->db->beginTransaction();
        try {
            $old = $this->lockUserByEmail($data['email']);
            $canRegisterAgain = $old && $old['status'] === 0 && $old['expired'] === 1;
            if ($old && !$canRegisterAgain) {
                throw new ApiException(422, 'Email đã được đăng ký.', ['email' => 'Email đã được đăng ký.']);
            }
            if ($old) {
                $this->deleteExpiredUser($old['id']);
                $oldAvatar = $old['avatar'];
            }
            $token = bin2hex(random_bytes(32));
            $this->insertPendingUser($data, $token);
            $send($data, $token);
            $this->db->commit();
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            // Bắt trường hợp email được đăng ký đồng thời sau bước xác nhận.
            if ($error instanceof PDOException && (int) ($error->errorInfo[1] ?? 0) === 1062) {
                throw new ApiException(422, 'Email đã được đăng ký.', ['email' => 'Email đã được đăng ký.']);
            }
            throw $error;
        }
        delete_avatar($oldAvatar);
    }

    // Kiểm tra email trước khi chuyển sang bước xác nhận.
    public function checkEmail(string $email): void
    {
        $user = $this->lockUserByEmail($email);
        $canRegisterAgain = $user && $user['status'] === 0 && $user['expired'] === 1;
        if ($user && !$canRegisterAgain) {
            throw new ApiException(422, 'Email đã được đăng ký.', ['email' => 'Email đã được đăng ký.']);
        }
    }

    // Kích hoạt tài khoản bằng token còn hạn và chưa dùng.
    public function activate(string $token): void
    {
        if (!preg_match('/\A[0-9a-f]{64}\z/D', $token)) {
            throw new ApiException(422, 'Liên kết kích hoạt không hợp lệ hoặc đã được sử dụng.');
        }
        $this->db->beginTransaction();
        try {
            $user = $this->lockUserForActivation($token);
            $this->activatePendingUser($user['id']);
            $this->db->commit();
        } catch (Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }

    // Khóa bản ghi cùng email để kiểm tra đăng ký trùng.
    private function lockUserByEmail(string $email): array|false
    {
        $statement = $this->db->prepare('SELECT *, created < NOW() - INTERVAL 1 DAY AS expired FROM users WHERE email = :email FOR UPDATE');
        $statement->execute(['email' => $email]);
        return $statement->fetch();
    }

    // Xóa tài khoản chưa kích hoạt đã quá hạn đăng ký.
    private function deleteExpiredUser(int $id): void
    {
        $statement = $this->db->prepare('DELETE FROM users WHERE id = :id AND status = 0 AND created < NOW() - INTERVAL 1 DAY');
        $statement->execute(['id' => $id]);
    }

    // Lưu tài khoản mới cùng token kích hoạt có hạn.
    private function insertPendingUser(array $data, string $token): void
    {
        $statement = $this->db->prepare('INSERT INTO users
            (email, password, name, avatar, status, activation_token, token_expired, updated, created)
            VALUES (:email, :password, :name, :avatar, 0, :token, NOW() + INTERVAL 1 DAY, NOW(), NOW())');
        $statement->execute([
            'email' => $data['email'],
            'password' => $data['password'],
            'name' => $data['name'],
            'avatar' => $data['avatar'],
            'token' => $token,
        ]);
    }

    // Khóa và kiểm tra tài khoản theo token kích hoạt.
    private function lockUserForActivation(string $token): array
    {
        $statement = $this->db->prepare('SELECT id, token_expired >= NOW() AS valid FROM users
            WHERE activation_token = :token AND status = 0 FOR UPDATE');
        $statement->execute(['token' => $token]);
        $user = $statement->fetch();
        if (!$user) {
            throw new ApiException(422, 'Liên kết kích hoạt không hợp lệ hoặc đã được sử dụng.');
        }
        if (!$user['valid']) {
            throw new ApiException(422, 'Liên kết kích hoạt đã hết hạn. Vui lòng đăng ký lại.');
        }
        return $user;
    }

    // Kích hoạt tài khoản và xóa token đã sử dụng.
    private function activatePendingUser(int $id): void
    {
        $statement = $this->db->prepare("UPDATE users SET status = 1, activation_token = '', token_expired = NULL,
            updated = NOW() WHERE id = :id AND status = 0 AND token_expired >= NOW()");
        $statement->execute(['id' => $id]);
        if ($statement->rowCount() !== 1) {
            throw new ApiException(422, 'Liên kết kích hoạt đã hết hạn. Vui lòng đăng ký lại.');
        }
    }
}
