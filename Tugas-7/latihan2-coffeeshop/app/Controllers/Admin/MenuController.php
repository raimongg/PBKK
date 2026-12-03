<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MenuCategoryModel;
use App\Models\MenuModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class MenuController extends BaseController
{
    private const SEEDED_IMAGES = ['menu-1.png', 'menu-2.png', 'menu-3.png', 'menu-4.png'];

    public function index(): string
    {
        $menuModel     = new MenuModel();
        $categoryModel = new MenuCategoryModel();

        $keyword    = trim((string) $this->request->getGet('q'));
        $categoryId = $this->request->getGet('category');
        $categoryId = is_numeric($categoryId) ? (int) $categoryId : null;

        $menus = $menuModel->getMenusWithCategory($keyword ?: null, $categoryId, false, 8);

        return view('admin/menus/index', [
            'title'            => 'Kelola Menu Kopi & Pastry - Kopi Nusantara',
            'menus'            => $menus,
            'pager'            => $menuModel->pager,
            'categories'       => $categoryModel->orderBy('name', 'ASC')->findAll(),
            'keyword'          => $keyword,
            'selectedCategory' => $categoryId,
        ]);
    }

    public function create(): string
    {
        $categoryModel = new MenuCategoryModel();

        return view('admin/menus/form', [
            'title'      => 'Tambah Menu Baru - Kopi Nusantara',
            'menu'       => null,
            'categories' => $categoryModel->orderBy('name', 'ASC')->findAll(),
            'action'     => site_url('admin/menus/store'),
        ]);
    }

    public function store()
    {
        $rules = [
            'category_id'  => 'required|is_natural_no_zero',
            'name'         => 'required|min_length[2]|max_length[150]',
            'price'        => 'required|integer|greater_than_equal_to[1000]',
            'stock'        => 'required|integer|greater_than_equal_to[0]',
            'is_available' => 'required|in_list[0,1]',
            'description'  => 'permit_empty|max_length[1000]',
        ];

        $file = $this->request->getFile('image');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['image'] = 'is_image[image]|max_size[image,2048]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = 'menu-1.png';
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/menus';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $imageName = $file->getRandomName();
            $file->move($uploadDir, $imageName);
        }

        $menuModel = new MenuModel();
        $name      = trim((string) $this->request->getPost('name'));

        $menuModel->insert([
            'category_id'  => (int) $this->request->getPost('category_id'),
            'name'         => $name,
            'slug'         => $this->generateUniqueSlug($menuModel, $name),
            'price'        => (int) $this->request->getPost('price'),
            'stock'        => (int) $this->request->getPost('stock'),
            'description'  => trim((string) $this->request->getPost('description')) ?: null,
            'image'        => $imageName,
            'is_available' => (int) $this->request->getPost('is_available'),
        ]);

        return redirect()->to('/admin/menus')->with('success', 'Menu "' . $name . '" berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $menuModel     = new MenuModel();
        $categoryModel = new MenuCategoryModel();
        $menu          = $menuModel->find($id);

        if (! $menu) {
            throw PageNotFoundException::forPageNotFound('Menu tidak ditemukan.');
        }

        return view('admin/menus/form', [
            'title'      => 'Edit Menu - ' . $menu['name'],
            'menu'       => $menu,
            'categories' => $categoryModel->orderBy('name', 'ASC')->findAll(),
            'action'     => site_url('admin/menus/update/' . $id),
        ]);
    }

    public function update(int $id)
    {
        $menuModel = new MenuModel();
        $menu      = $menuModel->find($id);

        if (! $menu) {
            throw PageNotFoundException::forPageNotFound('Menu tidak ditemukan.');
        }

        $rules = [
            'category_id'  => 'required|is_natural_no_zero',
            'name'         => 'required|min_length[2]|max_length[150]',
            'price'        => 'required|integer|greater_than_equal_to[1000]',
            'stock'        => 'required|integer|greater_than_equal_to[0]',
            'is_available' => 'required|in_list[0,1]',
            'description'  => 'permit_empty|max_length[1000]',
        ];

        $file = $this->request->getFile('image');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['image'] = 'is_image[image]|max_size[image,2048]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = $menu['image'];
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/menus';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $newImageName = $file->getRandomName();
            $file->move($uploadDir, $newImageName);

            if (! empty($imageName) && ! in_array($imageName, self::SEEDED_IMAGES, true)) {
                $oldPath = $uploadDir . DIRECTORY_SEPARATOR . $imageName;
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $imageName = $newImageName;
        }

        $name = trim((string) $this->request->getPost('name'));

        $menuModel->update($id, [
            'category_id'  => (int) $this->request->getPost('category_id'),
            'name'         => $name,
            'slug'         => $this->generateUniqueSlug($menuModel, $name, $id),
            'price'        => (int) $this->request->getPost('price'),
            'stock'        => (int) $this->request->getPost('stock'),
            'description'  => trim((string) $this->request->getPost('description')) ?: null,
            'image'        => $imageName,
            'is_available' => (int) $this->request->getPost('is_available'),
        ]);

        return redirect()->to('/admin/menus')->with('success', 'Menu "' . $name . '" berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $menuModel = new MenuModel();
        $menu      = $menuModel->find($id);

        if (! $menu) {
            return redirect()->to('/admin/menus')->with('error', 'Menu tidak ditemukan.');
        }

        if (! empty($menu['image']) && ! in_array($menu['image'], self::SEEDED_IMAGES, true)) {
            $path = FCPATH . 'uploads/menus/' . $menu['image'];
            if (is_file($path)) {
                @unlink($path);
            }
        }

        $menuModel->delete($id);

        return redirect()->to('/admin/menus')->with('success', 'Menu "' . $menu['name'] . '" berhasil dihapus.');
    }

    private function generateUniqueSlug(MenuModel $model, string $name, ?int $ignoreId = null): string
    {
        $baseSlug = url_title($name, '-', true);
        if ($baseSlug === '') {
            $baseSlug = 'menu';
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
