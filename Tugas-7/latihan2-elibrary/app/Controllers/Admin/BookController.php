<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookCategoryModel;
use App\Models\BookModel;

class BookController extends BaseController
{
    protected BookModel $bookModel;
    protected BookCategoryModel $categoryModel;
    private array $protectedCovers = ['book-1.png', 'book-2.png', 'book-3.png', 'book-4.png'];

    public function __construct()
    {
        $this->bookModel     = new BookModel();
        $this->categoryModel = new BookCategoryModel();
    }

    public function index()
    {
        $keyword    = trim((string) $this->request->getGet('q'));
        $categoryId = (int) $this->request->getGet('category');

        $books = $this->bookModel->getBooksWithCategory(
            $keyword !== '' ? $keyword : null,
            $categoryId > 0 ? $categoryId : null,
            8
        );

        return view('admin/books/index', [
            'title'      => 'Kelola Data Buku - E-Library',
            'books'      => $books,
            'pager'      => $this->bookModel->pager,
            'categories' => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
            'keyword'    => $keyword,
            'categoryId' => $categoryId,
        ]);
    }

    public function create()
    {
        return view('admin/books/create', [
            'title'      => 'Tambah Buku Baru - E-Library',
            'categories' => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'category_id' => 'required|is_natural_no_zero',
            'code'        => 'required|max_length[30]|is_unique[books.code]',
            'title'       => 'required|min_length[2]|max_length[180]',
            'author'      => 'required|min_length[2]|max_length[120]',
            'publisher'   => 'required|min_length[2]|max_length[120]',
            'year'        => 'required|integer|greater_than_equal_to[1900]|less_than_equal_to[2100]',
            'stock'       => 'required|integer|greater_than_equal_to[0]',
            'synopsis'    => 'permit_empty',
        ];

        $coverFile = $this->request->getFile('cover');
        if ($coverFile && $coverFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['cover'] = 'is_image[cover]|max_size[cover,2048]|mime_in[cover,image/jpg,image/jpeg,image/png,image/webp]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $coverName = 'book-1.png';
        if ($coverFile && $coverFile->isValid() && ! $coverFile->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/books';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $coverName = $coverFile->getRandomName();
            $coverFile->move($uploadDir, $coverName);
        }

        $this->bookModel->insert([
            'category_id' => (int) $this->request->getPost('category_id'),
            'code'        => strtoupper(trim((string) $this->request->getPost('code'))),
            'title'       => trim((string) $this->request->getPost('title')),
            'author'      => trim((string) $this->request->getPost('author')),
            'publisher'   => trim((string) $this->request->getPost('publisher')),
            'year'        => (int) $this->request->getPost('year'),
            'stock'       => (int) $this->request->getPost('stock'),
            'synopsis'    => trim((string) $this->request->getPost('synopsis')) ?: null,
            'cover'       => $coverName,
        ]);

        return redirect()->to('/admin/books')->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $book = $this->bookModel->find($id);
        if (! $book) {
            return redirect()->to('/admin/books')->with('error', 'Data buku tidak ditemukan.');
        }

        return view('admin/books/edit', [
            'title'      => 'Edit Buku - E-Library',
            'book'       => $book,
            'categories' => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $book = $this->bookModel->find($id);
        if (! $book) {
            return redirect()->to('/admin/books')->with('error', 'Data buku tidak ditemukan.');
        }

        $rules = [
            'category_id' => 'required|is_natural_no_zero',
            'code'        => "required|max_length[30]|is_unique[books.code,id,{$id}]",
            'title'       => 'required|min_length[2]|max_length[180]',
            'author'      => 'required|min_length[2]|max_length[120]',
            'publisher'   => 'required|min_length[2]|max_length[120]',
            'year'        => 'required|integer|greater_than_equal_to[1900]|less_than_equal_to[2100]',
            'stock'       => 'required|integer|greater_than_equal_to[0]',
            'synopsis'    => 'permit_empty',
        ];

        $coverFile = $this->request->getFile('cover');
        if ($coverFile && $coverFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['cover'] = 'is_image[cover]|max_size[cover,2048]|mime_in[cover,image/jpg,image/jpeg,image/png,image/webp]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $coverName = $book['cover'];
        if ($coverFile && $coverFile->isValid() && ! $coverFile->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/books';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $newCoverName = $coverFile->getRandomName();
            $coverFile->move($uploadDir, $newCoverName);

            if (! empty($book['cover']) && ! in_array($book['cover'], $this->protectedCovers, true)) {
                $oldPath = $uploadDir . DIRECTORY_SEPARATOR . $book['cover'];
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $coverName = $newCoverName;
        }

        $this->bookModel->update($id, [
            'category_id' => (int) $this->request->getPost('category_id'),
            'code'        => strtoupper(trim((string) $this->request->getPost('code'))),
            'title'       => trim((string) $this->request->getPost('title')),
            'author'      => trim((string) $this->request->getPost('author')),
            'publisher'   => trim((string) $this->request->getPost('publisher')),
            'year'        => (int) $this->request->getPost('year'),
            'stock'       => (int) $this->request->getPost('stock'),
            'synopsis'    => trim((string) $this->request->getPost('synopsis')) ?: null,
            'cover'       => $coverName,
        ]);

        return redirect()->to('/admin/books')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $book = $this->bookModel->find($id);
        if (! $book) {
            return redirect()->to('/admin/books')->with('error', 'Data buku tidak ditemukan.');
        }

        if (! empty($book['cover']) && ! in_array($book['cover'], $this->protectedCovers, true)) {
            $oldPath = FCPATH . 'uploads/books/' . $book['cover'];
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $this->bookModel->delete($id);

        return redirect()->to('/admin/books')->with('success', 'Data buku berhasil dihapus.');
    }
}
