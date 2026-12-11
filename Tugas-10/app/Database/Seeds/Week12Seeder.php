<?php

namespace App\Database\Seeds;

use App\Services\StoreSettingService;
use CodeIgniter\Database\Seeder;

class Week12Seeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $admin   = $this->db->table('users')->where('role', 'admin')->get()->getRowArray();
        $adminId = $admin ? (int) $admin['id'] : null;

        // 1. Seed default store_settings jika belum ada
        $service = new StoreSettingService();
        foreach ($service->defaults() as $key => $val) {
            $exists = $this->db->table('store_settings')->where('setting_key', $key)->countAllResults();
            if ($exists === 0) {
                $this->db->table('store_settings')->insert([
                    'setting_key'   => $key,
                    'setting_value' => $val,
                    'updated_by'    => $adminId,
                    'updated_at'    => $now,
                ]);
            }
        }
        StoreSettingService::clearCache();

        // 2. Seed contoh riwayat mutasi stok awal jika stock_movements masih kosong
        if ($this->db->table('stock_movements')->countAllResults() === 0) {
            $products = $this->db->table('products')->orderBy('id', 'ASC')->limit(5)->get()->getResultArray();
            $rows     = [];
            foreach ($products as $p) {
                $current = (int) $p['stock'];
                $rows[]  = [
                    'product_id'      => (int) $p['id'],
                    'order_id'        => null,
                    'movement_type'   => 'in',
                    'quantity_change' => $current,
                    'stock_before'    => 0,
                    'stock_after'     => $current,
                    'note'            => 'Pencatatan stok awal katalog ShopEase.',
                    'created_by'      => $adminId,
                    'created_at'      => date('Y-m-d H:i:s', strtotime('-5 days')),
                ];
            }
            if ($rows !== []) {
                $this->db->table('stock_movements')->insertBatch($rows);
            }
        }
    }
}
