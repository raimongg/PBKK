<?php

namespace App\Controllers;

use App\Models\BookCategoryModel;
use App\Models\BookModel;
use App\Models\BorrowingModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class CatalogController extends BaseController
{
    public function index()
    {
        $bookModel      = new BookModel();
        $categoryModel  = new BookCategoryModel();
        $userModel      = new UserModel();
        $borrowingModel = new BorrowingModel();

        $data = [
            'title'            => 'Beranda - E-Library Digital',
            'featuredBooks'    => $bookModel->getFeaturedBooks(4),
            'categories'       => $categoryModel->getCategoriesWithBookCount(),
            'totalBooks'       => $bookModel->countAllResults(),
            'totalCategories'  => $categoryModel->countAllResults(),
            'totalMembers'     => $userModel->where('role', 'member')->countAllResults(),
            'activeBorrowings' => $borrowingModel->where('status', 'borrowed')->countAllResults(),
        ];

        return view('catalog/home', $data);
    }

    public function catalog()
    {
        $bookModel     = new BookModel();
        $categoryModel = new BookCategoryModel();

        $keyword    = trim((string) $this->request->getGet('q'));
        $categoryId = (int) $this->request->getGet('category');

        $books = $bookModel->getBooksWithCategory(
            $keyword !== '' ? $keyword : null,
            $categoryId > 0 ? $categoryId : null,
            6
        );

        $data = [
            'title'      => 'Katalog Buku - E-Library Digital',
            'books'      => $books,
            'pager'      => $bookModel->pager,
            'categories' => $categoryModel->getCategoriesWithBookCount(),
            'keyword'    => $keyword,
            'categoryId' => $categoryId,
        ];

        return view('catalog/index', $data);
    }

    public function detail(int $id)
    {
        $bookModel      = new BookModel();
        $borrowingModel = new BorrowingModel();

        $book = $bookModel->getBookDetail($id);
        if (! $book) {
            throw PageNotFoundException::forPageNotFound('Buku tidak ditemukan.');
        }

        $alreadyRequested = false;
        if (session()->get('isLoggedIn') && session()->get('role') === 'member') {
            $existing = $borrowingModel
                ->where('user_id', (int) session()->get('user_id'))
                ->where('book_id', $id)
                ->whereIn('status', ['pending', 'borrowed'])
                ->first();
            $alreadyRequested = $existing !== null;
        }

        $relatedBooks = $bookModel
            ->select('books.*, book_categories.name AS category_name')
            ->join('book_categories', 'book_categories.id = books.category_id', 'inner')
            ->where('books.category_id', (int) $book['category_id'])
            ->where('books.id !=', $id)
            ->orderBy('books.id', 'DESC')
            ->limit(3)
            ->findAll();

        $data = [
            'title'            => $book['title'] . ' - E-Library Digital',
            'book'             => $book,
            'alreadyRequested' => $alreadyRequested,
            'relatedBooks'     => $relatedBooks,
        ];

        return view('catalog/detail', $data);
    }
}
