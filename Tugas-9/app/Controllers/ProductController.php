<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class ProductController extends BaseController
{
    public function index()
    {
        $search       = trim((string) $this->request->getGet('q'));
        $categorySlug = trim((string) $this->request->getGet('category'));
        $sort         = (string) ($this->request->getGet('sort') ?: 'latest');

        $productModel = new ProductModel();
        $productModel->scopePublicCatalog($search, $categorySlug, $sort);

        $products   = $productModel->paginate(8, 'catalog');
        $categories = (new CategoryModel())->getActiveCategories();

        return view('frontend/products/index', [
            'title'      => 'Katalog Produk',
            'products'   => $products,
            'pager'      => $productModel->pager,
            'categories' => $categories,
            'filters'    => [
                'q'        => $search,
                'category' => $categorySlug,
                'sort'     => $sort,
            ],
        ]);
    }

    public function show(string $slug)
    {
        $product = (new ProductModel())->findActiveBySlug($slug);
        if ($product === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk tidak ditemukan atau sudah tidak tersedia.');
        }

        $related = (new ProductModel())
            ->scopePublicCatalog(null, (string) $product['category_slug'], 'latest')
            ->where('products.id !=', $product['id'])
            ->findAll(4);

        return view('frontend/products/show', [
            'title'   => $product['name'],
            'product' => $product,
            'related' => $related,
        ]);
    }
}
