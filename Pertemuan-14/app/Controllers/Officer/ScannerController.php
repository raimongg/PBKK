<?php

namespace App\Controllers\Officer;

use App\Controllers\BaseController;
use App\Models\EticketModel;

class ScannerController extends BaseController
{
    public function index()
    {
        $eticketModel = new EticketModel();
        $code         = strtoupper(trim((string) $this->request->getGet('code')));
        $ticket       = $code !== '' ? $eticketModel->findByTicketCode($code) : null;
        $justChecked  = $this->request->getGet('checked') === '1';

        $checks = null;
        if ($code !== '') {
            $isExist  = $ticket !== null && ($ticket['status'] ?? '') !== 'revoked';
            $isPaid   = $ticket !== null && ($ticket['order_status'] ?? '') === 'paid';
            $isUnused = $ticket !== null && ($ticket['status'] ?? '') === 'valid';
            $checks   = [
                'valid_ticket' => $isExist,
                'is_paid'      => $isPaid,
                'not_used'     => $isUnused,
                'can_checkin'  => $isExist && $isPaid && $isUnused,
            ];
        }

        return view('officer/scanner', [
            'title'          => 'Scan QR & Validasi Tiket | Ticket Officer TIKETIN',
            'activeMenu'     => 'scanner',
            'searchCode'     => $code,
            'ticket'         => $ticket,
            'checks'         => $checks,
            'justChecked'    => $justChecked,
            'recentCheckins' => $eticketModel->getRecentCheckins(12),
        ]);
    }

    public function verify()
    {
        $code = strtoupper(trim((string) $this->request->getPost('ticket_code')));
        if ($code === '') {
            return redirect()->to('/officer')->with('error', 'Pindai QR Code atau masukkan kode E-Ticket terlebih dahulu.');
        }

        return redirect()->to('/officer?code=' . urlencode($code));
    }

    public function checkin()
    {
        $code         = strtoupper(trim((string) $this->request->getPost('ticket_code')));
        $eticketModel = new EticketModel();
        $ticket       = $eticketModel->findByTicketCode($code);

        if (! $ticket) {
            return redirect()->to('/officer?code=' . urlencode($code))
                ->with('error', 'Validasi Gagal: Kode E-Ticket tidak terdaftar.');
        }

        if ($ticket['order_status'] !== 'paid') {
            return redirect()->to('/officer?code=' . urlencode($code))
                ->with('error', 'Validasi Gagal: Status pembayaran pesanan belum lunas atau telah di-refund.');
        }

        if ($ticket['status'] === 'used') {
            return redirect()->to('/officer?code=' . urlencode($code))
                ->with('error', 'DITOLAK: Tiket ini SUDAH DIGUNAKAN (Used) pada ' . format_tanggal_id($ticket['checked_in_at'], true) . '!');
        }

        if ($ticket['status'] !== 'valid') {
            return redirect()->to('/officer?code=' . urlencode($code))
                ->with('error', 'DITOLAK: E-Ticket tidak valid atau telah dinonaktifkan.');
        }

        $eticketModel->update($ticket['id'], [
            'status'        => 'used',
            'checked_in_at' => date('Y-m-d H:i:s'),
            'checked_in_by' => (int) session()->get('user_id'),
        ]);

        return redirect()->to('/officer?code=' . urlencode($code) . '&checked=1')
            ->with('success', "CHECK-IN BERHASIL! Status diubah menjadi USED. Silakan berikan Akses Event kepada {$ticket['holder_name']} ({$ticket['gate_info']}).");
    }

    public function recap()
    {
        $db = \Config\Database::connect();

        $recap = $db->table('events e')
            ->select('e.id, e.title, e.sub_type, e.event_date, e.venue_name, e.city')
            ->select('(SELECT COUNT(et.id) FROM etickets et WHERE et.event_id = e.id AND et.status != "revoked") AS total_issued', false)
            ->select('(SELECT COUNT(et.id) FROM etickets et WHERE et.event_id = e.id AND et.status = "used") AS total_checked_in', false)
            ->orderBy('e.event_date', 'ASC')
            ->get()
            ->getResultArray();

        $totalIssued    = array_sum(array_map(static fn ($r) => (int) $r['total_issued'], $recap));
        $totalCheckedIn = array_sum(array_map(static fn ($r) => (int) $r['total_checked_in'], $recap));

        return view('officer/recap', [
            'title'          => 'Rekap Kehadiran Peserta | Ticket Officer TIKETIN',
            'activeMenu'     => 'recap',
            'recap'          => $recap,
            'totalIssued'    => $totalIssued,
            'totalCheckedIn' => $totalCheckedIn,
            'recentCheckins' => (new EticketModel())->getRecentCheckins(25),
        ]);
    }
}
