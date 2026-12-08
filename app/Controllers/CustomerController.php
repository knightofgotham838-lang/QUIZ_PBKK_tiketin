<?php

namespace App\Controllers;

use App\Models\BookingModel;

class CustomerController extends BaseController
{
    public function index()
    {
        $userId = (int) session()->get('user_id');
        $bookings = (new BookingModel())
            ->select('bookings.*, events.event_name, events.event_date')
            ->join('events', 'events.id = bookings.event_id')
            ->where('bookings.user_id', $userId)
            ->orderBy('bookings.id', 'DESC')
            ->findAll(5);

        return view('customer/dashboard', [
            'title'    => 'Dashboard Customer — TIKETIN',
            'bookings' => $bookings,
        ]);
    }
}
