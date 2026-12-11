<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use Config\ShopEase;

class HomeController extends BaseController
{
    public function index()
    {
        $categories = (new CategoryModel())->getActiveCategories();

        $featuredProducts = (new ProductModel())
            ->scopePublicCatalog(null, null, 'latest')
            ->findAll(7);

        return view('frontend/home', [
            'title'            => 'Beranda',
            'categories'       => $categories,
            'featuredProducts' => $featuredProducts,
            'shippingOptions'  => config(ShopEase::class)->shippingOptions,
        ]);
    }
}
