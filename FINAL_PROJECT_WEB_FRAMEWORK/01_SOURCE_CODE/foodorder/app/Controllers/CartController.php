<?php

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\MenuModel;

class CartController extends BaseController
{
    private function wantsJson(): bool
    {
        return $this->request->isAJAX()
            || str_contains((string) $this->request->getHeaderLine('Accept'), 'application/json');
    }

    /**
     * Hitung biaya tambahan varian & add-on secara aman di server berdasarkan definisi menu.
     *
     * @return array{varian: ?string, addons: ?string, extra: float}
     */
    private function resolveVariantAndAddons(array $menu, ?string $selectedVarian, array $selectedAddons): array
    {
        $config = ! empty($menu['varian_json']) ? json_decode((string) $menu['varian_json'], true) : null;
        $extra  = 0.0;
        $vLabel = null;
        $aList  = [];

        if (is_array($config)) {
            if (! empty($selectedVarian) && ! empty($config['options'])) {
                foreach ($config['options'] as $opt) {
                    if (($opt['name'] ?? '') === $selectedVarian) {
                        $vLabel = $opt['name'];
                        $extra += (float) ($opt['price'] ?? 0);
                        break;
                    }
                }
            }
            if (! empty($selectedAddons) && ! empty($config['addons'])) {
                foreach ($config['addons'] as $addon) {
                    if (in_array($addon['name'] ?? '', $selectedAddons, true)) {
                        $aList[] = $addon['name'];
                        $extra  += (float) ($addon['price'] ?? 0);
                    }
                }
            }
        } elseif (! empty($selectedVarian)) {
            $vLabel = substr(trim($selectedVarian), 0, 100);
        }

        return [
            'varian' => $vLabel,
            'addons' => ! empty($aList) ? implode(', ', $aList) : null,
            'extra'  => $extra,
        ];
    }

    public function index(): string
    {
        $cartModel = new CartModel();
        $items     = $cartModel->getUserCartItems((int) session()->get('user_id'));

        $total = 0.0;
        foreach ($items as $item) {
            $total += (float) $item['subtotal'];
        }

        return view('front/cart', [
            'title' => 'Keranjang Belanja - ManganRek (FOODORDER)',
            'items' => $items,
            'total' => $total,
        ]);
    }

    public function add()
    {
        $rules = [
            'menu_id' => 'required|is_natural_no_zero',
            'qty'     => 'required|is_natural_no_zero|less_than_equal_to[50]',
            'catatan' => 'permit_empty|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            if ($this->wantsJson()) {
                return $this->response->setStatusCode(422)->setJSON(['ok' => false, 'message' => 'Input jumlah menu tidak valid.']);
            }
            return redirect()->back()->with('error', 'Input jumlah menu tidak valid.');
        }

        $menuId  = (int) $this->request->getPost('menu_id');
        $qty     = (int) $this->request->getPost('qty');
        $catatan = trim((string) $this->request->getPost('catatan'));
        $varian  = trim((string) $this->request->getPost('varian'));
        $addons  = (array) ($this->request->getPost('addons') ?? []);
        $userId  = (int) session()->get('user_id');

        $menuModel = new MenuModel();
        $menu      = $menuModel->find($menuId);

        if (! $menu || (int) $menu['is_tersedia'] !== 1) {
            $msg = 'Menu tidak tersedia saat ini.';
            return $this->wantsJson()
                ? $this->response->setStatusCode(404)->setJSON(['ok' => false, 'message' => $msg])
                : redirect()->back()->with('error', $msg);
        }

        if ((int) $menu['stok'] < 1) {
            $msg = 'Maaf, stok menu "' . $menu['nama_menu'] . '" sedang habis.';
            return $this->wantsJson()
                ? $this->response->setStatusCode(409)->setJSON(['ok' => false, 'message' => $msg])
                : redirect()->back()->with('error', $msg);
        }

        $resolved  = $this->resolveVariantAndAddons($menu, $varian !== '' ? $varian : null, $addons);
        $cartModel = new CartModel();
        $existing  = $cartModel->where('user_id', $userId)->where('menu_id', $menuId)->first();

        if ($existing) {
            $newQty = (int) $existing['qty'] + $qty;
            if ($newQty > (int) $menu['stok']) {
                $msg = 'Stok tersedia hanya ' . $menu['stok'] . ' porsi.';
                return $this->wantsJson()
                    ? $this->response->setStatusCode(409)->setJSON(['ok' => false, 'message' => $msg])
                    : redirect()->back()->with('error', $msg);
            }
            $updateData = [
                'qty'     => $newQty,
                'catatan' => $catatan !== '' ? $catatan : $existing['catatan'],
            ];
            if ($resolved['varian'] !== null || $resolved['addons'] !== null) {
                $updateData['varian']         = $resolved['varian'];
                $updateData['addons']         = $resolved['addons'];
                $updateData['harga_tambahan'] = $resolved['extra'];
            }
            $cartModel->update($existing['id'], $updateData);
            $finalQty = $newQty;
        } else {
            if ($qty > (int) $menu['stok']) {
                $msg = 'Stok tersedia hanya ' . $menu['stok'] . ' porsi.';
                return $this->wantsJson()
                    ? $this->response->setStatusCode(409)->setJSON(['ok' => false, 'message' => $msg])
                    : redirect()->back()->with('error', $msg);
            }
            $cartModel->insert([
                'user_id'        => $userId,
                'menu_id'        => $menuId,
                'qty'            => $qty,
                'varian'         => $resolved['varian'],
                'addons'         => $resolved['addons'],
                'harga_tambahan' => $resolved['extra'],
                'catatan'        => $catatan !== '' ? $catatan : null,
            ]);
            $finalQty = $qty;
        }

