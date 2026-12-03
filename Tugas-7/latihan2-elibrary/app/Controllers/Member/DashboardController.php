<?php

namespace App\Controllers\Member;

use App\Controllers\BaseController;
use App\Models\BookModel;
use App\Models\BorrowingModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $userId         = (int) session()->get('user_id');
        $borrowingModel = new BorrowingModel();
        $bookModel      = new BookModel();

        $data = [
            'title'            => 'Dashboard Anggota - E-Library',
            'totalBorrowings'  => $borrowingModel->where('user_id', $userId)->countAllResults(),
            'activeBorrowings' => $borrowingModel->where('user_id', $userId)->where('status', 'borrowed')->countAllResults(),
            'pendingCount'     => $borrowingModel->where('user_id', $userId)->where('status', 'pending')->countAllResults(),
            'returnedCount'    => $borrowingModel->where('user_id', $userId)->where('status', 'returned')->countAllResults(),
            'recentBorrowings' => $borrowingModel->getRecentBorrowings(5, $userId),
            'recommendedBooks' => $bookModel->getFeaturedBooks(4),
        ];

        return view('member/dashboard', $data);
    }
}
