<?php

namespace App\Controllers\Admin;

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
        $status     = trim((string) $this->request->getGet('status'));
        $borrowings = $this->borrowingModel->getBorrowingsWithDetails(null, $status !== '' ? $status : null, 8);

        return view('admin/borrowings/index', [
            'title'      => 'Kelola Peminjaman Buku - E-Library',
            'borrowings' => $borrowings,
            'pager'      => $this->borrowingModel->pager,
            'status'     => $status,
        ]);
    }

    public function approve(int $id)
    {
        $borrowing = $this->borrowingModel->find($id);
        if (! $borrowing) {
            return redirect()->to('/admin/borrowings')->with('error', 'Data peminjaman tidak ditemukan.');
        }

        if ($borrowing['status'] !== 'pending') {
            return redirect()->to('/admin/borrowings')->with('error', 'Hanya peminjaman berstatus pending yang dapat disetujui.');
        }

        $book = $this->bookModel->find((int) $borrowing['book_id']);
        if (! $book || (int) $book['stock'] <= 0) {
            return redirect()->to('/admin/borrowings')->with('error', 'Stok buku tidak mencukupi untuk menyetujui peminjaman ini.');
        }

        $this->bookModel->update((int) $book['id'], [
            'stock' => (int) $book['stock'] - 1,
        ]);

        $this->borrowingModel->update($id, [
            'status'      => 'borrowed',
            'borrow_date' => date('Y-m-d'),
            'due_date'    => date('Y-m-d', strtotime('+7 days')),
        ]);

        return redirect()->to('/admin/borrowings')->with('success', 'Peminjaman berhasil disetujui dan stok buku telah dikurangi.');
    }

    public function returnBook(int $id)
    {
        $borrowing = $this->borrowingModel->find($id);
        if (! $borrowing) {
            return redirect()->to('/admin/borrowings')->with('error', 'Data peminjaman tidak ditemukan.');
        }

        if ($borrowing['status'] !== 'borrowed') {
            return redirect()->to('/admin/borrowings')->with('error', 'Hanya peminjaman berstatus dipinjam yang dapat dikembalikan.');
        }

        $book = $this->bookModel->find((int) $borrowing['book_id']);
        if ($book) {
            $this->bookModel->update((int) $book['id'], [
                'stock' => (int) $book['stock'] + 1,
            ]);
        }

        $this->borrowingModel->update($id, [
            'status'      => 'returned',
            'return_date' => date('Y-m-d'),
        ]);

        return redirect()->to('/admin/borrowings')->with('success', 'Buku telah ditandai dikembalikan dan stok berhasil ditambahkan kembali.');
    }

    public function reject(int $id)
    {
        $borrowing = $this->borrowingModel->find($id);
        if (! $borrowing) {
            return redirect()->to('/admin/borrowings')->with('error', 'Data peminjaman tidak ditemukan.');
        }

        if ($borrowing['status'] !== 'pending') {
            return redirect()->to('/admin/borrowings')->with('error', 'Hanya peminjaman berstatus pending yang dapat ditolak.');
        }

        $this->borrowingModel->update($id, [
            'status' => 'rejected',
        ]);

        return redirect()->to('/admin/borrowings')->with('success', 'Pengajuan peminjaman telah ditolak.');
    }

    public function delete(int $id)
    {
        $borrowing = $this->borrowingModel->find($id);
        if (! $borrowing) {
            return redirect()->to('/admin/borrowings')->with('error', 'Data peminjaman tidak ditemukan.');
        }

        if ($borrowing['status'] === 'borrowed') {
            $book = $this->bookModel->find((int) $borrowing['book_id']);
            if ($book) {
                $this->bookModel->update((int) $book['id'], [
                    'stock' => (int) $book['stock'] + 1,
                ]);
            }
        }

        $this->borrowingModel->delete($id);

        return redirect()->to('/admin/borrowings')->with('success', 'Riwayat peminjaman berhasil dihapus.');
    }
}
