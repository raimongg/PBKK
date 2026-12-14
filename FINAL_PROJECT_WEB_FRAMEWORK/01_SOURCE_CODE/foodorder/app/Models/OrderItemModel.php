<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table            = 'order_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $allowedFields    = [
        'order_id',
        'menu_id',
        'nama_menu_snapshot',
        'varian',
        'addons',
        'harga_satuan',
        'qty',
        'subtotal',
        'catatan',
        'created_at',
    ];

    public function getByOrderId(int $orderId): array
    {
        return $this->select('order_items.*, menus.gambar, menus.slug')
            ->join('menus', 'menus.id = order_items.menu_id', 'left')
            ->where('order_items.order_id', $orderId)
            ->findAll();
    }
}
