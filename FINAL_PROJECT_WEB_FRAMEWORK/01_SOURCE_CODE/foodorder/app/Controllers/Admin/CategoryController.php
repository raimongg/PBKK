<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\MenuModel;

class CategoryController extends BaseController
{
    public function index(): string
    {
        $categoryModel = new CategoryModel();

        return view('admin/categories/index', [
            'title'      => 'Kelola Kategori - ManganRek (FOODORDER)',
            'categories' => $categoryModel->getWithMenuCount(),
        ]);
    }

    public function create(): string
    {
        return view('admin/categories/form', [
            'title'    => 'Tambah Kategori - ManganRek (FOODORDER)',
            'category' => null,
            'action'   => site_url('admin/categories/store'),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_kategori' => [
                'rules'  => 'required|min_length[2]|max_length[100]',
                'errors' => [
                    'required'   => 'Nama kategori wajib diisi.',
                    'min_length' => 'Nama kategori minimal 2 karakter.',
                ],
            ],
            'deskripsi' => 'permit_empty|max_length[500]',
            'ikon'      => 'permit_empty|max_length[50]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $categoryModel = new CategoryModel();
        $nama          = trim((string) $this->request->getPost('nama_kategori'));
        $slug          = $this->generateUniqueSlug($categoryModel, make_slug($nama));

        $categoryModel->insert([
            'nama_kategori' => $nama,
            'slug'          => $slug,
            'deskripsi'     => trim((string) $this->request->getPost('deskripsi')) ?: null,
            'ikon'          => trim((string) $this->request->getPost('ikon')) ?: 'bi-egg-fried',
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori "' . $nama . '" berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        return view('admin/categories/form', [
            'title'    => 'Edit Kategori - ManganRek (FOODORDER)',
            'category' => $category,
            'action'   => site_url('admin/categories/update/' . $id),
        ]);
    }

    public function update(int $id)
    {
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        $rules = [
            'nama_kategori' => [
                'rules'  => 'required|min_length[2]|max_length[100]',
                'errors' => ['required' => 'Nama kategori wajib diisi.'],
            ],
            'deskripsi' => 'permit_empty|max_length[500]',
            'ikon'      => 'permit_empty|max_length[50]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nama = trim((string) $this->request->getPost('nama_kategori'));
        $slug = $this->generateUniqueSlug($categoryModel, make_slug($nama), $id);

        $categoryModel->update($id, [
            'nama_kategori' => $nama,
            'slug'          => $slug,
            'deskripsi'     => trim((string) $this->request->getPost('deskripsi')) ?: null,
            'ikon'          => trim((string) $this->request->getPost('ikon')) ?: 'bi-egg-fried',
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        $menuModel = new MenuModel();
        $usedCount = $menuModel->where('category_id', $id)->countAllResults();
        if ($usedCount > 0) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Kategori "' . $category['nama_kategori'] . '" tidak dapat dihapus karena masih memiliki ' . $usedCount . ' menu.');
        }

        $categoryModel->delete($id);
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil dihapus.');
    }

    private function generateUniqueSlug(CategoryModel $model, string $baseSlug, ?int $ignoreId = null): string
    {
        $slug  = $baseSlug;
        $index = 1;
        while (true) {
            $builder = $model->where('slug', $slug);
            if ($ignoreId !== null) {
                $builder->where('id !=', $ignoreId);
            }
            if (! $builder->first()) {
                return $slug;
            }
            $slug = $baseSlug . '-' . $index++;
        }
    }
}
