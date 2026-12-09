<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EventCategoryModel;
use App\Models\EventModel;

class EventController extends BaseController
{
    public function index()
    {
        $eventModel = new EventModel();
        $events     = $eventModel->getEventsWithStats([], false);

        return view('admin/events/index', [
            'title'      => 'Kelola Acara Konser & Pertunjukan | Admin TIKETIN',
            'activeMenu' => 'events',
            'events'     => $events,
        ]);
    }

    public function create()
    {
        $categoryModel = new EventCategoryModel();

        return view('admin/events/form', [
            'title'      => 'Tambah Acara Baru | Admin TIKETIN',
            'activeMenu' => 'events',
            'event'      => null,
            'categories' => $categoryModel->orderBy('id', 'ASC')->findAll(),
            'subTypes'   => concert_sub_types(),
        ]);
    }

    public function store()
    {
        $rules = [
            'title'      => 'required|min_length[4]|max_length[180]',
            'performers' => 'required|min_length[2]|max_length[255]',
            'venue_name' => 'required|max_length[180]',
            'city'       => 'required|max_length[100]',
            'event_date' => 'required',
            'description'=> 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $eventModel = new EventModel();
        $title      = trim((string) $this->request->getPost('title'));
        $baseSlug   = generate_slug($title);
        $slug       = $baseSlug;
        if ($eventModel->where('slug', $slug)->first()) {
            $slug = $baseSlug . '-' . substr(md5((string) time()), 0, 4);
        }

        $posterPath = $this->handlePosterUpload() ?: ((string) $this->request->getPost('preset_poster') ?: 'assets/img/posters/concert-1.jpg');

        $eventId = $eventModel->insert([
            'category_id'  => (int) ($this->request->getPost('category_id') ?: 1),
            'title'        => $title,
            'slug'         => $slug,
            'sub_type'     => trim((string) $this->request->getPost('sub_type')) ?: 'Konser Musik',
            'performers'   => trim((string) $this->request->getPost('performers')),
            'promoter'     => trim((string) $this->request->getPost('promoter')),
            'venue_name'   => trim((string) $this->request->getPost('venue_name')),
            'city'         => trim((string) $this->request->getPost('city')),
            'address'      => trim((string) $this->request->getPost('address')),
            'event_date'   => (string) $this->request->getPost('event_date'),
            'start_time'   => trim((string) $this->request->getPost('start_time')) ?: '19:00',
            'end_time'     => trim((string) $this->request->getPost('end_time')) ?: '23:00',
            'description'  => trim((string) $this->request->getPost('description')),
            'terms'        => trim((string) $this->request->getPost('terms')),
            'poster'       => $posterPath,
            'is_featured'  => $this->request->getPost('is_featured') ? 1 : 0,
            'status'       => (string) ($this->request->getPost('status') ?: 'published'),
        ]);

        return redirect()->to('/admin/tiket?event_id=' . $eventId)->with('success', 'Acara berhasil ditambahkan! Silakan tambahkan kategori tiket untuk acara ini.');
    }

    public function edit(int $id)
    {
        $eventModel    = new EventModel();
        $categoryModel = new EventCategoryModel();
        $event         = $eventModel->find($id);

        if (! $event) {
            return redirect()->to('/admin/acara')->with('error', 'Acara tidak ditemukan.');
        }

        return view('admin/events/form', [
            'title'      => 'Edit Acara | Admin TIKETIN',
            'activeMenu' => 'events',
            'event'      => $event,
            'categories' => $categoryModel->orderBy('id', 'ASC')->findAll(),
            'subTypes'   => concert_sub_types(),
        ]);
    }

    public function update(int $id)
    {
        $eventModel = new EventModel();
        $event      = $eventModel->find($id);
        if (! $event) {
            return redirect()->to('/admin/acara')->with('error', 'Acara tidak ditemukan.');
        }

        $uploadedPoster = $this->handlePosterUpload();
        $posterPath     = $uploadedPoster ?: ((string) $this->request->getPost('preset_poster') ?: $event['poster']);

        $eventModel->update($id, [
            'category_id' => (int) ($this->request->getPost('category_id') ?: $event['category_id']),
            'title'       => trim((string) $this->request->getPost('title')),
            'sub_type'    => trim((string) $this->request->getPost('sub_type')) ?: 'Konser Musik',
            'performers'  => trim((string) $this->request->getPost('performers')),
            'promoter'    => trim((string) $this->request->getPost('promoter')),
            'venue_name'  => trim((string) $this->request->getPost('venue_name')),
            'city'        => trim((string) $this->request->getPost('city')),
            'address'     => trim((string) $this->request->getPost('address')),
            'event_date'  => (string) $this->request->getPost('event_date'),
            'start_time'  => trim((string) $this->request->getPost('start_time')) ?: '19:00',
            'end_time'    => trim((string) $this->request->getPost('end_time')) ?: '23:00',
            'description' => trim((string) $this->request->getPost('description')),
            'terms'       => trim((string) $this->request->getPost('terms')),
            'poster'      => $posterPath,
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
            'status'      => (string) ($this->request->getPost('status') ?: 'published'),
        ]);

        return redirect()->to('/admin/acara')->with('success', 'Data acara konser berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $db         = \Config\Database::connect();
        $orderCount = $db->table('orders')->where('event_id', $id)->countAllResults();
        if ($orderCount > 0) {
            return redirect()->to('/admin/acara')->with('error', 'Acara tidak dapat dihapus karena sudah memiliki riwayat transaksi. Ubah status ke "ended" atau "cancelled".');
        }

        (new EventModel())->delete($id);
        return redirect()->to('/admin/acara')->with('success', 'Acara berhasil dihapus.');
    }

    private function handlePosterUpload(): ?string
    {
        $file = $this->request->getFile('poster_file');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }
        $ext = strtolower((string) $file->getClientExtension());
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'svg'], true)) {
            return null;
        }
        $dir = FCPATH . 'uploads/posters';
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $newName = 'poster_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
        $file->move($dir, $newName);
        return 'uploads/posters/' . $newName;
    }
}
