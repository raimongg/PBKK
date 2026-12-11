<?php

namespace App\Controllers;

use App\Models\AddressModel;
use App\Models\CartModel;
use App\Services\OrderService;
use App\Services\StoreSettingService;

class CheckoutController extends BaseController
{
    public function index()
    {
        $userId    = (int) session()->get('user_id');
        $cartModel = new CartModel();
        $cart      = $cartModel->getOrCreateForUser($userId);
        $items     = $cartModel->getDetailedItems((int) $cart['id']);

        if ($items === []) {
            return redirect()->to('/cart')->with('warning', 'Keranjang Anda masih kosong. Tambahkan produk terlebih dahulu.');
        }

        $subtotal = 0.0;
        foreach ($items as &$item) {
            if ($item['status'] !== 'active' || (int) $item['category_active'] !== 1 || (int) $item['quantity'] > (int) $item['stock']) {
                return redirect()->to('/cart')->with('error', 'Beberapa item di keranjang memiliki kendala stok/status. Periksa kembali keranjang Anda.');
            }
            $item['subtotal'] = round((float) $item['price'] * (int) $item['quantity'], 2);
            $subtotal += $item['subtotal'];
        }
        unset($item);

        // Token anti double-submit (PRD Bagian 13)
        $checkoutToken = bin2hex(random_bytes(16));
        session()->set('checkout_token', $checkoutToken);

        $shippingOptions = (new StoreSettingService())->getShippingOptions();

        return view('frontend/checkout', [
            'title'           => 'Checkout Pesanan',
            'items'           => $items,
            'subtotal'        => round($subtotal, 2),
            'addresses'       => (new AddressModel())->getByUser($userId),
            'shippingOptions' => $shippingOptions,
            'checkoutToken'   => $checkoutToken,
        ]);
    }

    public function process()
    {
        // Validasi anti double-submit
        $submittedToken = (string) $this->request->getPost('checkout_token');
        $expectedToken  = (string) session()->get('checkout_token');
        if ($expectedToken !== '' && ! hash_equals($expectedToken, $submittedToken)) {
            return redirect()->to('/checkout')->with('warning', 'Permintaan checkout ganda terdeteksi. Silakan tinjau kembali pesanan Anda.');
        }
        session()->remove('checkout_token');

        $rules = [
            'address_id'       => 'required|is_natural_no_zero',
            'shipping_service' => 'required|in_list[hemat,reguler,ekspres]',
            'notes'            => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/checkout')->withInput()->with('errors', $this->validator->getErrors());
        }

        $userId          = (int) session()->get('user_id');
        $addressId       = (int) $this->request->getPost('address_id');
        $shippingService = (string) $this->request->getPost('shipping_service');
        $notes           = (string) $this->request->getPost('notes');

        $result = (new OrderService())->createOrderFromCart($userId, $addressId, $shippingService, $notes);

        if (! $result['ok']) {
            return redirect()->to('/cart')->with('error', $result['error']);
        }

        return redirect()->to('/orders/' . $result['order_id'])
            ->with('success', 'Pesanan ' . $result['order_number'] . ' berhasil dibuat! Silakan lakukan pembayaran dan unggah bukti transfer.');
    }
}
