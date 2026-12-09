<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table            = 'payments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'order_id',
        'payment_code',
        'method',
        'account_number',
        'gateway_ref',
        'webhook_payload',
        'amount',
        'status',
        'proof_file',
        'paid_at',
        'verified_by',
        'verified_at',
        'admin_note',
    ];

    public function getAllWithOrders(?string $status = null): array
    {
        $builder = $this->db->table('payments p')
            ->select('p.*, o.order_code, o.buyer_name, o.buyer_email, o.status AS order_status, e.title AS event_title')
            ->join('orders o', 'o.id = p.order_id', 'inner')
            ->join('events e', 'e.id = o.event_id', 'left')
            ->orderBy('p.created_at', 'DESC');

        if (! empty($status)) {
            $builder->where('p.status', $status);
        }

        return $builder->get()->getResultArray();
    }
}
