<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;

class HomeController extends BaseController
{
    public function index()
    {
        $eventModel = new EventModel();
        $categoryModel = new EventCategoryModel();

        return view('home/index', [
            'title'      => 'TIKETIN — Platform Pemesanan Tiket Online',
            'categories' => $categoryModel->findAll(),
            'events'     => $eventModel->where('status', 'published')->orderBy('event_date', 'ASC')->findAll(6),
        ]);
    }
}
