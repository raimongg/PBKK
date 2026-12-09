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
        'event_id',
        'buyer_name',
        'buyer_email',
        'buyer_phone',
        'subtotal',
        'service_fee',
        'total_amount',
        'status',
        'expires_at',
        'paid_at',
        'refund_reason',
        'refunded_at',
        'refunded_by',
        'notes',
    ];

    public function getOrderWithDetails(int $orderId): ?array
    {
        $order = $this->db->table('orders o')
            ->select('o.*, e.title AS event_title, e.slug AS event_slug, e.sub_type, e.performers, e.venue_name, e.city, e.event_date, e.start_time, e.end_time, e.poster, u.name AS user_name')
            ->join('events e', 'e.id = o.event_id', 'left')
            ->join('users u', 'u.id = o.user_id', 'left')
            ->where('o.id', $orderId)
            ->get()
            ->getRowArray();

        if (! $order) {
            return null;
        }

        $order['items'] = $this->db->table('order_items oi')
            ->select('oi.*, tt.gate_info')
            ->join('ticket_types tt', 'tt.id = oi.ticket_type_id', 'left')
            ->where('oi.order_id', $orderId)
            ->get()
            ->getResultArray();

        $order['payment'] = $this->db->table('payments')
            ->where('order_id', $orderId)
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        $order['etickets'] = $this->db->table('etickets et')
            ->select('et.*, tt.name AS ticket_type_name')
            ->join('ticket_types tt', 'tt.id = et.ticket_type_id', 'left')
            ->where('et.order_id', $orderId)
            ->orderBy('et.id', 'ASC')
            ->get()
            ->getResultArray();

        return $order;
    }

    public function getByUser(int $userId): array
    {
        return $this->db->table('orders o')
            ->select('o.*, e.title AS event_title, e.slug AS event_slug, e.venue_name, e.city, e.event_date, e.start_time, p.method AS payment_method, p.status AS payment_status')
            ->select('(SELECT COALESCE(SUM(oi.quantity), 0) FROM order_items oi WHERE oi.order_id = o.id) AS total_tickets', false)
            ->join('events e', 'e.id = o.event_id', 'left')
            ->join('payments p', 'p.order_id = o.id', 'left')
            ->where('o.user_id', $userId)
            ->orderBy('o.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getAllForAdmin(?string $status = null, ?string $q = null): array
    {
        $builder = $this->db->table('orders o')
            ->select('o.*, e.title AS event_title, e.event_date, u.name AS user_name, p.method AS payment_method, p.status AS payment_status, p.payment_code, p.proof_file')
            ->select('(SELECT COALESCE(SUM(oi.quantity), 0) FROM order_items oi WHERE oi.order_id = o.id) AS total_tickets', false)
            ->join('events e', 'e.id = o.event_id', 'left')
            ->join('users u', 'u.id = o.user_id', 'left')
            ->join('payments p', 'p.order_id = o.id', 'left')
            ->orderBy('o.created_at', 'DESC');

        if (! empty($status)) {
            $builder->where('o.status', $status);
        }

        if (! empty($q)) {
            $q = trim($q);
            $builder->groupStart()
                ->like('o.order_code', $q)
                ->orLike('o.buyer_name', $q)
                ->orLike('o.buyer_email', $q)
                ->orLike('e.title', $q)
                ->groupEnd();
        }

        return $builder->get()->getResultArray();
    }
}
