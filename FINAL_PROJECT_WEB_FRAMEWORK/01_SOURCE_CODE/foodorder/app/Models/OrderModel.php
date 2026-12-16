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
        'kode_pesanan',
        'user_id',
        'handled_by',
        'tipe_pesanan',
        'nomor_meja',
        'alamat_pengiriman',
        'metode_pembayaran',
        'status_pembayaran',
        'midtrans_order_id',
        'snap_token',
        'payment_url',
        'payment_type',
        'payment_status_detail',
        'paid_at',
        'status_pesanan',
        'total_harga',
        'ongkir',
        'voucher_code',
        'diskon',
        'estimasi_menit',
        'catatan',
    ];

    public function generateOrderCode(): string
    {
        $prefix = 'FO-' . date('Ymd') . '-';
        $latest = $this->like('kode_pesanan', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();

        $nextNumber = 1;
        if ($latest && preg_match('/(\d{4})$/', $latest['kode_pesanan'], $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function getWithRelations(?array $filters = []): array
    {
        $builder = $this->select('orders.*, customer.nama AS customer_nama, customer.email AS customer_email, customer.no_hp AS customer_hp, staff.nama AS handler_nama')
            ->join('users AS customer', 'customer.id = orders.user_id', 'left')
            ->join('users AS staff', 'staff.id = orders.handled_by', 'left');

        if (! empty($filters['status_pesanan'])) {
            $builder->where('orders.status_pesanan', $filters['status_pesanan']);
        }
        if (! empty($filters['status_pembayaran'])) {
            $builder->where('orders.status_pembayaran', $filters['status_pembayaran']);
        }
        if (! empty($filters['metode_pembayaran'])) {
            $builder->where('orders.metode_pembayaran', $filters['metode_pembayaran']);
        }
        if (! empty($filters['start_date'])) {
            $builder->where('orders.created_at >=', $filters['start_date'] . ' 00:00:00');
        }
        if (! empty($filters['end_date'])) {
            $builder->where('orders.created_at <=', $filters['end_date'] . ' 23:59:59');
        }
        if (! empty($filters['keyword'])) {
            $kw = trim($filters['keyword']);
            $builder->groupStart()
                ->like('orders.kode_pesanan', $kw)
                ->orLike('customer.nama', $kw)
                ->orLike('customer.email', $kw)
                ->groupEnd();
        }

        return $builder->orderBy('orders.created_at', 'DESC')->findAll();
    }

    public function findDetail(int $orderId): ?array
    {
        return $this->select('orders.*, customer.nama AS customer_nama, customer.email AS customer_email, customer.no_hp AS customer_hp, staff.nama AS handler_nama')
            ->join('users AS customer', 'customer.id = orders.user_id', 'left')
            ->join('users AS staff', 'staff.id = orders.handled_by', 'left')
            ->where('orders.id', $orderId)
            ->first();
    }
}
