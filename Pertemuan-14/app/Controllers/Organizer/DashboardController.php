<?php

namespace App\Controllers\Organizer;

use App\Controllers\BaseController;
use App\Models\EventModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $db       = \Config\Database::connect();
        $orgId    = (int) session()->get('user_id');
        $orgUser  = (new UserModel())->find($orgId);
        $events   = (new EventModel())->getEventsWithStats(['organizer_id' => $orgId], false);
        $eventIds = array_map(static fn ($e) => (int) $e['id'], $events);

        $totalRevenue  = 0;
        $ticketsSold   = 0;
        $checkedIn     = 0;
        $recentOrders  = [];

        if (! empty($eventIds)) {
            $revRow = $db->table('orders')
                ->select('COALESCE(SUM(total_amount), 0) AS rev', false)
                ->whereIn('event_id', $eventIds)
                ->where('status', 'paid')
                ->get()
                ->getRowArray();
            $totalRevenue = (int) ($revRow['rev'] ?? 0);

            $qtyRow = $db->table('order_items oi')
                ->select('COALESCE(SUM(oi.quantity), 0) AS qty', false)
                ->join('orders o', 'o.id = oi.order_id', 'inner')
                ->whereIn('o.event_id', $eventIds)
                ->where('o.status', 'paid')
                ->get()
                ->getRowArray();
            $ticketsSold = (int) ($qtyRow['qty'] ?? 0);

            $checkedIn = $db->table('etickets')
                ->whereIn('event_id', $eventIds)
                ->where('status', 'used')
                ->countAllResults();

            $recentOrders = $db->table('orders o')
                ->select('o.*, e.title AS event_title')
                ->join('events e', 'e.id = o.event_id', 'inner')
                ->whereIn('o.event_id', $eventIds)
                ->orderBy('o.created_at', 'DESC')
                ->limit(8)
                ->get()
                ->getResultArray();
        }

        return view('organizer/dashboard', [
            'title'        => 'Dashboard Event Organizer | TIKETIN',
            'activeMenu'   => 'dashboard',
            'orgUser'      => $orgUser,
            'events'       => $events,
            'totalRevenue' => $totalRevenue,
            'ticketsSold'  => $ticketsSold,
            'checkedIn'    => $checkedIn,
            'recentOrders' => $recentOrders,
        ]);
    }
}
