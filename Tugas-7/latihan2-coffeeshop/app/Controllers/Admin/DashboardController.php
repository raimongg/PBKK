<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MenuCategoryModel;
use App\Models\MenuModel;
use App\Models\OrderModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $menuModel     = new MenuModel();
        $categoryModel = new MenuCategoryModel();
        $orderModel    = new OrderModel();
        $userModel     = new UserModel();

        return view('admin/dashboard', [
            'title'          => 'Dashboard Admin - Kopi Nusantara',
            'totalMenus'     => $menuModel->countAllResults(),
            'totalCategories'=> $categoryModel->countAllResults(),
            'totalOrders'    => (new OrderModel())->countAllResults(),
            'pendingOrders'  => (new OrderModel())->where('status', 'pending')->countAllResults(),
            'totalRevenue'   => $orderModel->getTotalRevenue(),
            'totalCustomers' => $userModel->where('role', 'customer')->countAllResults(),
            'recentOrders'   => $orderModel->getRecentOrders(6),
        ]);
    }
}
