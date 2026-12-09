<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketTypeModel extends Model
{
    protected $table            = 'ticket_types';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'event_id',
        'name',
        'description',
        'gate_info',
        'price',
        'quota',
        'sold',
        'max_per_order',
        'is_active',
    ];

    public function getByEvent(int $eventId, bool $onlyActive = true): array
    {
        $builder = $this->where('event_id', $eventId);
        if ($onlyActive) {
            $builder->where('is_active', 1);
        }
        return $builder->orderBy('price', 'DESC')->findAll();
    }

    public function getAllWithEvent(?int $eventId = null): array
    {
        $builder = $this->db->table('ticket_types tt')
            ->select('tt.*, e.title AS event_title, e.event_date, e.city')
            ->join('events e', 'e.id = tt.event_id', 'inner')
            ->orderBy('e.event_date', 'ASC')
            ->orderBy('tt.price', 'DESC');

        if ($eventId) {
            $builder->where('tt.event_id', $eventId);
        }

        return $builder->get()->getResultArray();
    }
}
