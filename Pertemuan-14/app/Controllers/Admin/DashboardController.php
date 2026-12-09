<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EticketModel;
use App\Models\EventModel;
use App\Models\OrderModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $db           = \Config\Database::connect();
        $eventModel   = new EventModel();
        $orderModel   = new OrderModel();
        $userModel    = new UserModel();
        $eticketModel = new EticketModel();

        $paidStats = $db->table('orders')
            ->select('COUNT(id) AS paid_orders, COALESCE(SUM(total_amount), 0) AS total_revenue', false)
            ->where('status', 'paid')
            ->get()
            ->getRowArray();

        $pendingVerif = $orderModel->where('status', 'waiting_verification')->countAllResults();
        $totalEvents  = $eventModel->where('status', 'published')->countAllResults();
        $totalUsers   = $userModel->where('role', 'customer')->countAllResults();

        $ticketsSoldRow = $db->table('order_items oi')
            ->select('COALESCE(SUM(oi.quantity), 0) AS qty', false)
            ->join('orders o', 'o.id = oi.order_id', 'inner')
            ->where('o.status', 'paid')
            ->get()
            ->getRowArray();

        $eticketsCheckedIn = $eticketModel->where('status', 'used')->countAllResults();
        $eticketsTotal     = $eticketModel->countAllResults();

        $recentOrders = array_slice($orderModel->getAllForAdmin(), 0, 8);

        $eventPerformance = $db->table('events e')
            ->select('e.id, e.title, e.event_date, e.city, e.sub_type')
            ->select('COALESCE(SUM(tt.quota), 0) AS total_quota, COALESCE(SUM(tt.sold), 0) AS total_sold', false)
            ->join('ticket_types tt', 'tt.event_id = e.id', 'left')
            ->groupBy('e.id')
            ->orderBy('total_sold', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        return view('admin/dashboard', [
            'title'             => 'Dashboard Pengelola | TIKETIN',
            'activeMenu'        => 'dashboard',
            'totalRevenue'      => (int) ($paidStats['total_revenue'] ?? 0),
            'paidOrders'        => (int) ($paidStats['paid_orders'] ?? 0),
            'pendingVerif'      => (int) $pendingVerif,
            'ticketsSold'       => (int) ($ticketsSoldRow['qty'] ?? 0),
            'totalEvents'       => (int) $totalEvents,
            'totalUsers'        => (int) $totalUsers,
            'eticketsCheckedIn' => (int) $eticketsCheckedIn,
            'eticketsTotal'     => (int) $eticketsTotal,
            'recentOrders'      => $recentOrders,
            'eventPerformance'  => $eventPerformance,
        ]);
    }
}
