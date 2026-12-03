<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\CategoryModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $articleModel  = new ArticleModel();
        $categoryModel = new CategoryModel();
        $userModel     = new UserModel();

        $totalArticles     = $articleModel->countAll();
        $totalCategories   = $categoryModel->countAll();
        $totalUsers        = $userModel->countAll();
        $publishedArticles = (new ArticleModel())->where('status', 'published')->countAllResults();
        $draftArticles     = (new ArticleModel())->where('status', 'draft')->countAllResults();
        $recentArticles    = (new ArticleModel())->getRecentArticles(6);

        return view('admin/dashboard', [
            'title'             => 'Dashboard Admin',
            'activeMenu'        => 'dashboard',
            'totalArticles'     => $totalArticles,
            'totalCategories'   => $totalCategories,
            'totalUsers'        => $totalUsers,
            'publishedArticles' => $publishedArticles,
            'draftArticles'     => $draftArticles,
            'recentArticles'    => $recentArticles,
        ]);
    }
}
