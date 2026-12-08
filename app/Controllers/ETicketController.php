<?php

namespace App\Controllers;

use App\Models\ETicketModel;
use App\Services\QRCodeService;
use Dompdf\Dompdf;

class ETicketController extends BaseController
{
    public function index()
    {
        $tickets = (new ETicketModel())
            ->select('e_tickets.*, events.event_name, events.event_date, events.venue')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id')
            ->join('bookings', 'bookings.id = booking_items.booking_id')
            ->join('events', 'events.id = bookings.event_id')
            ->where('bookings.user_id', session()->get('user_id'))
            ->orderBy('e_tickets.id', 'DESC')
            ->findAll();

        return view('customer/tickets', [
            'title'   => 'Tiket Saya — TIKETIN',
            'tickets' => $tickets,
        ]);
    }

    public function downloadPdf(string $ticketCode)
    {
        $ticket = (new ETicketModel())->where('ticket_code', $ticketCode)->first();
        if (! $ticket) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $qrDataUri = (new QRCodeService())->renderDataUri($ticket['qr_token']);
        $html = view('customer/ticket_pdf', ['ticket' => $ticket, 'qrDataUri' => $qrDataUri]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setBody($dompdf->output());
    }
}
