<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\FavoriteModel;
use App\Models\MenuModel;
use App\Models\OrderItemModel;
use App\Models\ReviewModel;
use App\Models\VoucherModel;

class Home extends BaseController
{
    private function parsePriceFilter(): array
    {
        $preset   = (string) ($this->request->getGet('price_range') ?? '');
        $minPrice = $this->request->getGet('min_price');
        $maxPrice = $this->request->getGet('max_price');

        $min = ($minPrice !== null && $minPrice !== '') ? (float) $minPrice : null;
        $max = ($maxPrice !== null && $maxPrice !== '') ? (float) $maxPrice : null;

        if ($preset === 'under20') {
            $min = null;
            $max = 20000.0;
        } elseif ($preset === '20to50') {
            $min = 20000.0;
            $max = 50000.0;
        } elseif ($preset === 'over50') {
            $min = 50000.0;
            $max = null;
        }

        return ['preset' => $preset, 'min' => $min, 'max' => $max];
    }

    public function index(): string
    {
        $categoryModel = new CategoryModel();
        $menuModel     = new MenuModel();
        $voucherModel  = new VoucherModel();

        // Jika datang dari QR meja (?meja=Meja+05), simpan di session
        $qrTable = trim((string) ($this->request->getGet('meja') ?? ''));
        if ($qrTable !== '') {
            session()->set('selected_order_type', 'dine_in');
            session()->set('selected_table', substr($qrTable, 0, 20));
        }

        $userId         = (session()->get('isLoggedIn') && session()->get('user_role') === 'customer') ? (int) session()->get('user_id') : null;
        $categoryId     = $this->request->getGet('category') ? (int) $this->request->getGet('category') : null;
        $keyword        = $this->request->getGet('q');
        $sort           = $this->request->getGet('sort');
        $onlyFavorites  = $this->request->getGet('favorites') === '1' && $userId !== null;
        $price          = $this->parsePriceFilter();

        $onlyIds = null;
        if ($onlyFavorites) {
            $onlyIds = (new FavoriteModel())->getUserFavoriteMenuIds($userId);
        }

        $categories  = $categoryModel->getWithMenuCount();
        $menus       = $menuModel->getFilteredMenus($categoryId, $keyword, $sort, true, $price['min'], $price['max'], $onlyIds);
        $menus       = $menuModel->enrichForStorefront($menus, $userId);
        $bestSellers = $menuModel->getBestSellers(4, $userId);
        $vouchers    = $voucherModel->getActiveVouchers();

        return view('front/home', [
            'title'          => 'ManganRek (FOODORDER) - Satu Restoran, Banyak Cita Rasa Dunia',
            'categories'     => $categories,
            'menus'          => $menus,
            'bestSellers'    => $bestSellers,
            'vouchers'       => $vouchers,
            'activeCategory' => $categoryId,
            'onlyFavorites'  => $onlyFavorites,
            'keyword'        => $keyword,
            'sort'           => $sort,
            'priceRange'     => $price['preset'],
            'minPrice'       => $price['min'],
            'maxPrice'       => $price['max'],
            'storeStatus'    => store_open_status(),
        ]);
    }

    public function apiMenus()
    {
        $menuModel     = new MenuModel();
        $userId        = (session()->get('isLoggedIn') && session()->get('user_role') === 'customer') ? (int) session()->get('user_id') : null;
        $categoryId    = $this->request->getGet('category') ? (int) $this->request->getGet('category') : null;
        $keyword       = $this->request->getGet('q');
        $sort          = $this->request->getGet('sort');
        $onlyFavorites = $this->request->getGet('favorites') === '1' && $userId !== null;
        $price         = $this->parsePriceFilter();

        $onlyIds = null;
        if ($onlyFavorites) {
            $onlyIds = (new FavoriteModel())->getUserFavoriteMenuIds($userId);
        }

        $menus = $menuModel->getFilteredMenus($categoryId, $keyword, $sort, true, $price['min'], $price['max'], $onlyIds);
        $menus = $menuModel->enrichForStorefront($menus, $userId);

        return $this->response->setJSON([
            'ok'    => true,
            'count' => count($menus),
            'menus' => $menus,
        ]);
    }

    public function detail(string $slug)
    {
        $menuModel   = new MenuModel();
        $reviewModel = new ReviewModel();
        $menu        = $menuModel->findBySlugWithCategory($slug);

        if (! $menu) {
            return redirect()->to('/')->with('error', 'Menu yang Anda cari tidak ditemukan.');
        }

        $userId   = (session()->get('isLoggedIn') && session()->get('user_role') === 'customer') ? (int) session()->get('user_id') : null;
        $enriched = $menuModel->enrichForStorefront([$menu], $userId);
        $menu     = $enriched[0];

        $reviews = $reviewModel->getByMenuId((int) $menu['id']);

        // Cek apakah customer pernah menyelesaikan pesanan menu ini (untuk boleh menulis ulasan)
        $canReview = false;
        if ($userId) {
            $completedOrder = (new OrderItemModel())
                ->select('order_items.order_id')
                ->join('orders', 'orders.id = order_items.order_id', 'inner')
                ->where('orders.user_id', $userId)
                ->where('orders.status_pesanan', 'selesai')
                ->where('order_items.menu_id', (int) $menu['id'])
                ->first();
            $canReview = $completedOrder !== null;
        }

        $relatedMenus = $menuModel->select('menus.*, categories.nama_kategori')
            ->join('categories', 'categories.id = menus.category_id', 'left')
            ->where('menus.category_id', $menu['category_id'])
            ->where('menus.id !=', $menu['id'])
            ->where('menus.is_tersedia', 1)
            ->limit(4)
            ->findAll();
        $relatedMenus = $menuModel->enrichForStorefront($relatedMenus, $userId);

        return view('front/menu_detail', [
            'title'        => $menu['nama_menu'] . ' - ManganRek (FOODORDER)',
            'menu'         => $menu,
            'reviews'      => $reviews,
            'canReview'    => $canReview,
            'relatedMenus' => $relatedMenus,
        ]);
    }
}
