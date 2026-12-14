<?php

namespace App\Controllers;

use App\Models\OrderItemModel;
use App\Models\ReviewModel;

class ReviewController extends BaseController
{
    public function store()
    {
        $userId = (int) session()->get('user_id');

        $rules = [
            'menu_id'  => 'required|is_natural_no_zero',
            'order_id' => 'permit_empty|is_natural_no_zero',
            'rating'   => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
            'komentar' => 'required|min_length[5]|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $menuId  = (int) $this->request->getPost('menu_id');
        $orderId = $this->request->getPost('order_id') ? (int) $this->request->getPost('order_id') : null;

        // Pastikan customer pernah menyelesaikan pesanan menu ini
        $builder = (new OrderItemModel())
            ->select('order_items.order_id')
            ->join('orders', 'orders.id = order_items.order_id', 'inner')
            ->where('orders.user_id', $userId)
            ->where('orders.status_pesanan', 'selesai')
            ->where('order_items.menu_id', $menuId);

        if ($orderId) {
            $builder->where('orders.id', $orderId);
        }

        $verified = $builder->first();
        if (! $verified) {
            return redirect()->back()->with('error', 'Ulasan hanya dapat dikirim setelah pesanan menu ini berstatus selesai.');
        }

        $reviewModel = new ReviewModel();
        $resolvedOrderId = (int) $verified['order_id'];

        // Cegah duplikasi ulasan untuk order+menu yang sama
        $existing = $reviewModel
            ->where('user_id', $userId)
            ->where('menu_id', $menuId)
            ->where('order_id', $resolvedOrderId)
            ->first();

        $payload = [
            'user_id'    => $userId,
            'menu_id'    => $menuId,
            'order_id'   => $resolvedOrderId,
            'rating'     => (int) $this->request->getPost('rating'),
            'komentar'   => trim((string) $this->request->getPost('komentar')),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        if ($existing) {
            $reviewModel->update($existing['id'], $payload);
            return redirect()->back()->with('success', 'Ulasan Anda berhasil diperbarui.');
        }

        $reviewModel->insert($payload);
        return redirect()->back()->with('success', 'Terima kasih! Rating dan ulasan Anda telah disimpan.');
    }
}
