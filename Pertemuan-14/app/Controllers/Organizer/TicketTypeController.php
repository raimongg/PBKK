<?php

namespace App\Controllers\Organizer;

use App\Controllers\BaseController;
use App\Models\EventModel;
use App\Models\TicketTypeModel;

class TicketTypeController extends BaseController
{
    public function index()
    {
        $db        = \Config\Database::connect();
        $orgId     = (int) session()->get('user_id');
        $events    = (new EventModel())->where('organizer_id', $orgId)->orderBy('event_date', 'ASC')->findAll();
        $eventIds  = array_map(static fn ($e) => (int) $e['id'], $events);
        $selected  = $this->request->getGet('event_id') ? (int) $this->request->getGet('event_id') : null;

        $ticketTypes = [];
        if (! empty($eventIds)) {
            $b = $db->table('ticket_types tt')
                ->select('tt.*, e.title AS event_title, e.event_date, e.city')
                ->join('events e', 'e.id = tt.event_id', 'inner')
                ->whereIn('tt.event_id', $eventIds)
                ->orderBy('e.event_date', 'ASC')
                ->orderBy('tt.price', 'DESC');
            if ($selected && in_array($selected, $eventIds, true)) {
                $b->where('tt.event_id', $selected);
            }
            $ticketTypes = $b->get()->getResultArray();
        }

        return view('organizer/tickets/index', [
            'title'           => 'Kategori & Kuota Tiket | Organizer TIKETIN',
            'activeMenu'      => 'tickets',
            'events'          => $events,
            'selectedEventId' => $selected,
            'ticketTypes'     => $ticketTypes,
        ]);
    }

    public function store()
    {
        $orgId   = (int) session()->get('user_id');
        $eventId = (int) $this->request->getPost('event_id');
        $event   = (new EventModel())->where('id', $eventId)->where('organizer_id', $orgId)->first();
        if (! $event) {
            return redirect()->back()->with('error', 'Event bukan milik akun Organizer Anda.');
        }

        (new TicketTypeModel())->insert([
            'event_id'      => $eventId,
            'name'          => trim((string) $this->request->getPost('name')),
            'description'   => trim((string) $this->request->getPost('description')),
            'gate_info'     => trim((string) $this->request->getPost('gate_info')) ?: 'Gate Utama',
            'price'         => (int) $this->request->getPost('price'),
            'quota'         => max(1, (int) $this->request->getPost('quota')),
            'sold'          => 0,
            'max_per_order' => max(1, (int) ($this->request->getPost('max_per_order') ?: 5)),
            'is_active'     => 1,
        ]);

        return redirect()->to('/organizer/tiket?event_id=' . $eventId)->with('success', 'Kategori tiket berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $orgId   = (int) session()->get('user_id');
        $ttModel = new TicketTypeModel();
        $tt      = $ttModel->find($id);
        if (! $tt) {
            return redirect()->back()->with('error', 'Kategori tiket tidak ditemukan.');
        }
        $event = (new EventModel())->where('id', $tt['event_id'])->where('organizer_id', $orgId)->first();
        if (! $event) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $ttModel->update($id, [
            'name'      => trim((string) $this->request->getPost('name')) ?: $tt['name'],
            'gate_info' => trim((string) $this->request->getPost('gate_info')),
            'price'     => (int) $this->request->getPost('price'),
            'quota'     => max((int) $tt['sold'], (int) $this->request->getPost('quota')),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->back()->with('success', 'Kuota & harga tiket berhasil diperbarui.');
    }
}
