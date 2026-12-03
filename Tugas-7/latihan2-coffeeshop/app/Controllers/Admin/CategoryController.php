<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MenuCategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class CategoryController extends BaseController
{
    public function index(): string
    {
        $categoryModel = new MenuCategoryModel();

        return view('admin/categories/index', [
            'title'      => 'Kelola Kategori Menu - Kopi Nusantara',
            'categories' => $categoryModel->getCategoriesWithMenuCount(),
        ]);
    }

    public function create(): string
    {
        return view('admin/categories/form', [
            'title'    => 'Tambah Kategori Menu - Kopi Nusantara',
            'category' => null,
            'action'   => site_url('admin/categories/store'),
        ]);
    }

    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[2]|max_length[100]',
            'description' => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $categoryModel = new MenuCategoryModel();
        $name          = trim((string) $this->request->getPost('name'));
        $slug          = $this->generateUniqueSlug($categoryModel, $name);

        $categoryModel->insert([
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori "' . $name . '" berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $categoryModel = new MenuCategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        return view('admin/categories/form', [
            'title'    => 'Edit Kategori Menu - Kopi Nusantara',
            'category' => $category,
            'action'   => site_url('admin/categories/update/' . $id),
        ]);
    }

    public function update(int $id)
    {
        $categoryModel = new MenuCategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        $rules = [
            'name'        => 'required|min_length[2]|max_length[100]',
            'description' => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));
        $slug = $this->generateUniqueSlug($categoryModel, $name, $id);

        $categoryModel->update($id, [
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori "' . $name . '" berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $categoryModel = new MenuCategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        $categoryModel->delete($id);

        return redirect()->to('/admin/categories')->with('success', 'Kategori "' . $category['name'] . '" berhasil dihapus.');
    }

    private function generateUniqueSlug(MenuCategoryModel $model, string $name, ?int $ignoreId = null): string
    {
        $baseSlug = url_title($name, '-', true);
        if ($baseSlug === '') {
            $baseSlug = 'kategori';
        }

        $slug    = $baseSlug;
        $counter = 1;

        while (true) {
            $builder = $model->where('slug', $slug);
            if ($ignoreId !== null) {
                $builder->where('id !=', $ignoreId);
            }
            if ($builder->countAllResults() === 0) {
                break;
            }
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }
}
