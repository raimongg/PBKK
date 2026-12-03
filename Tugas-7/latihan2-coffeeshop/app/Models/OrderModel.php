<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'order_code',
        'user_id',
        'total_amount',
        'status',
        'order_type',
        'notes',
    ];

    public function getOrdersWithCustomer(
        ?int $userId = null,
        ?string $status = null,
        int $perPage = 8
    ): array {
        $this->select('orders.*, users.name AS customer_name, users.email AS customer_email, users.phone AS customer_phone')
            ->join('users', 'users.id = orders.user_id', 'left');

        if (! empty($userId)) {
            $this->where('orders.user_id', $userId);
        }

        if (! empty($status)) {
            $this->where('orders.status', $status);
        }

        return $this->orderBy('orders.created_at', 'DESC')->paginate($perPage, 'orders');
    }

    public function getOrderWithItems(int $orderId): ?array
    {
        $order = $this->select('orders.*, users.name AS customer_name, users.email AS customer_email, users.phone AS customer_phone, users.address AS customer_address')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->where('orders.id', $orderId)
            ->first();

        if (! $order) {
            return null;
        }

        $items = $this->db->table('order_items')
            ->select('order_items.*, menus.name AS menu_name, menus.image AS menu_image')
            ->join('menus', 'menus.id = order_items.menu_id', 'left')
            ->where('order_items.order_id', $orderId)
            ->get()
            ->getResultArray();

        $order['items'] = $items;

        return $order;
    }

    public function getRecentOrders(int $limit = 5): array
    {
        return $this->select('orders.*, users.name AS customer_name')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->orderBy('orders.created_at', 'DESC')
            ->findAll($limit);
    }

    public function getTotalRevenue(): int
    {
        $row = $this->selectSum('total_amount')
            ->where('status !=', 'cancelled')
            ->first();

        return (int) ($row['total_amount'] ?? 0);
    }
}
