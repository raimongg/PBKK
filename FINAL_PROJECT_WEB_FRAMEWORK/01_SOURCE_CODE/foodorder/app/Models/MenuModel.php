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
        'nama_menu',
        'slug',
        'deskripsi',
        'harga',
        'stok',
        'gambar',
        'is_tersedia',
        'is_baru',
        'varian_json',
    ];

    public function getFilteredMenus(
        ?int $categoryId = null,
        ?string $keyword = null,
        ?string $sort = null,
        bool $onlyAvailable = false,
        ?float $minPrice = null,
        ?float $maxPrice = null,
        ?array $onlyMenuIds = null
    ): array {
        $builder = $this->select('menus.*, categories.nama_kategori, categories.slug AS category_slug')
            ->join('categories', 'categories.id = menus.category_id', 'left');

        if ($onlyAvailable) {
            $builder->where('menus.is_tersedia', 1);
        }

        if ($categoryId) {
            $builder->where('menus.category_id', $categoryId);
        }

        if ($minPrice !== null && $minPrice > 0) {
            $builder->where('menus.harga >=', $minPrice);
        }

        if ($maxPrice !== null && $maxPrice > 0) {
            $builder->where('menus.harga <=', $maxPrice);
        }

        if ($onlyMenuIds !== null) {
            if (empty($onlyMenuIds)) {
                return [];
            }
            $builder->whereIn('menus.id', $onlyMenuIds);
        }

        if ($keyword !== null && trim($keyword) !== '') {
            $kw = trim($keyword);
            $builder->groupStart()
                ->like('menus.nama_menu', $kw)
                ->orLike('menus.deskripsi', $kw)
                ->orLike('categories.nama_kategori', $kw)
                ->groupEnd();
        }

        match ($sort) {
            'price_asc'  => $builder->orderBy('menus.harga', 'ASC'),
            'price_desc' => $builder->orderBy('menus.harga', 'DESC'),
            'name_asc'   => $builder->orderBy('menus.nama_menu', 'ASC'),
            default      => $builder->orderBy('menus.id', 'DESC'),
        };

        return $builder->findAll();
    }

    public function findBySlugWithCategory(string $slug): ?array
    {
        return $this->select('menus.*, categories.nama_kategori')
            ->join('categories', 'categories.id = menus.category_id', 'left')
            ->where('menus.slug', $slug)
            ->first();
    }

    /**
     * Hitung total terjual per menu dari pesanan non-batal.
     *
     * @return array<int, int>
     */
    public function getSoldCountMap(): array
    {
        $rows = $this->db->table('order_items')
            ->select('order_items.menu_id, SUM(order_items.qty) AS total_sold')
            ->join('orders', 'orders.id = order_items.order_id', 'inner')
            ->where('orders.status_pesanan !=', 'dibatalkan')
            ->groupBy('order_items.menu_id')
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row['menu_id']] = (int) $row['total_sold'];
        }

        return $map;
    }

    /**
     * Lengkapi daftar menu dengan badge Terlaris/Baru, rating, favorit, qty keranjang, dan varian terurai.
     */
    public function enrichForStorefront(array $menus, ?int $userId = null): array
    {
        $soldMap   = $this->getSoldCountMap();
        $ratingMap = (new ReviewModel())->getRatingSummaryMap();
        $favIds    = $userId ? (new FavoriteModel())->getUserFavoriteMenuIds($userId) : [];

        // Map qty keranjang per menu untuk user customer login
        $cartQtyMap = [];
        if ($userId) {
            $cartRows = (new CartModel())->select('menu_id, SUM(qty) AS total_qty')
                ->where('user_id', $userId)
                ->groupBy('menu_id')
                ->findAll();
            foreach ($cartRows as $cr) {
                $cartQtyMap[(int) $cr['menu_id']] = (int) $cr['total_qty'];
            }
        }

        // Tentukan top 4 terlaris (minimal 2 porsi terjual)
        arsort($soldMap);
        $topSellerIds = [];
        foreach ($soldMap as $mid => $qty) {
            if ($qty >= 2 && count($topSellerIds) < 4) {
                $topSellerIds[] = (int) $mid;
            }
        }

        foreach ($menus as &$m) {
            $id                 = (int) $m['id'];
            $m['sold_count']    = $soldMap[$id] ?? 0;
            $m['is_terlaris']   = in_array($id, $topSellerIds, true);
            $m['is_baru']       = (int) ($m['is_baru'] ?? 0) === 1;
            $m['rating_avg']    = $ratingMap[$id]['avg'] ?? 0.0;
            $m['rating_count']  = $ratingMap[$id]['count'] ?? 0;
            $m['is_favorite']   = in_array($id, $favIds, true);
            $m['cart_qty']      = $cartQtyMap[$id] ?? 0;
            $m['image_url']     = menu_image_url($m['gambar'] ?? null);
            $m['detail_url']    = site_url('menu/' . $m['slug']);
            $m['varian_config'] = ! empty($m['varian_json']) ? json_decode((string) $m['varian_json'], true) : null;
        }
        unset($m);

        return $menus;
    }

    public function getBestSellers(int $limit = 4, ?int $userId = null): array
    {
        $all = $this->getFilteredMenus(null, null, null, true);
        $all = $this->enrichForStorefront($all, $userId);
        usort($all, static fn ($a, $b) => ($b['sold_count'] <=> $a['sold_count']) ?: ($b['rating_avg'] <=> $a['rating_avg']));
        return array_slice($all, 0, $limit);
    }
}
