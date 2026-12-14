<?php

namespace App\Models;

use CodeIgniter\Model;

class VoucherModel extends Model
{
    protected $table            = 'vouchers';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $allowedFields    = [
        'kode',
        'nama_promo',
        'tipe',
        'nilai',
        'maks_diskon',
        'min_belanja',
        'is_active',
        'berlaku_hingga',
        'created_at',
    ];

    public function getActiveVouchers(): array
    {
        $today = date('Y-m-d');
        return $this->where('is_active', 1)
            ->groupStart()
                ->where('berlaku_hingga >=', $today)
                ->orWhere('berlaku_hingga', null)
            ->groupEnd()
            ->orderBy('min_belanja', 'ASC')
            ->findAll();
    }

    /**
     * Validasi voucher & hitung nominal potongan.
     *
     * @return array{valid:bool, message:string, discount:float, voucher:?array}
     */
    public function evaluate(string $code, float $subtotal, float $ongkir = 0.0): array
    {
        $clean = strtoupper(trim($code));
        if ($clean === '') {
            return ['valid' => false, 'message' => 'Masukkan kode voucher terlebih dahulu.', 'discount' => 0.0, 'voucher' => null];
        }

        $voucher = $this->where('kode', $clean)->where('is_active', 1)->first();
        if (! $voucher) {
            return ['valid' => false, 'message' => 'Kode voucher tidak ditemukan atau sudah tidak aktif.', 'discount' => 0.0, 'voucher' => null];
        }

        if (! empty($voucher['berlaku_hingga']) && $voucher['berlaku_hingga'] < date('Y-m-d')) {
            return ['valid' => false, 'message' => 'Kode voucher sudah kedaluwarsa.', 'discount' => 0.0, 'voucher' => null];
        }

        $minBelanja = (float) $voucher['min_belanja'];
        if ($subtotal < $minBelanja) {
            return [
                'valid'    => false,
                'message'  => 'Minimal belanja ' . format_rupiah($minBelanja) . ' untuk menggunakan voucher ' . $clean . '.',
                'discount' => 0.0,
                'voucher'  => null,
            ];
        }

        if ($voucher['tipe'] === 'percent') {
            $discount = round($subtotal * ((float) $voucher['nilai'] / 100));
            $maxCap   = (float) $voucher['maks_diskon'];
            if ($maxCap > 0 && $discount > $maxCap) {
                $discount = $maxCap;
            }
        } else {
            $discount = (float) $voucher['nilai'];
        }

        $maxApplicable = $subtotal + $ongkir;
        if ($discount > $maxApplicable) {
            $discount = $maxApplicable;
        }

        return [
            'valid'    => true,
            'message'  => 'Voucher ' . $clean . ' diterapkan (' . $voucher['nama_promo'] . ').',
            'discount' => $discount,
            'voucher'  => $voucher,
        ];
    }
}
