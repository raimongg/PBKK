<?php

namespace App\Controllers;

use App\Models\FavoriteModel;
use App\Models\MenuModel;

class FavoriteController extends BaseController
{
    public function toggle()
    {
        $userId = (int) session()->get('user_id');
        $menuId = (int) $this->request->getPost('menu_id');

        $menu = (new MenuModel())->find($menuId);
        if (! $menu) {
            return $this->response->setStatusCode(404)->setJSON(['ok' => false, 'message' => 'Menu tidak ditemukan.']);
        }

        $favModel = new FavoriteModel();
        $existing = $favModel->where('user_id', $userId)->where('menu_id', $menuId)->first();

        if ($existing) {
            $favModel->delete($existing['id']);
            $isFavorite = false;
            $message    = $menu['nama_menu'] . ' dihapus dari favorit.';
        } else {
            $favModel->insert([
                'user_id'    => $userId,
                'menu_id'    => $menuId,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $isFavorite = true;
            $message    = $menu['nama_menu'] . ' disimpan ke favorit.';
        }

        if ($this->request->isAJAX() || str_contains((string) $this->request->getHeaderLine('Accept'), 'application/json')) {
            return $this->response->setJSON([
                'ok'         => true,
                'isFavorite' => $isFavorite,
                'menuId'     => $menuId,
                'message'    => $message,
                'csrfHash'   => csrf_hash(),
            ]);
        }

        return redirect()->back()->with('success', $message);
    }
}
