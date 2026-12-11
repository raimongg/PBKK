<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\OrderItemModel;
use App\Models\ProductModel;
use App\Services\UploadService;

class ProductController extends BaseController
{
    public function index()
    {
        $search     = trim((string) $this->request->getGet('q'));
        $categoryId = (string) $this->request->getGet('category_id');
        $status     = (string) $this->request->getGet('status');

        $model = new ProductModel();
        $model->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id');

        if ($search !== '') {
            $model->groupStart()
                ->like('products.name', $search)
                ->orLike('products.description', $search)
                ->groupEnd();
        }
        if ($categoryId !== '' && ctype_digit($categoryId)) {
            $model->where('products.category_id', (int) $categoryId);
        }
        if (in_array($status, ['active', 'inactive'], true)) {
            $model->where('products.status', $status);
        }

        $products   = $model->orderBy('products.id', 'DESC')->paginate(10, 'products');
        $categories = (new CategoryModel())->orderBy('name', 'ASC')->findAll();

        return view('admin/products/index', [
            'title'      => 'Manajemen Produk',
            'products'   => $products,
            'pager'      => $model->pager,
            'categories' => $categories,
            'filters'    => [
                'q'           => $search,
                'category_id' => $categoryId,
                'status'      => $status,
            ],
        ]);
    }

    public function create()
    {
        return view('admin/products/form', [
            'title'      => 'Tambah Produk',
            'product'    => null,
            'categories' => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
            'action'     => base_url('/admin/products/store'),
        ]);
    }

    public function store()
    {
        $rules = [
            'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
            'name'        => 'required|min_length[3]|max_length[180]',
            'price'       => 'required|numeric|greater_than_equal_to[0]',
            'stock'       => 'required|is_natural',
            'status'      => 'required|in_list[active,inactive]',
            'description' => 'permit_empty|max_length[5000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $upload = (new UploadService())->storeProductImage($this->request->getFile('image'));
        if (! $upload['ok']) {
            return redirect()->back()->withInput()->with('error', $upload['error']);
        }

        $model = new ProductModel();
        $name  = trim((string) $this->request->getPost('name'));

        $model->insert([
            'category_id' => (int) $this->request->getPost('category_id'),
            'name'        => $name,
            'slug'        => $model->generateUniqueSlug($name),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'price'       => round((float) $this->request->getPost('price'), 2),
            'stock'       => (int) $this->request->getPost('stock'),
            'image'       => $upload['filename'] ?? null,
            'status'      => (string) $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk "' . $name . '" berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $product = (new ProductModel())->find($id);
        if ($product === null) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        return view('admin/products/form', [
            'title'      => 'Edit Produk',
            'product'    => $product,
            'categories' => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
            'action'     => base_url('/admin/products/' . $id . '/update'),
        ]);
    }

    public function update(int $id)
    {
        $model   = new ProductModel();
        $product = $model->find($id);
        if ($product === null) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $rules = [
            'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
            'name'        => 'required|min_length[3]|max_length[180]',
            'price'       => 'required|numeric|greater_than_equal_to[0]',
            'stock'       => 'required|is_natural',
            'status'      => 'required|in_list[active,inactive]',
            'description' => 'permit_empty|max_length[5000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $upload = (new UploadService())->storeProductImage($this->request->getFile('image'), $product['image']);
        if (! $upload['ok']) {
            return redirect()->back()->withInput()->with('error', $upload['error']);
        }

        $name = trim((string) $this->request->getPost('name'));

        $model->update($id, [
            'category_id' => (int) $this->request->getPost('category_id'),
            'name'        => $name,
            'slug'        => $model->generateUniqueSlug($name, $id),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'price'       => round((float) $this->request->getPost('price'), 2),
            'stock'       => (int) $this->request->getPost('stock'),
            'image'       => $upload['filename'] ?? $product['image'],
            'status'      => (string) $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function toggle(int $id)
    {
        $model   = new ProductModel();
        $product = $model->find($id);
        if ($product === null) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $nextStatus = $product['status'] === 'active' ? 'inactive' : 'active';
        $model->update($id, ['status' => $nextStatus]);

        return redirect()->to('/admin/products')->with('success', 'Status produk diubah menjadi ' . ($nextStatus === 'active' ? 'Aktif' : 'Nonaktif') . '.');
    }

    public function delete(int $id)
    {
        $model   = new ProductModel();
        $product = $model->find($id);
        if ($product === null) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        // Aturan Bagian 11.1: produk yang sudah direferensikan transaksi tidak dihapus fisik -> nonaktifkan
        $referenced = (new OrderItemModel())->where('product_id', $id)->countAllResults();
        if ($referenced > 0) {
            $model->update($id, ['status' => 'inactive']);

            return redirect()->to('/admin/products')->with('warning', 'Produk sudah tercatat pada riwayat transaksi sehingga tidak dihapus permanen, melainkan dinonaktifkan.');
        }

        $model->delete($id);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil dihapus.');
    }
}
