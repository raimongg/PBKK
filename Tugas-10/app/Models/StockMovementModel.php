<?php

namespace App\Models;

use CodeIgniter\Model;

class StockMovementModel extends Model
{
    protected $table            = 'stock_movements';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $allowedFields    = [
        'product_id',
        'order_id',
        'movement_type',
        'quantity_change',
        'stock_before',
        'stock_after',
        'note',
        'created_by',
        'created_at',
    ];

    public function scopeWithDetails(): self
    {
        return $this->select('stock_movements.*, products.name AS product_name, products.slug AS product_slug, orders.order_number, users.name AS actor_name')
            ->join('products', 'products.id = stock_movements.product_id')
            ->join('orders', 'orders.id = stock_movements.order_id', 'left')
            ->join('users', 'users.id = stock_movements.created_by', 'left');
    }
}
