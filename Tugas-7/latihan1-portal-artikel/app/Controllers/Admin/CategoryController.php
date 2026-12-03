<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use CodeIgniter\HTTP\RedirectResponse;

class CategoryController extends BaseController
{
    public function index(): string
    {
        $categoryModel = new CategoryModel();
        $categories    = $categoryModel->getWithArticleCount();

        return view('admin/categories/index', [
            'title'      => 'Kelola Kategori',
            'activeMenu' => 'categories',
            'categories' => $categories,
        ]);
    }

    public function create(): string
    {
        return view('admin/categories/create', [
            'title'      => 'Tambah Kategori Baru',
            'activeMenu' => 'categories',
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'name'        => 'required|min_length[2]|max_length[100]',
            'description' => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $categoryModel = new CategoryModel();
        $name          = trim((string) $this->request->getPost('name'));
        $slug          = $categoryModel->generateUniqueSlug($name);

        $categoryModel->skipValidation(true)->insert([
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')),
        ]);

        return redirect()->to('/admin/categories')
            ->with('success', 'Kategori "' . $name . '" berhasil ditambahkan.');
    }

    public function edit(int $id): string|RedirectResponse
    {
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Data kategori tidak ditemukan.');
        }

        return view('admin/categories/edit', [
            'title'      => 'Edit Kategori',
            'activeMenu' => 'categories',
            'category'   => $category,
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Data kategori tidak ditemukan.');
        }

        $rules = [
            'name'        => 'required|min_length[2]|max_length[100]',
            'description' => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));
        $slug = $categoryModel->generateUniqueSlug($name, $id);

        $categoryModel->skipValidation(true)->update($id, [
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')),
        ]);

        return redirect()->to('/admin/categories')
            ->with('success', 'Kategori "' . $name . '" berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Data kategori tidak ditemukan.');
        }

        $categoryModel->delete($id);

        return redirect()->to('/admin/categories')
            ->with('success', 'Kategori "' . $category['name'] . '" berhasil dihapus.');
    }
}
