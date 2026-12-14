<?php

namespace App\Models;

use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table            = 'carts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'user_id',
        'menu_id',
        'qty',
        'varian',
        'addons',
        'harga_tambahan',
        'catatan',
    ];

    public function getUserCartItems(int $userId): array
    {
        $items = $this->select('carts.*, menus.nama_menu, menus.slug, menus.harga, menus.stok, menus.gambar, menus.is_tersedia, categories.nama_kategori')
            ->join('menus', 'menus.id = carts.menu_id', 'inner')
            ->join('categories', 'categories.id = menus.category_id', 'left')
            ->where('carts.user_id', $userId)
            ->orderBy('carts.created_at', 'DESC')
            ->findAll();

        foreach ($items as &$item) {
            $extra              = (float) ($item['harga_tambahan'] ?? 0);
            $item['harga_unit'] = (float) $item['harga'] + $extra;
            $item['subtotal']   = $item['harga_unit'] * (int) $item['qty'];
        }
        unset($item);

        return $items;
    }

    /**
     * @return array{count: int, total: float}
     */
    public function getUserSummary(int $userId): array
    {
        $items = $this->getUserCartItems($userId);
        $count = 0;
        $total = 0.0;
        foreach ($items as $item) {
            $count += (int) $item['qty'];
            $total += (float) $item['subtotal'];
        }
        return ['count' => $count, 'total' => $total];
    }
}
