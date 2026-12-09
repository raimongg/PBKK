<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EventModel;

class ReportController extends BaseController
{
    public function index()
    {
        $startDate = trim((string) $this->request->getGet('start_date'));
        $endDate   = trim((string) $this->request->getGet('end_date'));
        $eventId   = $this->request->getGet('event_id') ? (int) $this->request->getGet('event_id') : null;

        $data = $this->buildReportData($startDate, $endDate, $eventId);

        return view('admin/reports/index', array_merge($data, [
            'title'      => 'Laporan Penjualan | Admin TIKETIN',
            'activeMenu' => 'reports',
            'events'     => (new EventModel())->orderBy('event_date', 'ASC')->findAll(),
            'startDate'  => $startDate,
            'endDate'    => $endDate,
            'eventId'    => $eventId,
        ]));
    }

    public function exportCsv()
    {
        $startDate = trim((string) $this->request->getGet('start_date'));
        $endDate   = trim((string) $this->request->getGet('end_date'));
        $eventId   = $this->request->getGet('event_id') ? (int) $this->request->getGet('event_id') : null;

        $data = $this->buildReportData($startDate, $endDate, $eventId);

        $filename = 'laporan-penjualan-tiketin-' . date('Ymd-His') . '.csv';
        $output   = fopen('php://temp', 'w+');
        // UTF-8 BOM agar dibuka rapi di Microsoft Excel
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, ['Kode Pesanan', 'Tanggal Lunas', 'Acara Konser', 'Pemesan', 'Email', 'Jumlah Tiket', 'Subtotal', 'Biaya Layanan', 'Total Bayar']);

        foreach ($data['paidOrders'] as $row) {
            fputcsv($output, [
                $row['order_code'],
                $row['paid_at'] ?: $row['created_at'],
                $row['event_title'],
                $row['buyer_name'],
                $row['buyer_email'],
                $row['total_tickets'],
                $row['subtotal'],
                $row['service_fee'],
                $row['total_amount'],
            ]);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody((string) $csv);
    }

    private function buildReportData(string $startDate, string $endDate, ?int $eventId): array
    {
        $db = \Config\Database::connect();

        // Daftar transaksi lunas
        $ordersBuilder = $db->table('orders o')
            ->select('o.*, e.title AS event_title, e.sub_type, e.event_date')
            ->select('(SELECT COALESCE(SUM(oi.quantity), 0) FROM order_items oi WHERE oi.order_id = o.id) AS total_tickets', false)
            ->join('events e', 'e.id = o.event_id', 'left')
            ->where('o.status', 'paid')
            ->orderBy('o.paid_at', 'DESC');

        if ($startDate !== '') {
            $ordersBuilder->where('o.created_at >=', $startDate . ' 00:00:00');
        }
        if ($endDate !== '') {
            $ordersBuilder->where('o.created_at <=', $endDate . ' 23:59:59');
        }
        if ($eventId) {
            $ordersBuilder->where('o.event_id', $eventId);
        }

        $paidOrders = $ordersBuilder->get()->getResultArray();

        // Rekap per acara
        $summaryBuilder = $db->table('orders o')
            ->select('e.id AS event_id, e.title AS event_title, e.sub_type, e.event_date, e.city')
            ->select('COUNT(DISTINCT o.id) AS total_orders', false)
            ->select('COALESCE(SUM(o.total_amount), 0) AS total_revenue', false)
            ->join('events e', 'e.id = o.event_id', 'inner')
            ->where('o.status', 'paid')
            ->groupBy('e.id')
            ->orderBy('total_revenue', 'DESC');

        if ($startDate !== '') {
            $summaryBuilder->where('o.created_at >=', $startDate . ' 00:00:00');
        }
        if ($endDate !== '') {
            $summaryBuilder->where('o.created_at <=', $endDate . ' 23:59:59');
        }
        if ($eventId) {
            $summaryBuilder->where('o.event_id', $eventId);
        }

        $summaryByEvent = $summaryBuilder->get()->getResultArray();

        // Hitung total tiket per acara dari order_items
        foreach ($summaryByEvent as &$evSum) {
            $qtyRow = $db->table('order_items oi')
                ->select('COALESCE(SUM(oi.quantity), 0) AS qty', false)
                ->join('orders o', 'o.id = oi.order_id', 'inner')
                ->where('o.status', 'paid')
                ->where('o.event_id', $evSum['event_id']);

            if ($startDate !== '') {
                $qtyRow->where('o.created_at >=', $startDate . ' 00:00:00');
            }
            if ($endDate !== '') {
                $qtyRow->where('o.created_at <=', $endDate . ' 23:59:59');
            }
            $res = $qtyRow->get()->getRowArray();
            $evSum['tickets_sold'] = (int) ($res['qty'] ?? 0);
        }
        unset($evSum);

        $grandRevenue = array_sum(array_map(static fn ($r) => (int) $r['total_amount'], $paidOrders));
        $grandTickets = array_sum(array_map(static fn ($r) => (int) $r['total_tickets'], $paidOrders));

        return [
            'paidOrders'     => $paidOrders,
            'summaryByEvent' => $summaryByEvent,
            'grandRevenue'   => $grandRevenue,
            'grandTickets'   => $grandTickets,
            'grandOrders'    => count($paidOrders),
        ];
    }
}
