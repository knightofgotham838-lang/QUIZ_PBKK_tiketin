<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Services\BookingService;

class BookingController extends BaseController
{
    public function index()
    {
        $bookings = (new BookingModel())
            ->where('user_id', session()->get('user_id'))
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('customer/bookings', [
            'title'    => 'Riwayat Booking — TIKETIN',
            'bookings' => $bookings,
        ]);
    }

    public function store()
    {
        try {
            $booking = (new BookingService())->createBooking(
                (int) session()->get('user_id'),
                (int) $this->request->getPost('event_id'),
                (array) $this->request->getPost('items')
            );
            return redirect()->to('/customer/bookings/' . $booking['booking_code'])
                ->with('success', 'Booking dibuat. Selesaikan pembayaran sebelum kedaluwarsa.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function show(string $code)
    {
        $booking = (new BookingModel())
            ->where('booking_code', $code)
            ->where('user_id', session()->get('user_id'))
            ->first();

        return view('customer/booking_detail', [
            'title'   => "Booking {$code} — TIKETIN",
            'booking' => $booking,
        ]);
    }

    public function adminIndex()
    {
        return view('admin/bookings', [
            'title'    => 'Data Pemesanan — TIKETIN',
            'bookings' => (new BookingModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }
}
