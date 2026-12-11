<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class CategoryController extends BaseController
{
    public function index()
    {
        $search = trim((string) $this->request->getGet('q'));
        $status = (string) $this->request->getGet('status');
        $model  = new CategoryModel();

        $model->select('categories.*, (SELECT COUNT(*) FROM products WHERE products.category_id = categories.id) AS product_count, (SELECT COALESCE(SUM(products.stock), 0) FROM products WHERE products.category_id = categories.id) AS total_stock');
        if ($search !== '') {
            $model->groupStart()
                ->like('categories.name', $search)
                ->orLike('categories.description', $search)
                ->groupEnd();
        }
        if ($status === 'active') {
            $model->where('categories.is_active', 1);
        } elseif ($status === 'inactive') {
            $model->where('categories.is_active', 0);
        }

        $categories = $model->orderBy('categories.id', 'DESC')->paginate(10, 'categories');

        return view('admin/categories/index', [
            'title'      => 'Manajemen Kategori',
            'categories' => $categories,
            'pager'      => $model->pager,
            'search'     => $search,
            'status'     => $status,
        ]);
    }

    public function create()
    {
        return view('admin/categories/form', [
            'title'    => 'Tambah Kategori',
            'category' => null,
            'action'   => base_url('/admin/categories/store'),
        ]);
    }

    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[2]|max_length[120]',
            'description' => 'permit_empty|max_length[1000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new CategoryModel();
        $name  = trim((string) $this->request->getPost('name'));

        $model->insert([
            'name'        => $name,
            'slug'        => $model->generateUniqueSlug($name),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori "' . $name . '" berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $category = (new CategoryModel())->find($id);
        if ($category === null) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        return view('admin/categories/form', [
            'title'    => 'Edit Kategori',
            'category' => $category,
            'action'   => base_url('/admin/categories/' . $id . '/update'),
        ]);
    }

    public function update(int $id)
    {
        $model    = new CategoryModel();
        $category = $model->find($id);
        if ($category === null) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        $rules = [
            'name'        => 'required|min_length[2]|max_length[120]',
            'description' => 'permit_empty|max_length[1000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));

        $model->update($id, [
            'name'        => $name,
            'slug'        => $model->generateUniqueSlug($name, $id),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function toggle(int $id)
    {
        $model    = new CategoryModel();
        $category = $model->find($id);
        if ($category === null) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        $newState = (int) $category['is_active'] === 1 ? 0 : 1;
        $model->update($id, ['is_active' => $newState]);

        return redirect()->to('/admin/categories')->with('success', 'Status kategori berhasil diubah.');
    }

    public function delete(int $id)
    {
        $model    = new CategoryModel();
        $category = $model->find($id);
        if ($category === null) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        // Aturan relasi FR-005 & Bagian 11.1: jangan hapus jika masih memiliki produk
        $productCount = (new ProductModel())->where('category_id', $id)->countAllResults();
        if ($productCount > 0) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak dapat dihapus karena masih memiliki ' . $productCount . ' produk. Nonaktifkan kategori sebagai gantinya.');
        }

        $model->delete($id);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil dihapus.');
    }
}
