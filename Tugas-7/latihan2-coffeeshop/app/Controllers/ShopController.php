<?php

namespace App\Controllers;

use App\Models\MenuCategoryModel;
use App\Models\MenuModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ShopController extends BaseController
{
    public function index(): string
    {
        $categoryModel = new MenuCategoryModel();
        $menuModel     = new MenuModel();

        return view('shop/home', [
            'title'         => 'Beranda - Kopi Nusantara',
            'categories'    => $categoryModel->getCategoriesWithMenuCount(),
            'featuredMenus' => $menuModel->getFeaturedMenus(6),
        ]);
    }

    public function catalog(): string
    {
        $categoryModel = new MenuCategoryModel();
        $menuModel     = new MenuModel();

        $keyword    = trim((string) $this->request->getGet('q'));
        $categoryId = $this->request->getGet('category');
        $categoryId = is_numeric($categoryId) ? (int) $categoryId : null;

        $menus = $menuModel->getMenusWithCategory($keyword ?: null, $categoryId, true, 6);

        return view('shop/catalog', [
            'title'            => 'Etalase Menu - Kopi Nusantara',
            'menus'            => $menus,
            'pager'            => $menuModel->pager,
            'categories'       => $categoryModel->orderBy('name', 'ASC')->findAll(),
            'keyword'          => $keyword,
            'selectedCategory' => $categoryId,
        ]);
    }

    public function detail(int $id): string
    {
        $menuModel = new MenuModel();
        $menu      = $menuModel->getMenuDetail($id);

        if (! $menu) {
            throw PageNotFoundException::forPageNotFound('Menu kopi tidak ditemukan.');
        }

        $relatedMenus = $menuModel->select('menus.*, menu_categories.name AS category_name')
            ->join('menu_categories', 'menu_categories.id = menus.category_id', 'left')
            ->where('menus.category_id', $menu['category_id'])
            ->where('menus.id !=', $menu['id'])
            ->where('menus.is_available', 1)
            ->findAll(3);

        return view('shop/detail', [
            'title'        => $menu['name'] . ' - Kopi Nusantara',
            'menu'         => $menu,
            'relatedMenus' => $relatedMenus,
        ]);
    }
}
