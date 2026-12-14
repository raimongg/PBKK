<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\MenuModel;
use App\Models\OrderItemModel;

class MenuController extends BaseController
{
    public function index(): string
    {
        $categoryModel = new CategoryModel();
        $menuModel     = new MenuModel();

        $categoryId = $this->request->getGet('category') ? (int) $this->request->getGet('category') : null;
        $keyword    = $this->request->getGet('q');

        return view('admin/menus/index', [
            'title'          => 'Kelola Menu - ManganRek (FOODORDER)',
            'menus'          => $menuModel->getFilteredMenus($categoryId, $keyword, null, false),
            'categories'     => $categoryModel->orderBy('nama_kategori', 'ASC')->findAll(),
            'activeCategory' => $categoryId,
            'keyword'        => $keyword,
        ]);
    }

    public function create(): string
    {
        $categoryModel = new CategoryModel();

        return view('admin/menus/form', [
            'title'      => 'Tambah Menu - ManganRek (FOODORDER)',
            'menu'       => null,
            'categories' => $categoryModel->orderBy('nama_kategori', 'ASC')->findAll(),
            'action'     => site_url('admin/menus/store'),
        ]);
    }

    public function store()
    {
        $rules = [
            'category_id' => [
                'rules'  => 'required|is_natural_no_zero',
                'errors' => ['required' => 'Kategori wajib dipilih.'],
            ],
            'nama_menu' => [
                'rules'  => 'required|min_length[2]|max_length[150]',
                'errors' => ['required' => 'Nama menu wajib diisi.'],
            ],
            'harga' => [
                'rules'  => 'required|numeric|greater_than_equal_to[1000]',
                'errors' => [
                    'required'              => 'Harga wajib diisi.',
                    'numeric'               => 'Harga harus berupa angka.',
                    'greater_than_equal_to' => 'Harga minimal Rp 1.000.',
                ],
            ],
            'stok' => [
                'rules'  => 'required|is_natural',
                'errors' => [
                    'required'   => 'Stok wajib diisi.',
                    'is_natural' => 'Stok harus berupa angka bulat >= 0.',
                ],
            ],
            'deskripsi' => 'permit_empty|max_length[1000]',
        ];

        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $rules['gambar'] = [
                'rules'  => 'max_size[gambar,2048]|ext_in[gambar,jpg,jpeg,png,webp,svg]',
                'errors' => [
                    'max_size' => 'Ukuran gambar maksimal 2 MB.',
                    'ext_in'   => 'Format gambar harus JPG, PNG, WEBP, atau SVG.',
                ],
            ];
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $gambarName = null;
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/menus';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $gambarName = $file->getRandomName();
            $file->move($uploadDir, $gambarName);
        }

        $menuModel = new MenuModel();
        $nama      = trim((string) $this->request->getPost('nama_menu'));
        $slug      = $this->generateUniqueSlug($menuModel, make_slug($nama));

        $menuModel->insert([
            'category_id' => (int) $this->request->getPost('category_id'),
            'nama_menu'   => $nama,
            'slug'        => $slug,
            'deskripsi'   => trim((string) $this->request->getPost('deskripsi')) ?: null,
            'harga'       => (float) $this->request->getPost('harga'),
            'stok'        => (int) $this->request->getPost('stok'),
            'gambar'      => $gambarName,
            'is_tersedia' => $this->request->getPost('is_tersedia') ? 1 : 0,
        ]);

        return redirect()->to('/admin/menus')->with('success', 'Menu "' . $nama . '" berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $menuModel     = new MenuModel();
        $categoryModel = new CategoryModel();
        $menu          = $menuModel->find($id);

        if (! $menu) {
            return redirect()->to('/admin/menus')->with('error', 'Menu tidak ditemukan.');
        }

        return view('admin/menus/form', [
            'title'      => 'Edit Menu - ManganRek (FOODORDER)',
            'menu'       => $menu,
            'categories' => $categoryModel->orderBy('nama_kategori', 'ASC')->findAll(),
            'action'     => site_url('admin/menus/update/' . $id),
        ]);
    }

