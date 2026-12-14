<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table            = 'reviews';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $allowedFields    = [
        'user_id',
        'menu_id',
        'order_id',
        'rating',
        'komentar',
        'created_at',
    ];

    public function getByMenuId(int $menuId): array
    {
        return $this->select('reviews.*, users.nama AS user_nama')
            ->join('users', 'users.id = reviews.user_id', 'left')
            ->where('reviews.menu_id', $menuId)
            ->orderBy('reviews.created_at', 'DESC')
            ->findAll();
    }

    /**
     * @return array<int, array{avg: float, count: int}>
     */
    public function getRatingSummaryMap(): array
    {
        $rows = $this->select('menu_id, AVG(rating) AS avg_rating, COUNT(id) AS total_reviews')
            ->groupBy('menu_id')
            ->findAll();

        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row['menu_id']] = [
                'avg'   => round((float) $row['avg_rating'], 1),
                'count' => (int) $row['total_reviews'],
            ];
        }

        return $map;
    }
}
