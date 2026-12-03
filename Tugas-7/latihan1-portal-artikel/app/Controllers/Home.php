<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    public function index(): string
    {
        $articleModel  = new ArticleModel();
        $categoryModel = new CategoryModel();

        $keyword    = trim((string) $this->request->getGet('q'));
        $categoryId = $this->request->getGet('category');
        $categoryId = is_numeric($categoryId) && (int) $categoryId > 0 ? (int) $categoryId : null;

        $articles   = $articleModel->getArticlesWithRelations($keyword, $categoryId, 'published', null, 6);
        $pager      = $articleModel->pager;
        $categories = $categoryModel->getPublishedWithArticleCount();

        $activeCategory = null;
        if ($categoryId !== null) {
            foreach ($categories as $cat) {
                if ((int) $cat['id'] === $categoryId) {
                    $activeCategory = $cat;
                    break;
                }
            }
        }

        $totalPublished = (new ArticleModel())->where('status', 'published')->countAllResults();

        return view('home/index', [
            'title'          => 'Portal Artikel & Berita Kampus',
            'articles'       => $articles,
            'pager'          => $pager,
            'categories'     => $categories,
            'keyword'        => $keyword,
            'categoryId'     => $categoryId,
            'activeCategory' => $activeCategory,
            'totalPublished' => $totalPublished,
        ]);
    }

    public function detail(int $id): string
    {
        $articleModel = new ArticleModel();
        $article      = $articleModel->getArticleDetail($id);

        if (! $article) {
            throw PageNotFoundException::forPageNotFound('Artikel yang Anda cari tidak ditemukan.');
        }

        // Only allow viewing draft articles if admin or article author
        if ($article['status'] !== 'published') {
            $isAdmin = session()->get('isLoggedIn') && session()->get('role') === 'admin';
            $isOwner = session()->get('isLoggedIn') && (int) session()->get('user_id') === (int) $article['user_id'];

            if (! $isAdmin && ! $isOwner) {
                throw PageNotFoundException::forPageNotFound('Artikel ini belum dipublikasikan.');
            }
        }

        $relatedArticles = $articleModel->getRelatedArticles((int) $article['category_id'], (int) $article['id'], 3);
        $categories      = (new CategoryModel())->getPublishedWithArticleCount();

        return view('home/detail', [
            'title'           => $article['title'] . ' - Portal Kampus',
            'article'         => $article,
            'relatedArticles' => $relatedArticles,
            'categories'      => $categories,
        ]);
    }
}
