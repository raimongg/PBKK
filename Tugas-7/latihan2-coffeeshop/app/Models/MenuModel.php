<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table            = 'menus';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'category_id',
        'name',
        'slug',
        'price',
        'stock',
        'description',
        'image',
        'is_available',
    ];

    protected $validationRules = [
        'category_id'  => 'required|is_natural_no_zero',
        'name'         => 'required|min_length[2]|max_length[150]',
        'price'        => 'required|integer|greater_than_equal_to[1000]',
        'stock'        => 'required|integer|greater_than_equal_to[0]',
        'is_available' => 'required|in_list[0,1]',
    ];

    protected $validationMessages = [
        'category_id' => [
            'required'           => 'Kategori menu wajib dipilih.',
            'is_natural_no_zero' => 'Kategori menu tidak valid.',
        ],
        'name' => [
            'required'   => 'Nama menu wajib diisi.',
            'min_length' => 'Nama menu minimal 2 karakter.',
        ],
        'price' => [
            'required'              => 'Harga menu wajib diisi.',
            'integer'               => 'Harga menu harus berupa angka.',
            'greater_than_equal_to' => 'Harga menu minimal Rp 1.000.',
        ],
        'stock' => [
            'required'              => 'Stok menu wajib diisi.',
            'integer'               => 'Stok menu harus berupa angka.',
            'greater_than_equal_to' => 'Stok tidak boleh kurang dari 0.',
        ],
    ];

    public function getMenusWithCategory(
        ?string $keyword = null,
        ?int $categoryId = null,
        bool $onlyAvailable = false,
        int $perPage = 6
    ): array {
        $this->select('menus.*, menu_categories.name AS category_name, menu_categories.slug AS category_slug')
            ->join('menu_categories', 'menu_categories.id = menus.category_id', 'left');

        if ($onlyAvailable) {
            $this->where('menus.is_available', 1);
        }

        if (! empty($categoryId)) {
            $this->where('menus.category_id', $categoryId);
        }

        if (! empty($keyword)) {
            $this->groupStart()
                ->like('menus.name', $keyword)
                ->orLike('menus.description', $keyword)
                ->orLike('menu_categories.name', $keyword)
                ->groupEnd();
        }

        return $this->orderBy('menus.id', 'DESC')->paginate($perPage, 'menus');
    }

    public function getMenuDetail(int $id): ?array
    {
        $row = $this->select('menus.*, menu_categories.name AS category_name, menu_categories.slug AS category_slug')
            ->join('menu_categories', 'menu_categories.id = menus.category_id', 'left')
            ->where('menus.id', $id)
            ->first();

        return $row ?: null;
    }

    public function getFeaturedMenus(int $limit = 6): array
    {
        return $this->select('menus.*, menu_categories.name AS category_name')
            ->join('menu_categories', 'menu_categories.id = menus.category_id', 'left')
            ->where('menus.is_available', 1)
            ->orderBy('menus.id', 'ASC')
            ->findAll($limit);
    }
}
