<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookCategoryModel;
use App\Models\BookModel;
use App\Models\BorrowingModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $bookModel      = new BookModel();
        $categoryModel  = new BookCategoryModel();
        $userModel      = new UserModel();
        $borrowingModel = new BorrowingModel();

        $data = [
            'title'             => 'Dashboard Admin - E-Library',
            'totalBooks'        => $bookModel->countAllResults(),
            'totalCategories'   => $categoryModel->countAllResults(),
            'totalMembers'      => $userModel->where('role', 'member')->countAllResults(),
            'activeBorrowings'  => $borrowingModel->where('status', 'borrowed')->countAllResults(),
            'pendingBorrowings' => $borrowingModel->where('status', 'pending')->countAllResults(),
            'recentBorrowings'  => $borrowingModel->getRecentBorrowings(6),
        ];

        return view('admin/dashboard', $data);
    }
}
