<?php

namespace App\Models;

use CodeIgniter\Model;

class ReservationModel extends Model
{
    protected $table            = 'reservations';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'kode_booking',
        'user_id',
        'handled_by',
        'nama_pemesan',
        'no_hp',
        'email',
        'tanggal_booking',
        'jam_booking',
        'jumlah_tamu',
        'area_tempat',
        'nomor_meja',
        'dp_nominal',
        'metode_dp',
        'status_dp',
        'midtrans_order_id',
        'snap_token',
        'payment_url',
        'payment_type',
        'payment_status_detail',
        'paid_at',
        'status_booking',
        'catatan',
    ];

    public function generateBookingCode(): string
    {
        $prefix = 'BK-' . date('Ymd') . '-';
        $latest = $this->like('kode_booking', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();

        $next = 1;
        if ($latest && preg_match('/(\d{4})$/', $latest['kode_booking'], $m)) {
            $next = ((int) $m[1]) + 1;
        }

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function getFiltered(array $filters = []): array
    {
        $builder = $this->select('reservations.*, staff.nama AS handler_nama')
            ->join('users AS staff', 'staff.id = reservations.handled_by', 'left');

        if (! empty($filters['status_booking'])) {
            $builder->where('reservations.status_booking', $filters['status_booking']);
        }
        if (! empty($filters['area_tempat'])) {
            $builder->where('reservations.area_tempat', $filters['area_tempat']);
        }
        if (! empty($filters['tanggal'])) {
            $builder->where('reservations.tanggal_booking', $filters['tanggal']);
        }
        if (! empty($filters['keyword'])) {
            $kw = trim($filters['keyword']);
            $builder->groupStart()
                ->like('reservations.kode_booking', $kw)
                ->orLike('reservations.nama_pemesan', $kw)
                ->orLike('reservations.no_hp', $kw)
                ->groupEnd();
        }

        return $builder->orderBy('reservations.tanggal_booking', 'DESC')
            ->orderBy('reservations.jam_booking', 'ASC')
            ->findAll();
    }
}
