<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\CategoryModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $userId = (int) session()->get('user_id');

        $myTotalArticles     = (new ArticleModel())->where('user_id', $userId)->countAllResults();
        $myPublishedArticles = (new ArticleModel())->where('user_id', $userId)->where('status', 'published')->countAllResults();
        $myDraftArticles     = (new ArticleModel())->where('user_id', $userId)->where('status', 'draft')->countAllResults();
        $totalCategories     = (new CategoryModel())->countAll();
        $recentArticles      = (new ArticleModel())->getRecentArticles(5, $userId);

        return view('user/dashboard', [
            'title'               => 'Dashboard Penulis',
            'activeMenu'          => 'dashboard',
            'myTotalArticles'     => $myTotalArticles,
            'myPublishedArticles' => $myPublishedArticles,
            'myDraftArticles'     => $myDraftArticles,
            'totalCategories'     => $totalCategories,
            'recentArticles'      => $recentArticles,
        ]);
    }
}
