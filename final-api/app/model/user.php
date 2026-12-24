<?php

require_once __DIR__ . '/../common/api.php';
require_once __DIR__ . '/../common/db.php';
require_once __DIR__ . '/../common/avatar.php';
require_once __DIR__ . '/../common/validation.php';

class UserModel
{
    // Nhận kết nối PDO dùng cho model.
    public function __construct(private PDO $db)
    {
    }

    // Tìm kiếm và phân trang danh sách người dùng.
    public function search(array $filters, array $pagination): array
    {
        [$where, $params] = $this->searchConditions($filters);
        $statement = $this->db->prepare('SELECT COUNT(*) FROM users' . $where);
        $statement->execute($params);
        $total = (int) $statement->fetchColumn();
        $items = $this->findUsers($where, $params, $pagination);

        return [
            'items' => $items,
            'pagination' => [
                'page' => $pagination['page'],
                'per_page' => $pagination['per_page'],
                'total' => $total,
                'total_pages' => max(1, (int) ceil($total / $pagination['per_page'])),
            ],
        ];
    }

    // Đổi trạng thái khi tài khoản vẫn ở trạng thái dự kiến.
    public function changeStatus(int $id, int $expected): void
    {
        $statement = $this->db->prepare('UPDATE users SET status = :next, updated = NOW() WHERE id = :id AND status = :expected');
        $statement->execute([
            'next' => $expected === 1 ? 2 : 1,
            'id' => $id,
            'expected' => $expected,
        ]);
        if ($statement->rowCount() !== 1) {
            throw new ApiException(409, 'Trạng thái tài khoản đã thay đổi. Vui lòng tải lại danh sách.');
        }
    }

    // Xóa user chưa có khách hàng rồi dọn avatar.
    public function delete(int $id): void
    {
        $this->db->beginTransaction();
        try {
            $user = lock_user($this->db, $id);
            $this->deleteUserWithoutCustomers($id);
            $this->db->commit();
        } catch (Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
        delete_avatar($user['avatar']);
    }

    // Lưu mật khẩu mới và gửi email trong cùng giao dịch.
    public function resetPassword(int $id, callable $send): void
    {
        $password = random_password();
        $this->db->beginTransaction();
        try {
            $user = lock_user($this->db, $id);
            $this->updateRequestedPassword($id, $password);
            $send($user, $password);
            $this->db->commit();
        } catch (Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }

    // Tạo điều kiện và tham số tìm kiếm người dùng.
    private function searchConditions(array $filters): array
    {
        $conditions = [];
        $params = [];
        if ($filters['q'] !== '') {
            $pattern = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $filters['q']) . '%';
            $conditions[] = "(email LIKE :email ESCAPE '!' OR name LIKE :name ESCAPE '!')";
            $params['email'] = $pattern;
            $params['name'] = $pattern;
        }
        if ($filters['status'] !== '') {
            $conditions[] = 'status = :status';
            $params['status'] = (int) $filters['status'];
        }
        if ($filters['reset_requested']) {
            $conditions[] = 'reset_requested = 1';
        }
        $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
        return [$where, $params];
    }

    // Lấy một trang người dùng theo điều kiện tìm kiếm.
    private function findUsers(string $where, array $params, array $pagination): array
    {
        $statement = $this->db->prepare(
            'SELECT id, email, name, avatar, status, reset_requested, created FROM users'
            . $where . ' ORDER BY created DESC, id DESC LIMIT :limit OFFSET :offset'
        );
        foreach ($params as $key => $value) {
            $statement->bindValue(':' . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $statement->bindValue(':limit', $pagination['per_page'], PDO::PARAM_INT);
        $statement->bindValue(':offset', $pagination['offset'], PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }

    // Kiểm tra dữ liệu khách hàng trước khi xóa user.
    private function deleteUserWithoutCustomers(int $id): void
    {
        $statement = $this->db->prepare('SELECT id FROM customers WHERE user_id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        if ($statement->fetch()) {
            throw new ApiException(409, 'User đã có dữ liệu khách hàng, không thể xóa. Hãy khóa tài khoản.');
        }
        $statement = $this->db->prepare('DELETE FROM users WHERE id = :id');
        $statement->execute(['id' => $id]);
    }

    // Lưu mật khẩu mới và tắt cờ yêu cầu cấp lại.
    private function updateRequestedPassword(int $id, string $password): void
    {
        $statement = $this->db->prepare(
            'UPDATE users SET password = :password, reset_requested = 0,
                reset_requested_at = NULL, updated = NOW() WHERE id = :id AND reset_requested = 1'
        );
        $statement->execute([
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'id' => $id,
        ]);
        if ($statement->rowCount() !== 1) {
            throw new ApiException(409, 'Yêu cầu đặt lại mật khẩu đã được xử lý.');
        }
    }
}
