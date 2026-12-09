<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;
use App\Models\TicketTypeModel;

class HomeController extends BaseController
{
    public function index()
    {
        $eventModel    = new EventModel();
        $categoryModel = new EventCategoryModel();

        $featuredEvents = $eventModel->getEventsWithStats(['featured' => true, 'category_id' => 1]);
        $allConcerts    = $eventModel->getEventsWithStats(['category_id' => 1]);
        $categories     = $categoryModel->orderBy('id', 'ASC')->findAll();
        $cities         = $eventModel->getCities();

        return view('public/home', [
            'title'          => 'TIKETIN | Platform Pemesanan Tiket Konser & Pertunjukan',
            'featuredEvents' => $featuredEvents,
            'concerts'       => $allConcerts,
            'categories'     => $categories,
            'cities'         => $cities,
            'subTypes'       => concert_sub_types(),
        ]);
    }

    public function catalog()
    {
        $eventModel    = new EventModel();
        $categoryModel = new EventCategoryModel();

        $filters = [
            'q'           => $this->request->getGet('q'),
            'sub_type'    => $this->request->getGet('sub_type'),
            'city'        => $this->request->getGet('city'),
            'category_id' => $this->request->getGet('category_id') ?: 1,
            'sort'        => $this->request->getGet('sort') ?: 'date_asc',
        ];

        if ($this->request->getGet('category_id') === 'all') {
            unset($filters['category_id']);
        }

        $events     = $eventModel->getEventsWithStats($filters);
        $categories = $categoryModel->orderBy('id', 'ASC')->findAll();
        $cities     = $eventModel->getCities();

        return view('public/catalog', [
            'title'      => 'Jelajah Konser & Pertunjukan | TIKETIN',
            'events'     => $events,
            'categories' => $categories,
            'cities'     => $cities,
            'subTypes'   => concert_sub_types(),
            'filters'    => $filters,
        ]);
    }

    public function detail(string $slug)
    {
        $eventModel      = new EventModel();
        $ticketTypeModel = new TicketTypeModel();

        $event = $eventModel->getBySlugWithCategory($slug);
        if (! $event || ($event['status'] !== 'published' && session()->get('user_role') !== 'admin')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Acara konser tidak ditemukan.');
        }

        $ticketTypes = $ticketTypeModel->getByEvent((int) $event['id'], true);
        $related     = array_values(array_filter(
            $eventModel->getEventsWithStats(['category_id' => $event['category_id']]),
            static fn ($e) => (int) $e['id'] !== (int) $event['id']
        ));

        return view('public/detail', [
            'title'       => $event['title'] . ' | TIKETIN',
            'event'       => $event,
            'ticketTypes' => $ticketTypes,
            'related'     => array_slice($related, 0, 3),
        ]);
    }
}
