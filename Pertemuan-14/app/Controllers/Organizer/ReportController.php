<?php

namespace App\Controllers\Organizer;

use App\Controllers\BaseController;
use App\Models\EventModel;

class ReportController extends BaseController
{
    public function index()
    {
        $data = $this->buildOrganizerReport();
        return view('organizer/reports/index', array_merge($data, [
            'title'      => 'Laporan Event | Organizer TIKETIN',
            'activeMenu' => 'reports',
        ]));
    }

    public function exportCsv()
    {
        $data   = $this->buildOrganizerReport();
        $output = fopen('php://temp', 'w+');
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, ['Event', 'Tanggal', 'Transaksi Lunas', 'Tiket Terjual', 'Hadir (Check-In)', 'Pendapatan']);
        foreach ($data['summary'] as $row) {
            fputcsv($output, [
                $row['title'],
                $row['event_date'],
                $row['paid_orders'],
                $row['tickets_sold'],
                $row['checked_in'],
                $row['revenue'],
            ]);
        }
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="laporan-organizer-tiketin-' . date('Ymd') . '.csv"')
            ->setBody((string) $csv);
    }

    private function buildOrganizerReport(): array
    {
        $db     = \Config\Database::connect();
        $orgId  = (int) session()->get('user_id');
        $events = (new EventModel())->where('organizer_id', $orgId)->orderBy('event_date', 'ASC')->findAll();

        $summary      = [];
        $grandRevenue = 0;
        $grandTickets = 0;
        $grandCheckin = 0;

        foreach ($events as $ev) {
            $ordRow = $db->table('orders')
                ->select('COUNT(id) AS cnt, COALESCE(SUM(total_amount), 0) AS rev', false)
                ->where('event_id', $ev['id'])
                ->where('status', 'paid')
                ->get()
                ->getRowArray();

            $qtyRow = $db->table('order_items oi')
                ->select('COALESCE(SUM(oi.quantity), 0) AS qty', false)
                ->join('orders o', 'o.id = oi.order_id', 'inner')
                ->where('o.event_id', $ev['id'])
                ->where('o.status', 'paid')
                ->get()
                ->getRowArray();

            $chkCount = $db->table('etickets')
                ->where('event_id', $ev['id'])
                ->where('status', 'used')
                ->countAllResults();

            $rev = (int) ($ordRow['rev'] ?? 0);
            $qty = (int) ($qtyRow['qty'] ?? 0);
            $grandRevenue += $rev;
            $grandTickets += $qty;
            $grandCheckin += $chkCount;

            $summary[] = [
                'id'           => $ev['id'],
                'title'        => $ev['title'],
                'sub_type'     => $ev['sub_type'],
                'event_date'   => $ev['event_date'],
                'city'         => $ev['city'],
                'paid_orders'  => (int) ($ordRow['cnt'] ?? 0),
                'tickets_sold' => $qty,
                'checked_in'   => $chkCount,
                'revenue'      => $rev,
            ];
        }

        return [
            'summary'      => $summary,
            'grandRevenue' => $grandRevenue,
            'grandTickets' => $grandTickets,
            'grandCheckin' => $grandCheckin,
        ];
    }
}
