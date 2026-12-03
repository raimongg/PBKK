<?php

namespace App\Controllers\Member;

use App\Controllers\BaseController;
use App\Models\BookModel;
use App\Models\BorrowingModel;

class BorrowingController extends BaseController
{
    protected BorrowingModel $borrowingModel;
    protected BookModel $bookModel;

    public function __construct()
    {
        $this->borrowingModel = new BorrowingModel();
        $this->bookModel      = new BookModel();
    }

    public function index()
    {
        $userId     = (int) session()->get('user_id');
        $status     = trim((string) $this->request->getGet('status'));
        $borrowings = $this->borrowingModel->getBorrowingsWithDetails($userId, $status !== '' ? $status : null, 8);

        return view('member/borrowings/index', [
            'title'      => 'Peminjaman Saya - E-Library',
            'borrowings' => $borrowings,
            'pager'      => $this->borrowingModel->pager,
            'status'     => $status,
        ]);
    }

    public function request(int $bookId)
    {
        $userId = (int) session()->get('user_id');
        $book   = $this->bookModel->find($bookId);

        if (! $book) {
            return redirect()->to('/katalog')->with('error', 'Buku tidak ditemukan.');
        }

        if ((int) $book['stock'] <= 0) {
            return redirect()->to('/buku/' . $bookId)->with('error', 'Maaf, stok buku sedang habis.');
        }

        $existing = $this->borrowingModel
            ->where('user_id', $userId)
            ->where('book_id', $bookId)
            ->whereIn('status', ['pending', 'borrowed'])
            ->first();

        if ($existing) {
            return redirect()->to('/buku/' . $bookId)->with('error', 'Anda masih memiliki pengajuan atau peminjaman aktif untuk buku ini.');
        }

        $notes = trim((string) $this->request->getPost('notes'));

        $this->borrowingModel->insert([
            'user_id'     => $userId,
            'book_id'     => $bookId,
            'borrow_date' => date('Y-m-d'),
            'due_date'    => date('Y-m-d', strtotime('+7 days')),
            'return_date' => null,
            'status'      => 'pending',
            'notes'       => $notes !== '' ? $notes : 'Pengajuan peminjaman melalui katalog digital.',
        ]);

        return redirect()->to('/member/borrowings')->with('success', 'Pengajuan peminjaman buku "' . $book['title'] . '" berhasil dikirim. Menunggu persetujuan pustakawan.');
    }
}
