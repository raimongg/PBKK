<?php

namespace App\Controllers\Organizer;

use App\Controllers\BaseController;
use App\Models\EventCategoryModel;
use App\Models\EventModel;
use App\Models\UserModel;

class EventController extends BaseController
{
    public function index()
    {
        $orgId  = (int) session()->get('user_id');
        $events = (new EventModel())->getEventsWithStats(['organizer_id' => $orgId], false);

        return view('organizer/events/index', [
            'title'      => 'Event Saya | Organizer TIKETIN',
            'activeMenu' => 'events',
            'events'     => $events,
            'orgUser'    => (new UserModel())->find($orgId),
        ]);
    }

    public function create()
    {
        $orgId = (int) session()->get('user_id');

        return view('organizer/events/form', [
            'title'      => 'Buat Event Konser Baru | Organizer TIKETIN',
            'activeMenu' => 'events',
            'event'      => null,
            'orgUser'    => (new UserModel())->find($orgId),
            'categories' => (new EventCategoryModel())->orderBy('id', 'ASC')->findAll(),
            'subTypes'   => concert_sub_types(),
        ]);
    }

    public function store()
    {
        $orgId   = (int) session()->get('user_id');
        $orgUser = (new UserModel())->find($orgId);

        $rules = [
            'title'       => 'required|min_length[4]|max_length[180]',
            'performers'  => 'required|min_length[2]|max_length[255]',
            'venue_name'  => 'required|max_length[180]',
            'city'        => 'required|max_length[100]',
            'event_date'  => 'required',
            'description' => 'required',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $eventModel = new EventModel();
        $title      = trim((string) $this->request->getPost('title'));
        $baseSlug   = generate_slug($title);
        $slug       = $eventModel->where('slug', $baseSlug)->first() ? $baseSlug . '-' . substr(md5((string) time()), 0, 4) : $baseSlug;

        $isVerified = ($orgUser['organizer_status'] ?? 'pending') === 'verified' || $orgUser['role'] === 'admin';
        $reqStatus  = (string) ($this->request->getPost('status') ?: 'published');
        $status     = $isVerified ? $reqStatus : 'draft';

        $eventId = $eventModel->insert([
            'category_id'  => (int) ($this->request->getPost('category_id') ?: 1),
            'organizer_id' => $orgId,
            'title'        => $title,
            'slug'         => $slug,
            'sub_type'     => trim((string) $this->request->getPost('sub_type')) ?: 'Konser Musik',
            'performers'   => trim((string) $this->request->getPost('performers')),
            'promoter'     => $orgUser['organizer_name'] ?: $orgUser['name'],
            'venue_name'   => trim((string) $this->request->getPost('venue_name')),
            'city'         => trim((string) $this->request->getPost('city')),
            'address'      => trim((string) $this->request->getPost('address')),
            'event_date'   => (string) $this->request->getPost('event_date'),
            'start_time'   => trim((string) $this->request->getPost('start_time')) ?: '19:00',
            'end_time'     => trim((string) $this->request->getPost('end_time')) ?: '23:00',
            'description'  => trim((string) $this->request->getPost('description')),
            'terms'        => trim((string) $this->request->getPost('terms')),
            'poster'       => (string) ($this->request->getPost('preset_poster') ?: 'assets/img/posters/concert-1.jpg'),
            'is_featured'  => 0,
            'status'       => $status,
        ]);

        $msg = $isVerified
            ? 'Event berhasil dibuat! Silakan atur kategori & kuota tiket.'
            : 'Event disimpan sebagai DRAFT karena akun Organizer Anda menunggu verifikasi Admin.';

        return redirect()->to('/organizer/tiket?event_id=' . $eventId)->with('success', $msg);
    }

    public function edit(int $id)
    {
        $orgId = (int) session()->get('user_id');
        $event = (new EventModel())->where('id', $id)->where('organizer_id', $orgId)->first();
        if (! $event) {
            return redirect()->to('/organizer/acara')->with('error', 'Event tidak ditemukan.');
        }

        return view('organizer/events/form', [
            'title'      => 'Edit Event | Organizer TIKETIN',
            'activeMenu' => 'events',
            'event'      => $event,
            'orgUser'    => (new UserModel())->find($orgId),
            'categories' => (new EventCategoryModel())->orderBy('id', 'ASC')->findAll(),
            'subTypes'   => concert_sub_types(),
        ]);
    }

    public function update(int $id)
    {
        $orgId      = (int) session()->get('user_id');
        $eventModel = new EventModel();
        $event      = $eventModel->where('id', $id)->where('organizer_id', $orgId)->first();
        if (! $event) {
            return redirect()->to('/organizer/acara')->with('error', 'Event tidak ditemukan.');
        }

        $orgUser    = (new UserModel())->find($orgId);
        $isVerified = ($orgUser['organizer_status'] ?? 'pending') === 'verified';
        $reqStatus  = (string) ($this->request->getPost('status') ?: $event['status']);

        $eventModel->update($id, [
            'title'       => trim((string) $this->request->getPost('title')),
            'sub_type'    => trim((string) $this->request->getPost('sub_type')) ?: 'Konser Musik',
            'performers'  => trim((string) $this->request->getPost('performers')),
            'venue_name'  => trim((string) $this->request->getPost('venue_name')),
            'city'        => trim((string) $this->request->getPost('city')),
            'address'     => trim((string) $this->request->getPost('address')),
            'event_date'  => (string) $this->request->getPost('event_date'),
            'start_time'  => trim((string) $this->request->getPost('start_time')) ?: '19:00',
            'end_time'    => trim((string) $this->request->getPost('end_time')) ?: '23:00',
            'description' => trim((string) $this->request->getPost('description')),
            'terms'       => trim((string) $this->request->getPost('terms')),
            'poster'      => (string) ($this->request->getPost('preset_poster') ?: $event['poster']),
            'status'      => $isVerified ? $reqStatus : 'draft',
        ]);

        return redirect()->to('/organizer/acara')->with('success', 'Event berhasil diperbarui.');
    }
}
