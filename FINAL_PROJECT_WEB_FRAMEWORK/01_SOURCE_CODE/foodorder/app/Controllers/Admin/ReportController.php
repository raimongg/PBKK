<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderItemModel;
use App\Models\OrderModel;

class ReportController extends BaseController
{
    private function buildReportData(): array
    {
        $startDate = (string) ($this->request->getGet('start_date') ?: date('Y-m-01'));
        $endDate   = (string) ($this->request->getGet('end_date') ?: date('Y-m-d'));
        $status    = (string) ($this->request->getGet('status') ?: '');
        $method    = (string) ($this->request->getGet('method') ?: '');

        $filters = [
            'start_date'        => $startDate,
            'end_date'          => $endDate,
            'status_pesanan'    => $status,
            'metode_pembayaran' => $method,
        ];

        $orderModel     = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $orders         = $orderModel->getWithRelations($filters);

        $totalOrders     = count($orders);
        $paidRevenue     = 0.0;
        $completedCount  = 0;
        $cancelledCount  = 0;
        $validOrderIds   = [];

        foreach ($orders as $o) {
            if ($o['status_pesanan'] === 'selesai') {
                $completedCount++;
            }
            if ($o['status_pesanan'] === 'dibatalkan') {
                $cancelledCount++;
            }
            if ($o['status_pesanan'] !== 'dibatalkan' && $o['status_pembayaran'] === 'lunas') {
                $paidRevenue += (float) $o['total_harga'];
                $validOrderIds[] = (int) $o['id'];
            }
        }

        $topMenus  = [];
        $totalQty  = 0;
        if (! empty($validOrderIds)) {
            $items = $orderItemModel->whereIn('order_id', $validOrderIds)->findAll();
            $grouped = [];
            foreach ($items as $it) {
                $key = $it['nama_menu_snapshot'];
                if (! isset($grouped[$key])) {
                    $grouped[$key] = ['nama_menu' => $key, 'total_qty' => 0, 'total_omzet' => 0.0];
                }
                $grouped[$key]['total_qty']   += (int) $it['qty'];
                $grouped[$key]['total_omzet'] += (float) $it['subtotal'];
                $totalQty                     += (int) $it['qty'];
            }
            usort($grouped, static fn ($a, $b) => $b['total_qty'] <=> $a['total_qty']);
            $topMenus = array_slice($grouped, 0, 8);
        }

        $avgOrder = count($validOrderIds) > 0 ? ($paidRevenue / count($validOrderIds)) : 0.0;

        return [
            'filters'        => $filters,
            'orders'         => $orders,
            'totalOrders'    => $totalOrders,
            'paidOrdersCount'=> count($validOrderIds),
            'completedCount' => $completedCount,
            'cancelledCount' => $cancelledCount,
            'paidRevenue'    => $paidRevenue,
            'avgOrder'       => $avgOrder,
            'totalQty'       => $totalQty,
            'topMenus'       => $topMenus,
        ];
    }

    public function index(): string
    {
        $data          = $this->buildReportData();
        $data['title'] = 'Laporan Transaksi - ManganRek (FOODORDER)';

        return view('admin/reports/index', $data);
    }

    public function print(): string
    {
        $data          = $this->buildReportData();
        $data['title'] = 'Cetak Laporan Transaksi - ManganRek (FOODORDER)';

        return view('admin/reports/print', $data);
    }

    public function exportCsv()
    {
        $data     = $this->buildReportData();
        $filename = 'laporan-foodorder-' . $data['filters']['start_date'] . '_sd_' . $data['filters']['end_date'] . '.csv';

        $fh = fopen('php://temp', 'r+');
        // UTF-8 BOM untuk kompatibilitas Excel
        fwrite($fh, "\xEF\xBB\xBF");
        fputcsv($fh, [
            'Kode Pesanan',
            'Tanggal',
            'Customer',
            'Tipe Pesanan',
            'Metode Pembayaran',
            'Status Pembayaran',
            'Status Pesanan',
            'Total Harga (Rp)',
            'Diproses Oleh',
        ]);

        foreach ($data['orders'] as $o) {
            fputcsv($fh, [
                $o['kode_pesanan'],
                $o['created_at'],
                $o['customer_nama'],
                order_type_label($o['tipe_pesanan']),
                payment_method_label($o['metode_pembayaran']),
                $o['status_pembayaran'] === 'lunas' ? 'Lunas' : 'Belum Bayar',
                ucfirst($o['status_pesanan']),
                (int) $o['total_harga'],
                $o['handler_nama'] ?: '-',
            ]);
        }

        rewind($fh);
        $csvContent = stream_get_contents($fh);
        fclose($fh);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody((string) $csvContent);
    }
}
