<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;
use App\Models\TicketCategoryModel;

class EventController extends BaseController
{
    public function index()
    {
        $categorySlug = $this->request->getGet('category');
        $keyword = $this->request->getGet('q');

        $builder = (new EventModel())
            ->select('events.*, event_categories.category_name')
            ->join('event_categories', 'event_categories.id = events.category_id')
            ->where('events.status', 'published');

        if ($categorySlug) {
            $builder->where('event_categories.slug', $categorySlug);
        }
        if ($keyword) {
            $builder->like('events.event_name', $keyword);
        }

        return view('events/index', [
            'title'      => 'Daftar Acara — TIKETIN',
            'events'     => $builder->orderBy('events.event_date', 'ASC')->findAll(),
            'categories' => (new EventCategoryModel())->findAll(),
        ]);
    }

    public function show(string $slug)
    {
        $event = (new EventModel())->where('slug', $slug)->where('status', 'published')->first();
        if (! $event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $tickets = (new TicketCategoryModel())->where('event_id', $event['id'])->where('status', 'active')->findAll();

        return view('events/show', [
            'title'   => $event['event_name'] . ' — TIKETIN',
            'event'   => $event,
            'tickets' => $tickets,
        ]);
    }

    public function adminIndex()
    {
        $builder = new EventModel();
        if (session()->get('role_slug') === 'event_organizer') {
            $builder->where('organizer_id', session()->get('user_id'));
        }

        return view('admin/events/index', [
            'title'  => 'Kelola Acara — TIKETIN',
            'events' => $builder->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/events/form', [
            'title'      => 'Tambah Acara — TIKETIN',
            'categories' => (new EventCategoryModel())->findAll(),
        ]);
    }

    public function store()
    {
        $eventName = (string) $this->request->getPost('event_name');
        $slug = url_title($eventName, '-', true) . '-' . substr(bin2hex(random_bytes(2)), 0, 4);

        (new EventModel())->insert([
            'organizer_id' => session()->get('user_id'),
            'category_id'  => $this->request->getPost('category_id'),
            'event_name'   => $eventName,
            'slug'         => $slug,
            'description'  => $this->request->getPost('description'),
            'event_date'   => $this->request->getPost('event_date'),
            'start_time'   => $this->request->getPost('start_time'),
            'end_time'     => $this->request->getPost('end_time'),
            'venue'        => $this->request->getPost('venue'),
            'address'      => $this->request->getPost('address'),
            'status'       => $this->request->getPost('status') ?? 'draft',
        ]);

        return redirect()->to('/admin/events')->with('success', 'Acara berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $event = (new EventModel())->find($id);
        return view('admin/events/form', [
            'title'      => 'Edit Acara — TIKETIN',
            'event'      => $event,
            'categories' => (new EventCategoryModel())->findAll(),
        ]);
    }

    public function update(int $id)
    {
        (new EventModel())->update($id, $this->request->getPost());
        return redirect()->to('/admin/events')->with('success', 'Acara berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        (new EventModel())->delete($id);
        return redirect()->to('/admin/events')->with('success', 'Acara berhasil diarsipkan.');
    }
}
