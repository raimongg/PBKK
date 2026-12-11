<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel;
use App\Services\StoreSettingService;
use Config\Database;

class DashboardController extends BaseController
{
    public function index()
    {
        $db = Database::connect();

        $totalProducts     = (new ProductModel())->countAllResults();
        $activeProducts    = (new ProductModel())->where('status', 'active')->countAllResults();
        $totalCategories   = (new CategoryModel())->countAllResults();
        $totalCustomers    = (new UserModel())->where('role', 'customer')->countAllResults();
        $totalOrders       = (new OrderModel())->countAllResults();
        $pendingVerify     = $db->table('payments')->where('payment_status', 'submitted')->countAllResults();
        $processingOrders  = (new OrderModel())->where('order_status', 'processing')->countAllResults();

        $revenueRow = $db->table('orders')
            ->selectSum('orders.total', 'total_sales')
            ->join('payments', 'payments.order_id = orders.id')
            ->where('payments.payment_status', 'verified')
            ->where('orders.order_status !=', 'cancelled')
            ->get()
            ->getRowArray();

        $totalSales = (float) ($revenueRow['total_sales'] ?? 0);

        $recentOrders = (new OrderModel())
            ->scopeWithSummary()
            ->orderBy('orders.id', 'DESC')
            ->findAll(8);

        $lowThreshold     = (new StoreSettingService())->getLowStockThreshold();
        $lowStockProducts = (new ProductModel())
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'active')
            ->where('products.stock <=', $lowThreshold)
            ->orderBy('products.stock', 'ASC')
            ->findAll(6);

        // Rekap pesanan per status untuk grafik ringkas
        $statusCounts = $db->table('orders')
            ->select('order_status, COUNT(*) AS qty')
            ->groupBy('order_status')
            ->get()
            ->getResultArray();

        return view('admin/dashboard', [
            'title'            => 'Dashboard Administrator',
            'stats'            => [
                'total_products'    => $totalProducts,
                'active_products'   => $activeProducts,
                'total_categories'  => $totalCategories,
                'total_customers'   => $totalCustomers,
                'total_orders'      => $totalOrders,
                'pending_verify'    => $pendingVerify,
                'processing_orders' => $processingOrders,
                'total_sales'       => $totalSales,
            ],
            'recentOrders'      => $recentOrders,
            'lowStockProducts'  => $lowStockProducts,
            'lowStockThreshold' => $lowThreshold,
            'statusCounts'      => $statusCounts,
        ]);
    }
}
