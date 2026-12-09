<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EventModel;
use App\Models\TicketTypeModel;

class TicketTypeController extends BaseController
{
    public function index()
    {
        $eventId         = $this->request->getGet('event_id') ? (int) $this->request->getGet('event_id') : null;
        $eventModel      = new EventModel();
        $ticketTypeModel = new TicketTypeModel();

        return view('admin/tickets/index', [
            'title'           => 'Kelola Kategori Tiket | Admin TIKETIN',
            'activeMenu'      => 'tickets',
            'events'          => $eventModel->orderBy('event_date', 'ASC')->findAll(),
            'selectedEventId' => $eventId,
            'ticketTypes'     => $ticketTypeModel->getAllWithEvent($eventId),
        ]);
    }

    public function store()
    {
        $rules = [
            'event_id' => 'required|integer',
            'name'     => 'required|min_length[2]|max_length[100]',
            'price'    => 'required|integer|greater_than_equal_to[0]',
            'quota'    => 'required|integer|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $ticketTypeModel = new TicketTypeModel();
        $eventId         = (int) $this->request->getPost('event_id');

        $ticketTypeModel->insert([
            'event_id'      => $eventId,
            'name'          => trim((string) $this->request->getPost('name')),
            'description'   => trim((string) $this->request->getPost('description')),
            'gate_info'     => trim((string) $this->request->getPost('gate_info')) ?: 'Gate Utama',
            'price'         => (int) $this->request->getPost('price'),
            'quota'         => (int) $this->request->getPost('quota'),
            'sold'          => 0,
            'max_per_order' => max(1, (int) ($this->request->getPost('max_per_order') ?: 5)),
            'is_active'     => 1,
        ]);

        return redirect()->to('/admin/tiket?event_id=' . $eventId)->with('success', 'Kategori tiket berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $ticketTypeModel = new TicketTypeModel();
        $tt              = $ticketTypeModel->find($id);
        if (! $tt) {
            return redirect()->back()->with('error', 'Kategori tiket tidak ditemukan.');
        }

        $quota = max((int) $tt['sold'], (int) $this->request->getPost('quota'));
        $ticketTypeModel->update($id, [
            'name'          => trim((string) $this->request->getPost('name')) ?: $tt['name'],
            'gate_info'     => trim((string) $this->request->getPost('gate_info')),
            'price'         => (int) $this->request->getPost('price'),
            'quota'         => $quota,
            'max_per_order' => max(1, (int) ($this->request->getPost('max_per_order') ?: 5)),
            'is_active'     => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->back()->with('success', 'Kategori tiket berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $db        = \Config\Database::connect();
        $itemCount = $db->table('order_items')->where('ticket_type_id', $id)->countAllResults();
        if ($itemCount > 0) {
            return redirect()->back()->with('error', 'Kategori tiket sudah pernah dibeli sehingga tidak dapat dihapus. Nonaktifkan saja.');
        }

        (new TicketTypeModel())->delete($id);
        return redirect()->back()->with('success', 'Kategori tiket berhasil dihapus.');
    }
}
