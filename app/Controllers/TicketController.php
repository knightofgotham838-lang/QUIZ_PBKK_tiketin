<?php

namespace App\Controllers;

use App\Models\TicketCategoryModel;

class TicketController extends BaseController
{
    public function index(int $eventId)
    {
        $tickets = (new TicketCategoryModel())->where('event_id', $eventId)->findAll();
        return $this->response->setJSON(['data' => $tickets]);
    }

    public function store(int $eventId)
    {
        (new TicketCategoryModel())->insert([
            'event_id'      => $eventId,
            'ticket_name'   => $this->request->getPost('ticket_name'),
            'price'         => $this->request->getPost('price'),
            'quota'         => $this->request->getPost('quota'),
            'max_per_order' => $this->request->getPost('max_per_order') ?? 5,
            'sale_start'    => $this->request->getPost('sale_start'),
            'sale_end'      => $this->request->getPost('sale_end'),
            'status'        => 'active',
        ]);

        return redirect()->back()->with('success', 'Kategori tiket berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        (new TicketCategoryModel())->update($id, $this->request->getPost());
        return redirect()->back()->with('success', 'Kategori tiket berhasil diperbarui.');
    }
}
