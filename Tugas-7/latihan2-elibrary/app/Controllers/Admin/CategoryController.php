<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookCategoryModel;

class CategoryController extends BaseController
{
    protected BookCategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new BookCategoryModel();
    }

    public function index()
    {
        $keyword    = trim((string) $this->request->getGet('q'));
        $categories = $this->categoryModel->getPaginatedCategories($keyword !== '' ? $keyword : null, 8);

        return view('admin/categories/index', [
            'title'      => 'Kelola Kategori Buku - E-Library',
            'categories' => $categories,
            'pager'      => $this->categoryModel->pager,
            'keyword'    => $keyword,
        ]);
    }

    public function create()
    {
        return view('admin/categories/create', [
            'title' => 'Tambah Kategori Buku - E-Library',
        ]);
    }

    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[2]|max_length[100]',
            'description' => 'permit_empty|max_length[1000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));
        $slug = $this->generateUniqueSlug($name);

        $this->categoryModel->insert([
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori buku berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $category = $this->categoryModel->find($id);
        if (! $category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        return view('admin/categories/edit', [
            'title'    => 'Edit Kategori Buku - E-Library',
            'category' => $category,
        ]);
    }

    public function update(int $id)
    {
        $category = $this->categoryModel->find($id);
        if (! $category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        $rules = [
            'name'        => 'required|min_length[2]|max_length[100]',
            'description' => 'permit_empty|max_length[1000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));
        $slug = $this->generateUniqueSlug($name, $id);

        $this->categoryModel->update($id, [
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori buku berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $category = $this->categoryModel->find($id);
        if (! $category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        $this->categoryModel->delete($id);

        return redirect()->to('/admin/categories')->with('success', 'Kategori buku berhasil dihapus.');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = url_title($name, '-', true);
        if ($base === '') {
            $base = 'kategori';
        }

        $slug  = $base;
        $index = 1;

        while (true) {
            $query = $this->categoryModel->where('slug', $slug);
            if ($ignoreId !== null) {
                $query->where('id !=', $ignoreId);
            }
            if (! $query->first()) {
                return $slug;
            }
            $slug = $base . '-' . $index;
            $index++;
        }
    }
}
