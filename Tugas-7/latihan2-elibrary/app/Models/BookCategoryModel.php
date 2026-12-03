<?php

namespace App\Models;

use CodeIgniter\Model;

class BookCategoryModel extends Model
{
    protected $table            = 'book_categories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'name',
        'slug',
        'description',
    ];

    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[100]',
        'slug' => 'required|max_length[120]',
    ];

    public function getCategoriesWithBookCount(): array
    {
        return $this->select('book_categories.*, COUNT(books.id) AS total_books')
            ->join('books', 'books.category_id = book_categories.id', 'left')
            ->groupBy('book_categories.id')
            ->orderBy('book_categories.name', 'ASC')
            ->findAll();
    }

    public function getPaginatedCategories(?string $keyword = null, int $perPage = 8): array
    {
        $this->select('book_categories.*, COUNT(books.id) AS total_books')
            ->join('books', 'books.category_id = book_categories.id', 'left');

        if ($keyword !== null && trim($keyword) !== '') {
            $kw = trim($keyword);
            $this->groupStart()
                ->like('book_categories.name', $kw)
                ->orLike('book_categories.description', $kw)
                ->groupEnd();
        }

        return $this->groupBy('book_categories.id')
            ->orderBy('book_categories.id', 'DESC')
            ->paginate($perPage, 'categories');
    }
}
