<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table            = 'categories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'nama_kategori',
        'slug',
        'deskripsi',
        'ikon',
    ];

    public function getWithMenuCount(): array
    {
        return $this->select('categories.*, COUNT(menus.id) AS total_menu')
            ->join('menus', 'menus.category_id = categories.id', 'left')
            ->groupBy('categories.id')
            ->orderBy('categories.nama_kategori', 'ASC')
            ->findAll();
    }
}
