<?php

namespace App\Models;

use CodeIgniter\Model;

class BorrowingModel extends Model
{
    protected $table            = 'borrowings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'user_id',
        'book_id',
        'borrow_date',
        'due_date',
        'return_date',
        'status',
        'notes',
    ];

    public function getBorrowingsWithDetails(?int $userId = null, ?string $status = null, int $perPage = 8): array
    {
        $this->select(
            'borrowings.*, '
            . 'books.code AS book_code, books.title AS book_title, books.author AS book_author, books.cover AS book_cover, books.stock AS book_stock, '
            . 'book_categories.name AS category_name, '
            . 'users.name AS member_name, users.email AS member_email, users.member_code AS member_code'
        )
            ->join('books', 'books.id = borrowings.book_id', 'inner')
            ->join('book_categories', 'book_categories.id = books.category_id', 'inner')
            ->join('users', 'users.id = borrowings.user_id', 'inner');

        if ($userId !== null && $userId > 0) {
            $this->where('borrowings.user_id', $userId);
        }

        if ($status !== null && trim($status) !== '') {
            $this->where('borrowings.status', trim($status));
        }

        return $this->orderBy('borrowings.id', 'DESC')->paginate($perPage, 'borrowings');
    }

    public function getRecentBorrowings(int $limit = 5, ?int $userId = null): array
    {
        $this->select(
            'borrowings.*, '
            . 'books.code AS book_code, books.title AS book_title, '
            . 'book_categories.name AS category_name, '
            . 'users.name AS member_name, users.member_code AS member_code'
        )
            ->join('books', 'books.id = borrowings.book_id', 'inner')
            ->join('book_categories', 'book_categories.id = books.category_id', 'inner')
            ->join('users', 'users.id = borrowings.user_id', 'inner');

        if ($userId !== null && $userId > 0) {
            $this->where('borrowings.user_id', $userId);
        }

        return $this->orderBy('borrowings.id', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}
