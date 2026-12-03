<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\OrderModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();

        $totalOrders     = (new OrderModel())->where('user_id', $userId)->countAllResults();
        $activeOrders    = (new OrderModel())->where('user_id', $userId)->whereIn('status', ['pending', 'processing'])->countAllResults();
        $completedOrders = (new OrderModel())->where('user_id', $userId)->where('status', 'completed')->countAllResults();

        $spentRow = (new OrderModel())
            ->selectSum('total_amount')
            ->where('user_id', $userId)
            ->where('status !=', 'cancelled')
            ->first();

        $recentOrders = $orderModel->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll(5);

        return view('customer/dashboard', [
            'title'           => 'Dashboard Pelanggan - Kopi Nusantara',
            'totalOrders'     => $totalOrders,
            'activeOrders'    => $activeOrders,
            'completedOrders' => $completedOrders,
            'totalSpent'      => (int) ($spentRow['total_amount'] ?? 0),
            'recentOrders'    => $recentOrders,
        ]);
    }
}
