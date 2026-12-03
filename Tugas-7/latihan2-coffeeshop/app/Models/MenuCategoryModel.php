<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuCategoryModel extends Model
{
    protected $table            = 'menu_categories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'name',
        'slug',
        'description',
    ];

    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[100]',
        'slug' => 'required|max_length[120]',
    ];

    public function getCategoriesWithMenuCount(): array
    {
        return $this->select('menu_categories.*, COUNT(menus.id) AS menu_count')
            ->join('menus', 'menus.category_id = menu_categories.id', 'left')
            ->groupBy('menu_categories.id')
            ->orderBy('menu_categories.name', 'ASC')
            ->findAll();
    }
}
