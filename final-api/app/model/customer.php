<?php

class CustomerModel
{
    // Nhận kết nối PDO dùng cho model.
    public function __construct(private PDO $db)
    {
    }

    // Tìm khách của một user, kèm số đơn và doanh thu không tính đơn hủy.
    public function search(int $userId, array $filters, int $page, int $perPage, string $today): array
    {
        [$where, $params] = $this->searchConditions($userId, $filters, $today);
        // Gộp đơn theo khách trước khi nối để không nhân dòng khách hàng.
        $from = ' FROM customers c
            LEFT JOIN (
                SELECT customer_id, COUNT(*) AS order_count, SUM(total_amount) AS revenue
                FROM orders
                WHERE user_id = :order_user_id AND payment_status <> 4
                GROUP BY customer_id
            ) s ON s.customer_id = c.id'
            . $where;
        $params['order_user_id'] = $userId;

        // Tổng tính trên mọi khách khớp bộ lọc, không chỉ trang hiện tại.
        $statement = $this->db->prepare(
            'SELECT COUNT(*) AS total, COALESCE(SUM(s.order_count), 0) AS order_count,
                COALESCE(SUM(s.revenue), 0) AS revenue' . $from
        );
        $statement->execute($params);
        $totals = $statement->fetch();
        $total = (int) $totals['total'];

        return [
            'items' => $this->findCustomers($from, $params, $page, $perPage),
            'pagination' => [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => max(1, (int) ceil($total / $perPage)),
            ],
            'summary' => [
                'order_count' => (int) $totals['order_count'],
                'revenue' => (int) $totals['revenue'],
            ],
        ];
    }

    // Tạo điều kiện tìm kiếm, luôn giới hạn theo chủ sở hữu.
    private function searchConditions(int $userId, array $filters, string $today): array
    {
        $conditions = ['c.user_id = :user_id'];
        $params = ['user_id' => $userId];
        if ($filters['q'] !== '') {
            $pattern = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $filters['q']) . '%';
            $matches = [];
            foreach (['code', 'name', 'email', 'phone'] as $column) {
                $matches[] = "c.$column LIKE :$column ESCAPE '!'";
                $params[$column] = $pattern;
            }
            $conditions[] = '(' . implode(' OR ', $matches) . ')';
        }
        if ($filters['type'] !== null) {
            $conditions[] = 'c.customer_type = :type';
            $params['type'] = $filters['type'];
        }
        if ($filters['created_from'] !== '') {
            $conditions[] = 'c.created >= :created_from';
            $params['created_from'] = $filters['created_from'] . ' 00:00:00';
        }
        if ($filters['created_to'] !== '') {
            $conditions[] = 'c.created <= :created_to';
            $params['created_to'] = $filters['created_to'] . ' 23:59:59';
        }
        // Cần chăm sóc: lịch hẹn là hôm nay hoặc đã quá hạn.
        if ($filters['needs_care']) {
            $conditions[] = 'c.next_contact_at <= :care_until';
            $params['care_until'] = $today . ' 23:59:59';
        }
        return [' WHERE ' . implode(' AND ', $conditions), $params];
    }

    // Lấy một trang khách hàng, khách mới tạo xếp trước.
    private function findCustomers(string $from, array $params, int $page, int $perPage): array
    {
        $statement = $this->db->prepare(
            'SELECT c.id, c.code, c.name, c.customer_type, c.email, c.phone, c.next_contact_at, c.created,
                COALESCE(s.order_count, 0) AS order_count, COALESCE(s.revenue, 0) AS revenue'
            . $from . ' ORDER BY c.created DESC, c.id DESC LIMIT :limit OFFSET :offset'
        );
        foreach ($params as $key => $value) {
            $statement->bindValue(':' . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $statement->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
        $statement->execute();

        return array_map(function (array $row): array {
            $row['order_count'] = (int) $row['order_count'];
            $row['revenue'] = (int) $row['revenue'];
            return $row;
        }, $statement->fetchAll());
    }
}
