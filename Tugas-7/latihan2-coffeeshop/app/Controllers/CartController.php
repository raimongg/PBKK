<?php

namespace App\Controllers;

use App\Models\MenuModel;

class CartController extends BaseController
{
    public function index(): string
    {
        $cart  = session()->get('cart') ?? [];
        $total = 0;

        foreach ($cart as $item) {
            $total += (int) $item['price'] * (int) $item['quantity'];
        }

        return view('shop/cart', [
            'title' => 'Keranjang Belanja - Kopi Nusantara',
            'cart'  => $cart,
            'total' => $total,
        ]);
    }

    public function add(int $menuId)
    {
        $menuModel = new MenuModel();
        $menu      = $menuModel->find($menuId);

        if (! $menu || (int) $menu['is_available'] !== 1) {
            return redirect()->back()->with('error', 'Menu tidak ditemukan atau sedang tidak tersedia.');
        }

        $qty = max(1, (int) ($this->request->getPost('quantity') ?? 1));

        $cart       = session()->get('cart') ?? [];
        $currentQty = isset($cart[$menuId]) ? (int) $cart[$menuId]['quantity'] : 0;
        $newQty     = $currentQty + $qty;

        if ((int) $menu['stock'] <= 0) {
            return redirect()->back()->with('error', 'Maaf, stok untuk ' . $menu['name'] . ' sedang habis.');
        }

        if ($newQty > (int) $menu['stock']) {
            return redirect()->back()->with('error', 'Jumlah melebihi stok tersedia (' . $menu['stock'] . ' pcs).');
        }

        $cart[$menuId] = [
            'menu_id'  => (int) $menu['id'],
            'name'     => $menu['name'],
            'price'    => (int) $menu['price'],
            'image'    => $menu['image'],
            'stock'    => (int) $menu['stock'],
            'quantity' => $newQty,
        ];

        session()->set('cart', $cart);

        return redirect()->back()->with('success', $menu['name'] . ' berhasil ditambahkan ke keranjang.');
    }

    public function update()
    {
        $quantities = $this->request->getPost('quantities');
        $cart       = session()->get('cart') ?? [];

        if (! is_array($quantities) || empty($cart)) {
            return redirect()->to('/keranjang')->with('error', 'Keranjang kosong atau data tidak valid.');
        }

        $menuModel = new MenuModel();

        foreach ($quantities as $menuId => $qty) {
            $menuId = (int) $menuId;
            $qty    = (int) $qty;

            if (! isset($cart[$menuId])) {
                continue;
            }

            if ($qty <= 0) {
                unset($cart[$menuId]);
                continue;
            }

            $menu = $menuModel->find($menuId);
            if (! $menu) {
                unset($cart[$menuId]);
                continue;
            }

            $maxStock                  = (int) $menu['stock'];
            $cart[$menuId]['stock']    = $maxStock;
            $cart[$menuId]['price']    = (int) $menu['price'];
            $cart[$menuId]['quantity'] = min($qty, max(1, $maxStock));
        }

        session()->set('cart', $cart);

        return redirect()->to('/keranjang')->with('success', 'Keranjang belanja berhasil diperbarui.');
    }

    public function remove(int $menuId)
    {
        $cart = session()->get('cart') ?? [];

        if (isset($cart[$menuId])) {
            $name = $cart[$menuId]['name'];
            unset($cart[$menuId]);
            session()->set('cart', $cart);

            return redirect()->to('/keranjang')->with('success', $name . ' dihapus dari keranjang.');
        }

        return redirect()->to('/keranjang')->with('error', 'Item tidak ditemukan di keranjang.');
    }
}
