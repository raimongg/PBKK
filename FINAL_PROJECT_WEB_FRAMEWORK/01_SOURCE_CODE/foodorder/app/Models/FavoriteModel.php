<?php

namespace App\Models;

use CodeIgniter\Model;

class FavoriteModel extends Model
{
    protected $table            = 'favorites';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $allowedFields    = [
        'user_id',
        'menu_id',
        'created_at',
    ];

    public function getUserFavoriteMenuIds(int $userId): array
    {
        $rows = $this->select('menu_id')->where('user_id', $userId)->findAll();
        return array_map(static fn ($r) => (int) $r['menu_id'], $rows);
    }
}