    public function update(int $id)
    {
        $menuModel = new MenuModel();
        $menu      = $menuModel->find($id);

        if (! $menu) {
            return redirect()->to('/admin/menus')->with('error', 'Menu tidak ditemukan.');
        }

        $rules = [
            'category_id' => 'required|is_natural_no_zero',
            'nama_menu'   => 'required|min_length[2]|max_length[150]',
            'harga'       => 'required|numeric|greater_than_equal_to[1000]',
            'stok'        => 'required|is_natural',
            'deskripsi'   => 'permit_empty|max_length[1000]',
        ];

        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $rules['gambar'] = [
                'rules'  => 'max_size[gambar,2048]|ext_in[gambar,jpg,jpeg,png,webp,svg]',
                'errors' => [
                    'max_size' => 'Ukuran gambar maksimal 2 MB.',
                    'ext_in'   => 'Format gambar harus JPG, PNG, WEBP, atau SVG.',
                ],
            ];
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $gambarName = $menu['gambar'];
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/menus';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $newFileName = $file->getRandomName();
            $file->move($uploadDir, $newFileName);

            // Hapus file upload lama jika bukan aset bawaan
            if ($gambarName && ! $this->isSeedAsset($gambarName) && is_file($uploadDir . '/' . $gambarName)) {
                @unlink($uploadDir . '/' . $gambarName);
            }
            $gambarName = $newFileName;
        }

        $nama = trim((string) $this->request->getPost('nama_menu'));
        $slug = $this->generateUniqueSlug($menuModel, make_slug($nama), $id);

        $menuModel->update($id, [
            'category_id' => (int) $this->request->getPost('category_id'),
            'nama_menu'   => $nama,
            'slug'        => $slug,
            'deskripsi'   => trim((string) $this->request->getPost('deskripsi')) ?: null,
            'harga'       => (float) $this->request->getPost('harga'),
            'stok'        => (int) $this->request->getPost('stok'),
            'gambar'      => $gambarName,
            'is_tersedia' => $this->request->getPost('is_tersedia') ? 1 : 0,
        ]);

        return redirect()->to('/admin/menus')->with('success', 'Menu "' . $nama . '" berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $menuModel = new MenuModel();
        $menu      = $menuModel->find($id);

        if (! $menu) {
            return redirect()->to('/admin/menus')->with('error', 'Menu tidak ditemukan.');
        }

        $orderItemModel = new OrderItemModel();
        $usedInOrders   = $orderItemModel->where('menu_id', $id)->countAllResults();
        if ($usedInOrders > 0) {
            return redirect()->to('/admin/menus')
                ->with('error', 'Menu "' . $menu['nama_menu'] . '" sudah tercatat dalam riwayat transaksi. Ubah status menjadi "Tidak Tersedia" jika ingin menyembunyikannya.');
        }

        if ($menu['gambar'] && ! $this->isSeedAsset($menu['gambar'])) {
            $path = FCPATH . 'uploads/menus/' . $menu['gambar'];
            if (is_file($path)) {
                @unlink($path);
            }
        }

        $menuModel->delete($id);
        return redirect()->to('/admin/menus')->with('success', 'Menu "' . $menu['nama_menu'] . '" berhasil dihapus.');
    }

    private function isSeedAsset(string $filename): bool
    {
        return in_array($filename, [
            'hero-feast.jpg', 'nasi-goreng.jpg', 'ayam-bakar.jpg', 'mie-seafood.jpg',
            'soto-betawi.jpg', 'kopi-susu.jpg', 'teh-leci.jpg', 'jus-alpukat.jpg',
            'kentang-goreng.jpg', 'dimsum.jpg', 'pudding-karamel.jpg', 'pisang-keju.jpg',
            'paket-berdua.jpg', 'beef-sirloin-steak.jpg', 'spaghetti-carbonara.jpg',
            'smash-cheese-burger.jpg', 'chicken-parmigiana.jpg',
        ], true);
    }

    private function generateUniqueSlug(MenuModel $model, string $baseSlug, ?int $ignoreId = null): string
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
