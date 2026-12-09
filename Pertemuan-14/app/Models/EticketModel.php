<?php

namespace App\Models;

use CodeIgniter\Model;

class EticketModel extends Model
{
    protected $table            = 'etickets';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'order_id',
        'order_item_id',
        'event_id',
        'ticket_type_id',
        'user_id',
        'ticket_code',
        'holder_name',
        'holder_email',
        'gate_info',
        'status',
        'checked_in_at',
        'checked_in_by',
    ];

    public function findByTicketCode(string $code): ?array
    {
        $row = $this->db->table('etickets et')
            ->select('et.*, e.title AS event_title, e.performers, e.venue_name, e.city, e.event_date, e.start_time, e.end_time, tt.name AS ticket_type_name, tt.price AS ticket_price, o.order_code, o.status AS order_status')
            ->join('events e', 'e.id = et.event_id', 'left')
            ->join('ticket_types tt', 'tt.id = et.ticket_type_id', 'left')
            ->join('orders o', 'o.id = et.order_id', 'left')
            ->where('et.ticket_code', strtoupper(trim($code)))
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function getByUser(int $userId): array
    {
        return $this->db->table('etickets et')
            ->select('et.*, e.title AS event_title, e.slug AS event_slug, e.performers, e.venue_name, e.city, e.event_date, e.start_time, tt.name AS ticket_type_name, o.order_code')
            ->join('events e', 'e.id = et.event_id', 'left')
            ->join('ticket_types tt', 'tt.id = et.ticket_type_id', 'left')
            ->join('orders o', 'o.id = et.order_id', 'left')
            ->where('et.user_id', $userId)
            ->orderBy('et.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getRecentCheckins(int $limit = 15): array
    {
        return $this->db->table('etickets et')
            ->select('et.*, e.title AS event_title, tt.name AS ticket_type_name, u.name AS verifier_name')
            ->join('events e', 'e.id = et.event_id', 'left')
            ->join('ticket_types tt', 'tt.id = et.ticket_type_id', 'left')
            ->join('users u', 'u.id = et.checked_in_by', 'left')
            ->where('et.status', 'used')
            ->orderBy('et.checked_in_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }
}
