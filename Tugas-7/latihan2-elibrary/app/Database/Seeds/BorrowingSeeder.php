<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('borrowings')->countAllResults() > 0) {
            return;
        }

        $now     = date('Y-m-d H:i:s');
        $member1 = $this->db->table('users')->where('email', 'anggota@elibrary.test')->get()->getRowArray();
        $member2 = $this->db->table('users')->where('email', 'andi@elibrary.test')->get()->getRowArray();
        $books   = $this->db->table('books')->orderBy('id', 'ASC')->limit(4)->get()->getResultArray();

        if (! $member1 || ! $member2 || count($books) < 3) {
            return;
        }

        $borrowings = [
            [
                'user_id'     => (int) $member1['id'],
                'book_id'     => (int) $books[0]['id'],
                'borrow_date' => date('Y-m-d', strtotime('-3 days')),
                'due_date'    => date('Y-m-d', strtotime('+4 days')),
                'return_date' => null,
                'status'      => 'borrowed',
                'notes'       => 'Referensi tugas proyek PBKK CodeIgniter 4.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'user_id'     => (int) $member2['id'],
                'book_id'     => (int) $books[2]['id'],
                'borrow_date' => date('Y-m-d'),
                'due_date'    => date('Y-m-d', strtotime('+7 days')),
                'return_date' => null,
                'status'      => 'pending',
                'notes'       => 'Pengajuan peminjaman untuk persiapan UTS Basis Data.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'user_id'     => (int) $member1['id'],
                'book_id'     => (int) $books[1]['id'],
                'borrow_date' => date('Y-m-d', strtotime('-14 days')),
                'due_date'    => date('Y-m-d', strtotime('-7 days')),
                'return_date' => date('Y-m-d', strtotime('-8 days')),
                'status'      => 'returned',
                'notes'       => 'Dikembalikan tepat waktu dalam kondisi baik.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        $this->db->table('borrowings')->insertBatch($borrowings);
    }
}
