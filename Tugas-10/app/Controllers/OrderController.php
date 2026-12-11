<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Services\OrderService;
use App\Services\StoreSettingService;
use App\Services\UploadService;

class OrderController extends BaseController
{
    public function index()
    {
        $userId        = (int) session()->get('user_id');
        $search        = trim((string) $this->request->getGet('q'));
        $status        = trim((string) $this->request->getGet('status'));
        $paymentStatus = trim((string) $this->request->getGet('payment_status'));

        $model = new OrderModel();
        $model->scopeWithSummary()->where('orders.user_id', $userId);

        if ($search !== '') {
            $model->like('orders.order_number', $search);
        }
        if ($status !== '') {
            $model->where('orders.order_status', $status);
        }
        if ($paymentStatus !== '') {
            $model->where('payments.payment_status', $paymentStatus);
        }

        $orders = $model->orderBy('orders.id', 'DESC')->paginate(10, 'my_orders');

        // Ringkasan riwayat pesanan customer
        $summary = [
            'total'      => (new OrderModel())->where('user_id', $userId)->countAllResults(),
            'pending'    => (new OrderModel())->where('user_id', $userId)->whereIn('order_status', ['pending_payment', 'waiting_verification'])->countAllResults(),
            'in_transit' => (new OrderModel())->where('user_id', $userId)->whereIn('order_status', ['processing', 'shipped'])->countAllResults(),
            'completed'  => (new OrderModel())->where('user_id', $userId)->where('order_status', 'completed')->countAllResults(),
        ];

        return view('frontend/orders/index', [
            'title'         => 'Riwayat Pesanan Saya',
            'orders'        => $orders,
            'pager'         => $model->pager,
            'currentStatus' => $status,
            'summary'       => $summary,
            'filters'       => [
                'q'              => $search,
                'status'         => $status,
                'payment_status' => $paymentStatus,
            ],
        ]);
    }

    public function show(int $id)
    {
        $userId = (int) session()->get('user_id');
        $order  = (new OrderModel())->findDetailed($id);

        // BR-006 / AC-10: Customer hanya boleh melihat pesanan miliknya
        if ($order === null || (int) $order['user_id'] !== $userId) {
            return $this->response->setStatusCode(403)->setBody(view('errors/html/error_403', [
                'message' => 'Anda tidak memiliki akses untuk melihat pesanan ini.',
            ]));
        }

        return view('frontend/orders/show', [
            'title'        => 'Detail Pesanan ' . $order['order_number'],
            'order'        => $order,
            'bankAccounts' => (new StoreSettingService())->getBankAccounts(),
        ]);
    }

    public function invoice(int $id)
    {
        $userId = (int) session()->get('user_id');
        $order  = (new OrderModel())->findDetailed($id);

        if ($order === null || (int) $order['user_id'] !== $userId) {
            return $this->response->setStatusCode(403)->setBody(view('errors/html/error_403', [
                'message' => 'Anda tidak memiliki akses untuk mencetak invoice pesanan ini.',
            ]));
        }

        return view('frontend/orders/invoice', [
            'title'    => 'Invoice ' . $order['order_number'],
            'order'    => $order,
            'store'    => (new StoreSettingService())->all(),
            'backUrl'  => base_url('/orders/' . $id),
        ]);
    }

    public function uploadPayment(int $id)
    {
        $userId = (int) session()->get('user_id');
        $order  = (new OrderModel())->findDetailed($id);

        if ($order === null || (int) $order['user_id'] !== $userId) {
            return $this->response->setStatusCode(403)->setBody(view('errors/html/error_403', [
                'message' => 'Akses ditolak.',
            ]));
        }

        $method = trim((string) $this->request->getPost('method'));
        if ($method === '') {
            $method = 'Transfer Bank BCA';
        }

        $upload = (new UploadService())->storePaymentProof($this->request->getFile('proof_file'), $order['proof_file'] ?? null);
        if (! $upload['ok']) {
            return redirect()->to('/orders/' . $id)->with('error', $upload['error']);
        }

        $result = (new OrderService())->submitPaymentProof($id, $userId, (string) $upload['filename'], $method);
        if (! $result['ok']) {
            return redirect()->to('/orders/' . $id)->with('error', $result['error']);
        }

        return redirect()->to('/orders/' . $id)->with('success', 'Bukti pembayaran berhasil diunggah. Pesanan sedang menunggu verifikasi admin.');
    }

    public function confirmComplete(int $id)
    {
        $userId = (int) session()->get('user_id');
        $result = (new OrderService())->confirmReceivedByCustomer($id, $userId);

        if (! $result['ok']) {
            return redirect()->to('/orders/' . $id)->with('error', $result['error']);
        }

        return redirect()->to('/orders/' . $id)->with('success', 'Terima kasih! Pesanan telah dikonfirmasi selesai.');
    }

    public function cancel(int $id)
    {
        $userId = (int) session()->get('user_id');
        $result = (new OrderService())->cancelUnpaidByCustomer($id, $userId);

        if (! $result['ok']) {
            return redirect()->to('/orders/' . $id)->with('error', $result['error']);
        }

        return redirect()->to('/orders/' . $id)->with('success', 'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan.');
    }

    /**
     * Melayani file bukti pembayaran dari writable/uploads/payments dengan otorisasi ketat.
     */
    public function paymentProof(int $orderId)
    {
        $order = (new OrderModel())->findDetailed($orderId);
        if ($order === null || empty($order['proof_file'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Bukti pembayaran tidak ditemukan.');
        }

        $userId = (int) session()->get('user_id');
        $role   = (string) session()->get('user_role');

        $isOwner = (int) $order['user_id'] === $userId;
        $isStaff = in_array($role, ['admin', 'operator'], true);

        if (! $isOwner && ! $isStaff) {
            return $this->response->setStatusCode(403)->setBody(view('errors/html/error_403', [
                'message' => 'Anda tidak berhak melihat bukti pembayaran ini.',
            ]));
        }

        $filePath = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'payments' . DIRECTORY_SEPARATOR . basename((string) $order['proof_file']);
        if (! is_file($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('File bukti pembayaran tidak ditemukan.');
        }

        $mime = mime_content_type($filePath) ?: 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . basename($filePath) . '"')
            ->setBody((string) file_get_contents($filePath));
    }
}
