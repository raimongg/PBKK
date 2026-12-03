<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run()
    {
        $customer = $this->db->table('users')
            ->where('email', 'pelanggan@kopinusantara.test')
            ->get()
            ->getRowArray();

        if (! $customer) {
            return;
        }

        $menuRows = $this->db->table('menus')->get()->getResultArray();
        $menuMap  = [];
        foreach ($menuRows as $m) {
            $menuMap[$m['slug']] = $m;
        }

        $ordersBuilder = $this->db->table('orders');
        $itemsBuilder  = $this->db->table('order_items');

        // Order 1: Completed
        $orderCode1 = 'KN-20260001';
        if ($ordersBuilder->where('order_code', $orderCode1)->countAllResults() === 0) {
            $m1 = $menuMap['kopi-susu-gula-aren'] ?? $menuRows[0];
            $m2 = $menuMap['butter-croissant'] ?? $menuRows[1];

            $total1 = ((int) $m1['price'] * 2) + ((int) $m2['price'] * 1);

            $ordersBuilder->insert([
                'order_code'   => $orderCode1,
                'user_id'      => $customer['id'],
                'total_amount' => $total1,
                'status'       => 'completed',
                'order_type'   => 'dine_in',
                'notes'        => 'Less ice untuk Kopi Susu Gula Aren, croissant dipanaskan.',
                'created_at'   => date('Y-m-d H:i:s', strtotime('-2 days')),
                'updated_at'   => date('Y-m-d H:i:s', strtotime('-2 days')),
            ]);

            $orderId1 = $this->db->insertID();

            $itemsBuilder->insertBatch([
                [
                    'order_id' => $orderId1,
                    'menu_id'  => $m1['id'],
                    'quantity' => 2,
                    'price'    => (int) $m1['price'],
                    'subtotal' => (int) $m1['price'] * 2,
                ],
                [
                    'order_id' => $orderId1,
                    'menu_id'  => $m2['id'],
                    'quantity' => 1,
                    'price'    => (int) $m2['price'],
                    'subtotal' => (int) $m2['price'] * 1,
                ],
            ]);
        }

        // Order 2: Pending
        $orderCode2 = 'KN-20260002';
        if ($ordersBuilder->where('order_code', $orderCode2)->countAllResults() === 0) {
            $m3 = $menuMap['v60-arabika-gayo'] ?? $menuRows[0];
            $m4 = $menuMap['matcha-latte-premium'] ?? $menuRows[1];

            $total2 = ((int) $m3['price'] * 1) + ((int) $m4['price'] * 1);

            $ordersBuilder->insert([
                'order_code'   => $orderCode2,
                'user_id'      => $customer['id'],
                'total_amount' => $total2,
                'status'       => 'pending',
                'order_type'   => 'takeaway',
                'notes'        => 'Tolong pisahkan es untuk Matcha Latte.',
                'created_at'   => date('Y-m-d H:i:s', strtotime('-3 hours')),
                'updated_at'   => date('Y-m-d H:i:s', strtotime('-3 hours')),
            ]);

            $orderId2 = $this->db->insertID();

            $itemsBuilder->insertBatch([
                [
                    'order_id' => $orderId2,
                    'menu_id'  => $m3['id'],
                    'quantity' => 1,
                    'price'    => (int) $m3['price'],
                    'subtotal' => (int) $m3['price'] * 1,
                ],
                [
                    'order_id' => $orderId2,
                    'menu_id'  => $m4['id'],
                    'quantity' => 1,
                    'price'    => (int) $m4['price'],
                    'subtotal' => (int) $m4['price'] * 1,
                ],
            ]);
        }
    }
}
