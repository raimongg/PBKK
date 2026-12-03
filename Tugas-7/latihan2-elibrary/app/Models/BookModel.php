<?php

namespace App\Models;

use CodeIgniter\Model;

class BookModel extends Model
{
    protected $table            = 'books';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'category_id',
        'code',
        'title',
        'author',
        'publisher',
        'year',
        'stock',
        'synopsis',
        'cover',
    ];

    protected $validationRules = [
        'category_id' => 'required|is_natural_no_zero',
        'code'        => 'required|max_length[30]',
        'title'       => 'required|min_length[2]|max_length[180]',
        'author'      => 'required|min_length[2]|max_length[120]',
        'publisher'   => 'required|min_length[2]|max_length[120]',
        'year'        => 'required|integer|greater_than_equal_to[1900]|less_than_equal_to[2100]',
        'stock'       => 'required|integer|greater_than_equal_to[0]',
    ];

    public function getBooksWithCategory(?string $keyword = null, ?int $categoryId = null, int $perPage = 6): array
    {
        $this->select('books.*, book_categories.name AS category_name, book_categories.slug AS category_slug')
            ->join('book_categories', 'book_categories.id = books.category_id', 'inner');

        if ($keyword !== null && trim($keyword) !== '') {
            $kw = trim($keyword);
            $this->groupStart()
                ->like('books.title', $kw)
                ->orLike('books.author', $kw)
                ->orLike('books.publisher', $kw)
                ->orLike('books.code', $kw)
                ->orLike('book_categories.name', $kw)
                ->groupEnd();
        }

        if ($categoryId !== null && $categoryId > 0) {
            $this->where('books.category_id', $categoryId);
        }

        return $this->orderBy('books.id', 'DESC')->paginate($perPage, 'books');
    }

    public function getBookDetail(int $id): ?array
    {
        return $this->select('books.*, book_categories.name AS category_name, book_categories.slug AS category_slug')
            ->join('book_categories', 'book_categories.id = books.category_id', 'inner')
            ->where('books.id', $id)
            ->first();
    }

    public function getFeaturedBooks(int $limit = 4): array
    {
        return $this->select('books.*, book_categories.name AS category_name, book_categories.slug AS category_slug')
            ->join('book_categories', 'book_categories.id = books.category_id', 'inner')
            ->orderBy('books.id', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}