        $msg = $menu['nama_menu'] . ' ditambahkan ke keranjang.';
        if ($this->wantsJson()) {
            $summary = $cartModel->getUserSummary($userId);
            return $this->response->setJSON([
                'ok'        => true,
                'message'   => $msg,
                'menuId'    => $menuId,
                'itemQty'   => $finalQty,
                'cartCount' => $summary['count'],
                'cartTotal' => $summary['total'],
                'csrfHash'  => csrf_hash(),
            ]);
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Endpoint stepper langsung pada kartu menu (- 1 +).
     */
    public function setQty()
    {
        $menuId = (int) $this->request->getPost('menu_id');
        $qty    = (int) $this->request->getPost('qty');
        $userId = (int) session()->get('user_id');

        $menuModel = new MenuModel();
        $menu      = $menuModel->find($menuId);
        if (! $menu || (int) $menu['is_tersedia'] !== 1) {
            return $this->response->setStatusCode(404)->setJSON(['ok' => false, 'message' => 'Menu tidak ditemukan.']);
        }

        $cartModel = new CartModel();
        $existing  = $cartModel->where('user_id', $userId)->where('menu_id', $menuId)->first();

        if ($qty <= 0) {
            if ($existing) {
                $cartModel->delete($existing['id']);
            }
            $summary = $cartModel->getUserSummary($userId);
            return $this->response->setJSON([
                'ok'        => true,
                'message'   => $menu['nama_menu'] . ' dihapus dari keranjang.',
                'menuId'    => $menuId,
                'itemQty'   => 0,
                'cartCount' => $summary['count'],
                'cartTotal' => $summary['total'],
                'csrfHash'  => csrf_hash(),
            ]);
        }

        if ($qty > (int) $menu['stok']) {
            return $this->response->setStatusCode(409)->setJSON([
                'ok'      => false,
                'message' => 'Stok tersedia hanya ' . $menu['stok'] . ' porsi.',
            ]);
        }

        if ($existing) {
            $cartModel->update($existing['id'], ['qty' => $qty]);
        } else {
            $cartModel->insert([
                'user_id'        => $userId,
                'menu_id'        => $menuId,
                'qty'            => $qty,
                'harga_tambahan' => 0,
            ]);
        }

        $summary = $cartModel->getUserSummary($userId);
        return $this->response->setJSON([
            'ok'        => true,
            'message'   => 'Jumlah ' . $menu['nama_menu'] . ' diperbarui menjadi ' . $qty . '.',
            'menuId'    => $menuId,
            'itemQty'   => $qty,
            'cartCount' => $summary['count'],
            'cartTotal' => $summary['total'],
            'csrfHash'  => csrf_hash(),
        ]);
    }

    public function update(int $id)
    {
        $cartModel = new CartModel();
        $userId    = (int) session()->get('user_id');
        $cartItem  = $cartModel->where('id', $id)->where('user_id', $userId)->first();

        if (! $cartItem) {
            return redirect()->to('/cart')->with('error', 'Item keranjang tidak ditemukan.');
        }

        $qty     = (int) $this->request->getPost('qty');
        $catatan = trim((string) $this->request->getPost('catatan'));

        if ($qty <= 0) {
            $cartModel->delete($id);
            return redirect()->to('/cart')->with('success', 'Item dihapus dari keranjang.');
        }

        $menuModel = new MenuModel();
        $menu      = $menuModel->find((int) $cartItem['menu_id']);
        if (! $menu || $qty > (int) $menu['stok']) {
            return redirect()->to('/cart')->with('error', 'Jumlah melebihi stok tersedia (' . ($menu['stok'] ?? 0) . ').');
        }

        $cartModel->update($id, [
            'qty'     => $qty,
            'catatan' => $catatan !== '' ? $catatan : null,
        ]);

        return redirect()->to('/cart')->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function remove(int $id)
    {
        $cartModel = new CartModel();
        $userId    = (int) session()->get('user_id');
        $cartItem  = $cartModel->where('id', $id)->where('user_id', $userId)->first();

        if ($cartItem) {
            $cartModel->delete($id);
            return redirect()->to('/cart')->with('success', 'Item berhasil dihapus dari keranjang.');
        }

        return redirect()->to('/cart')->with('error', 'Item keranjang tidak ditemukan.');
    }

    public function clear()
    {
        $cartModel = new CartModel();
        $cartModel->where('user_id', (int) session()->get('user_id'))->delete();

        return redirect()->to('/cart')->with('success', 'Keranjang berhasil dikosongkan.');
    }
}
