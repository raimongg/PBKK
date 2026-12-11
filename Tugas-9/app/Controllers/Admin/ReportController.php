<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;

class ReportController extends BaseController
{
    public function index()
    {
        [$orders, $summary, $filters] = $this->buildReportData();

        return view('admin/reports/index', [
            'title'   => 'Laporan Penjualan',
            'orders'  => $orders,
            'summary' => $summary,
            'filters' => $filters,
        ]);
    }

    public function exportCsv()
    {
        [$orders] = $this->buildReportData();

        $filename = 'laporan-penjualan-shopease-' . date('Ymd-His') . '.csv';
        $handle   = fopen('php://temp', 'r+');
        fputcsv($handle, ['Nomor Pesanan', 'Tanggal', 'Customer', 'Status Pesanan', 'Status Pembayaran', 'Subtotal', 'Ongkir', 'Total']);

        foreach ($orders as $row) {
            fputcsv($handle, [
                $row['order_number'],
                $row['order_date'],
                $row['customer_name'],
                $row['order_status'],
                $row['payment_status'] ?? 'unpaid',
                $row['subtotal'],
                $row['shipping_cost'],
                $row['total'],
            ]);
        }

        rewind($handle);
        $csv = (string) stream_get_contents($handle);
        fclose($handle);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csv);
    }

    /**
     * @return array{0: array, 1: array, 2: array}
     */
    private function buildReportData(): array
    {
        $startDate     = trim((string) $this->request->getGet('start_date'));
        $endDate       = trim((string) $this->request->getGet('end_date'));
        $orderStatus   = trim((string) $this->request->getGet('order_status'));
        $paymentStatus = trim((string) $this->request->getGet('payment_status'));

        $model = new OrderModel();
        $model->scopeWithSummary();

        if ($startDate !== '') {
            $model->where('orders.order_date >=', $startDate . ' 00:00:00');
        }
        if ($endDate !== '') {
            $model->where('orders.order_date <=', $endDate . ' 23:59:59');
        }
        if ($orderStatus !== '') {
            $model->where('orders.order_status', $orderStatus);
        }
        if ($paymentStatus !== '') {
            $model->where('payments.payment_status', $paymentStatus);
        }

        $orders = $model->orderBy('orders.order_date', 'DESC')->findAll();

        $summary = [
            'order_count'      => count($orders),
            'gross_total'      => 0.0,
            'verified_revenue' => 0.0,
            'completed_count'  => 0,
            'cancelled_count'  => 0,
        ];

        foreach ($orders as $order) {
            $amount = (float) $order['total'];
            $summary['gross_total'] += $amount;
            if (($order['payment_status'] ?? '') === 'verified' && $order['order_status'] !== 'cancelled') {
                $summary['verified_revenue'] += $amount;
            }
            if ($order['order_status'] === 'completed') {
                $summary['completed_count']++;
            }
            if ($order['order_status'] === 'cancelled') {
                $summary['cancelled_count']++;
            }
        }

        return [
            $orders,
            $summary,
            [
                'start_date'     => $startDate,
                'end_date'       => $endDate,
                'order_status'   => $orderStatus,
                'payment_status' => $paymentStatus,
            ],
        ];
    }
}
