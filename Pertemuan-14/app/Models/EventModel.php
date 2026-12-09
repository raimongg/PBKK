<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table            = 'events';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'category_id',
        'organizer_id',
        'title',
        'slug',
        'sub_type',
        'performers',
        'promoter',
        'venue_name',
        'city',
        'address',
        'event_date',
        'start_time',
        'end_time',
        'description',
        'terms',
        'poster',
        'banner_theme',
        'is_featured',
        'status',
    ];

    /**
     * Ambil daftar acara dengan harga mulai, total kuota, dan sisa tiket real-time.
     */
    public function getEventsWithStats(array $filters = [], bool $onlyPublished = true): array
    {
        $builder = $this->db->table('events e')
            ->select('e.*, c.name AS category_name, c.slug AS category_slug')
            ->select('COALESCE(MIN(CASE WHEN tt.is_active = 1 THEN tt.price END), 0) AS min_price', false)
            ->select('COALESCE(SUM(CASE WHEN tt.is_active = 1 THEN tt.quota ELSE 0 END), 0) AS total_quota', false)
            ->select('COALESCE(SUM(CASE WHEN tt.is_active = 1 THEN tt.sold ELSE 0 END), 0) AS total_sold', false)
            ->join('event_categories c', 'c.id = e.category_id', 'left')
            ->join('ticket_types tt', 'tt.event_id = e.id', 'left')
            ->groupBy('e.id');

        if ($onlyPublished) {
            $builder->where('e.status', 'published');
        }

        if (! empty($filters['q'])) {
            $q = trim($filters['q']);
            $builder->groupStart()
                ->like('e.title', $q)
                ->orLike('e.performers', $q)
                ->orLike('e.venue_name', $q)
                ->orLike('e.city', $q)
                ->groupEnd();
        }

        if (! empty($filters['sub_type'])) {
            $builder->where('e.sub_type', $filters['sub_type']);
        }

        if (! empty($filters['city'])) {
            $builder->where('e.city', $filters['city']);
        }

        if (! empty($filters['category_id'])) {
            $builder->where('e.category_id', (int) $filters['category_id']);
        }

        if (! empty($filters['organizer_id'])) {
            $builder->where('e.organizer_id', (int) $filters['organizer_id']);
        }

        if (! empty($filters['featured'])) {
            $builder->where('e.is_featured', 1);
        }

        $sort = $filters['sort'] ?? 'date_asc';
        switch ($sort) {
            case 'price_asc':
                $builder->orderBy('min_price', 'ASC');
                break;
            case 'price_desc':
                $builder->orderBy('min_price', 'DESC');
                break;
            case 'newest':
                $builder->orderBy('e.created_at', 'DESC');
                break;
            default:
                $builder->orderBy('e.is_featured', 'DESC')->orderBy('e.event_date', 'ASC');
                break;
        }

        return $builder->get()->getResultArray();
    }

    public function getBySlugWithCategory(string $slug): ?array
    {
        $row = $this->db->table('events e')
            ->select('e.*, c.name AS category_name, c.slug AS category_slug')
            ->join('event_categories c', 'c.id = e.category_id', 'left')
            ->where('e.slug', $slug)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function getCities(): array
    {
        $rows = $this->select('city')
            ->distinct()
            ->where('status', 'published')
            ->orderBy('city', 'ASC')
            ->findAll();

        return array_column($rows, 'city');
    }
}
