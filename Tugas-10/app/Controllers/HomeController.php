<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Services\StoreSettingService;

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
            'shippingOptions'  => (new StoreSettingService())->getShippingOptions(),
        ]);
    }
}
