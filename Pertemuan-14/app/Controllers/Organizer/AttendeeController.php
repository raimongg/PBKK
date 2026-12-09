<?php

namespace App\Controllers\Organizer;

use App\Controllers\BaseController;
use App\Models\EventModel;

class AttendeeController extends BaseController
{
    public function index()
    {
        $db       = \Config\Database::connect();
        $orgId    = (int) session()->get('user_id');
        $events   = (new EventModel())->where('organizer_id', $orgId)->orderBy('event_date', 'ASC')->findAll();
        $eventIds = array_map(static fn ($e) => (int) $e['id'], $events);

        $eventFilter  = $this->request->getGet('event_id') ? (int) $this->request->getGet('event_id') : null;
        $statusFilter = trim((string) $this->request->getGet('status'));
        $q            = trim((string) $this->request->getGet('q'));

        $attendees = [];
        if (! empty($eventIds)) {
            $b = $db->table('etickets et')
                ->select('et.*, e.title AS event_title, e.event_date, tt.name AS ticket_type_name, o.order_code')
                ->join('events e', 'e.id = et.event_id', 'inner')
                ->join('ticket_types tt', 'tt.id = et.ticket_type_id', 'left')
                ->join('orders o', 'o.id = et.order_id', 'left')
                ->whereIn('et.event_id', $eventIds)
                ->orderBy('et.created_at', 'DESC');

            if ($eventFilter && in_array($eventFilter, $eventIds, true)) {
                $b->where('et.event_id', $eventFilter);
            }
            if ($statusFilter !== '') {
                $b->where('et.status', $statusFilter);
            }
            if ($q !== '') {
                $b->groupStart()
                    ->like('et.holder_name', $q)
                    ->orLike('et.holder_email', $q)
                    ->orLike('et.ticket_code', $q)
                    ->groupEnd();
            }

            $attendees = $b->get()->getResultArray();
        }

        return view('organizer/attendees/index', [
            'title'        => 'Kelola Peserta | Organizer TIKETIN',
            'activeMenu'   => 'attendees',
            'events'       => $events,
            'attendees'    => $attendees,
            'eventFilter'  => $eventFilter,
            'statusFilter' => $statusFilter,
            'q'            => $q,
        ]);
    }
}
