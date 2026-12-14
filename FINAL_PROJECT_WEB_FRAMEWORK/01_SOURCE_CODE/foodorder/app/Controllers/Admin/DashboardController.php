<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\MenuModel;
use App\Models\OrderModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $orderModel    = new OrderModel();
        $menuModel     = new MenuModel();
        $categoryModel = new CategoryModel();
        $userModel     = new UserModel();

        // Ringkasan KPI
        $allOrders = $orderModel->findAll();

        $totalRevenue = 0.0;
        $todayRevenue = 0.0;
        $todayDate    = date('Y-m-d');
        $activeOrders = 0;
        $statusCounts = [
            'menunggu'   => 0,
            'diproses'   => 0,
            'siap'       => 0,
            'selesai'    => 0,
            'dibatalkan' => 0,
        ];

        // Siapkan array 7 hari terakhir untuk Chart.js
        $chartLabels = [];
        $chartMap    = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-{$i} days"));
            $chartLabels[] = date('d M', strtotime($d));
            $chartMap[$d]  = 0.0;
        }

        foreach ($allOrders as $order) {
            $status = $order['status_pesanan'];
            if (isset($statusCounts[$status])) {
                $statusCounts[$status]++;
            }
            if (in_array($status, ['menunggu', 'diproses', 'siap'], true)) {
                $activeOrders++;
            }

            if ($status !== 'dibatalkan' && $order['status_pembayaran'] === 'lunas') {
                $amount = (float) $order['total_harga'];
                $totalRevenue += $amount;

                $orderDate = substr((string) $order['created_at'], 0, 10);
                if ($orderDate === $todayDate) {
                    $todayRevenue += $amount;
                }
                if (array_key_exists($orderDate, $chartMap)) {
                    $chartMap[$orderDate] += $amount;
                }
            }
        }

        $recentOrders = array_slice($orderModel->getWithRelations([]), 0, 6);
        $lowStockMenus = $menuModel->select('menus.*, categories.nama_kategori')
            ->join('categories', 'categories.id = menus.category_id', 'left')
            ->where('menus.stok <=', 10)
            ->orderBy('menus.stok', 'ASC')
            ->findAll();

        return view('admin/dashboard', [
            'title'          => 'Dashboard - ManganRek (FOODORDER)',
            'totalRevenue'   => $totalRevenue,
            'todayRevenue'   => $todayRevenue,
            'totalOrders'    => count($allOrders),
            'activeOrders'   => $activeOrders,
            'totalMenus'     => $menuModel->countAllResults(),
            'totalCategories'=> $categoryModel->countAllResults(),
            'totalCustomers' => $userModel->where('role', 'customer')->countAllResults(),
            'statusCounts'   => $statusCounts,
            'chartLabels'    => $chartLabels,
            'chartValues'    => array_values($chartMap),
            'recentOrders'   => $recentOrders,
            'lowStockMenus'  => $lowStockMenus,
        ]);
    }
}
