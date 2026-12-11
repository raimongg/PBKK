<?php

namespace App\Controllers;

use App\Models\CartItemModel;
use App\Models\CartModel;
use App\Models\ProductModel;

class CartController extends BaseController
{
    public function index()
    {
        $userId    = (int) session()->get('user_id');
        $cartModel = new CartModel();
        $cart      = $cartModel->getOrCreateForUser($userId);
        $items     = $cartModel->getDetailedItems((int) $cart['id']);

        $subtotal     = 0.0;
        $hasIssue     = false;
        foreach ($items as &$item) {
            $item['subtotal'] = round((float) $item['price'] * (int) $item['quantity'], 2);
            $item['is_valid'] = $item['status'] === 'active'
                && (int) $item['category_active'] === 1
                && (int) $item['quantity'] <= (int) $item['stock']
                && (int) $item['stock'] > 0;
            if (! $item['is_valid']) {
                $hasIssue = true;
            }
            $subtotal += $item['subtotal'];
        }
        unset($item);

        return view('frontend/cart', [
            'title'    => 'Keranjang Belanja',
            'items'    => $items,
            'subtotal' => round($subtotal, 2),
            'hasIssue' => $hasIssue,
        ]);
    }

    public function add()
    {
        $productId = (int) $this->request->getPost('product_id');
        $quantity  = (int) $this->request->getPost('quantity');

        if ($productId <= 0 || $quantity < 1) {
            return redirect()->back()->with('error', 'Kuantitas produk harus minimal 1.');
        }

        // Validasi ulang produk aktif & stok di server (BR-002, BR-003)
        $product = (new ProductModel())
            ->select('products.*, categories.is_active AS category_active')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.id', $productId)
            ->first();

        if ($product === null || $product['status'] !== 'active' || (int) $product['category_active'] !== 1) {
            return redirect()->back()->with('error', 'Produk ini sedang tidak aktif dan tidak dapat ditambahkan ke keranjang.');
        }

        if ((int) $product['stock'] < 1) {
            return redirect()->back()->with('error', 'Stok produk sedang habis.');
        }

        $userId        = (int) session()->get('user_id');
        $cart          = (new CartModel())->getOrCreateForUser($userId);
        $cartItemModel = new CartItemModel();

        $existing = $cartItemModel
            ->where('cart_id', $cart['id'])
            ->where('product_id', $productId)
            ->first();

        $newQty = $quantity + ($existing ? (int) $existing['quantity'] : 0);
        if ($newQty > (int) $product['stock']) {
            return redirect()->back()->with('error', 'Jumlah di keranjang (' . $newQty . ') melebihi stok tersedia (' . $product['stock'] . ').');
        }

        if ($existing !== null) {
            $cartItemModel->update($existing['id'], ['quantity' => $newQty]);
        } else {
            $cartItemModel->insert([
                'cart_id'    => $cart['id'],
                'product_id' => $productId,
                'quantity'   => $newQty,
            ]);
        }

        return redirect()->to('/cart')->with('success', '"' . $product['name'] . '" berhasil ditambahkan ke keranjang.');
    }

    public function update(int $itemId)
    {
        $quantity = (int) $this->request->getPost('quantity');
        if ($quantity < 1) {
            return redirect()->to('/cart')->with('error', 'Kuantitas item minimal 1.');
        }

        $userId        = (int) session()->get('user_id');
        $cart          = (new CartModel())->getOrCreateForUser($userId);
        $cartItemModel = new CartItemModel();

        $item = $cartItemModel->where('id', $itemId)->where('cart_id', $cart['id'])->first();
        if ($item === null) {
            return redirect()->to('/cart')->with('error', 'Item keranjang tidak ditemukan.');
        }

        $product = (new ProductModel())->find($item['product_id']);
        if ($product === null || $product['status'] !== 'active') {
            return redirect()->to('/cart')->with('error', 'Produk sudah tidak aktif.');
        }

        if ($quantity > (int) $product['stock']) {
            return redirect()->to('/cart')->with('error', 'Stok tersedia untuk "' . $product['name'] . '" hanya ' . $product['stock'] . '.');
        }

        $cartItemModel->update($itemId, ['quantity' => $quantity]);

        return redirect()->to('/cart')->with('success', 'Kuantitas keranjang diperbarui.');
    }

    public function remove(int $itemId)
    {
        $userId        = (int) session()->get('user_id');
        $cart          = (new CartModel())->getOrCreateForUser($userId);
        $cartItemModel = new CartItemModel();

        $item = $cartItemModel->where('id', $itemId)->where('cart_id', $cart['id'])->first();
        if ($item !== null) {
            $cartItemModel->delete($itemId);
        }

        return redirect()->to('/cart')->with('success', 'Item dihapus dari keranjang.');
    }
}
