<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\CategoryModel;
use CodeIgniter\HTTP\RedirectResponse;

class ArticleController extends BaseController
{
    public function index(): string
    {
        $articleModel  = new ArticleModel();
        $categoryModel = new CategoryModel();

        $keyword    = trim((string) $this->request->getGet('q'));
        $categoryId = $this->request->getGet('category');
        $categoryId = is_numeric($categoryId) && (int) $categoryId > 0 ? (int) $categoryId : null;
        $status     = (string) $this->request->getGet('status');
        $status     = in_array($status, ['draft', 'published'], true) ? $status : null;

        $articles   = $articleModel->getArticlesWithRelations($keyword, $categoryId, $status, null, 8);
        $pager      = $articleModel->pager;
        $categories = $categoryModel->orderBy('name', 'ASC')->findAll();

        return view('admin/articles/index', [
            'title'      => 'Kelola Artikel',
            'activeMenu' => 'articles',
            'articles'   => $articles,
            'pager'      => $pager,
            'categories' => $categories,
            'keyword'    => $keyword,
            'categoryId' => $categoryId,
            'status'     => $status,
        ]);
    }

    public function create(): string
    {
        $categories = (new CategoryModel())->orderBy('name', 'ASC')->findAll();

        return view('admin/articles/create', [
            'title'      => 'Tulis Artikel Baru',
            'activeMenu' => 'articles',
            'categories' => $categories,
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'category_id' => 'required|is_natural_no_zero',
            'title'       => 'required|min_length[5]|max_length[180]',
            'summary'     => 'required|min_length[10]',
            'content'     => 'required|min_length[20]',
            'status'      => 'required|in_list[draft,published]',
        ];

        $file = $this->request->getFile('thumbnail');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['thumbnail'] = 'uploaded[thumbnail]|is_image[thumbnail]|max_size[thumbnail,2048]|mime_in[thumbnail,image/jpg,image/jpeg,image/png,image/webp]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $thumbnailName = null;
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'articles';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $thumbnailName = $file->getRandomName();
            $file->move($uploadDir, $thumbnailName);
        }

        $articleModel = new ArticleModel();
        $title        = trim((string) $this->request->getPost('title'));
        $slug         = $articleModel->generateUniqueSlug($title);

        $articleModel->skipValidation(true)->insert([
            'category_id' => (int) $this->request->getPost('category_id'),
            'user_id'     => (int) session()->get('user_id'),
            'title'       => $title,
            'slug'        => $slug,
            'summary'     => trim((string) $this->request->getPost('summary')),
            'content'     => trim((string) $this->request->getPost('content')),
            'thumbnail'   => $thumbnailName,
            'status'      => (string) $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/articles')
            ->with('success', 'Artikel "' . $title . '" berhasil disimpan.');
    }

    public function edit(int $id): string|RedirectResponse
    {
        $articleModel = new ArticleModel();
        $article      = $articleModel->find($id);

        if (! $article) {
            return redirect()->to('/admin/articles')
                ->with('error', 'Artikel tidak ditemukan.');
        }

        $categories = (new CategoryModel())->orderBy('name', 'ASC')->findAll();

        return view('admin/articles/edit', [
            'title'      => 'Edit Artikel',
            'activeMenu' => 'articles',
            'article'    => $article,
            'categories' => $categories,
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $articleModel = new ArticleModel();
        $article      = $articleModel->find($id);

        if (! $article) {
            return redirect()->to('/admin/articles')
                ->with('error', 'Artikel tidak ditemukan.');
        }

        $rules = [
            'category_id' => 'required|is_natural_no_zero',
            'title'       => 'required|min_length[5]|max_length[180]',
            'summary'     => 'required|min_length[10]',
            'content'     => 'required|min_length[20]',
            'status'      => 'required|in_list[draft,published]',
        ];

        $file = $this->request->getFile('thumbnail');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['thumbnail'] = 'uploaded[thumbnail]|is_image[thumbnail]|max_size[thumbnail,2048]|mime_in[thumbnail,image/jpg,image/jpeg,image/png,image/webp]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $thumbnailName = $article['thumbnail'];
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'articles';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $newThumbnail = $file->getRandomName();
            $file->move($uploadDir, $newThumbnail);

            $this->deleteThumbnailFile($article['thumbnail']);
            $thumbnailName = $newThumbnail;
        }

        $title = trim((string) $this->request->getPost('title'));
        $slug  = $articleModel->generateUniqueSlug($title, $id);

        $articleModel->skipValidation(true)->update($id, [
            'category_id' => (int) $this->request->getPost('category_id'),
            'title'       => $title,
            'slug'        => $slug,
            'summary'     => trim((string) $this->request->getPost('summary')),
            'content'     => trim((string) $this->request->getPost('content')),
            'thumbnail'   => $thumbnailName,
            'status'      => (string) $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/articles')
            ->with('success', 'Artikel "' . $title . '" berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $articleModel = new ArticleModel();
        $article      = $articleModel->find($id);

        if (! $article) {
            return redirect()->to('/admin/articles')
                ->with('error', 'Artikel tidak ditemukan.');
        }

        $this->deleteThumbnailFile($article['thumbnail']);
        $articleModel->delete($id);

        return redirect()->to('/admin/articles')
            ->with('success', 'Artikel "' . $article['title'] . '" berhasil dihapus.');
    }

    private function deleteThumbnailFile(?string $filename): void
    {
        if (! $filename || str_starts_with($filename, 'sample-')) {
            return;
        }

        $filePath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'articles' . DIRECTORY_SEPARATOR . $filename;
        if (is_file($filePath)) {
            @unlink($filePath);
        }
    }
}
