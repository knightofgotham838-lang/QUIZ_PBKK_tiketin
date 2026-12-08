<?php

namespace App\Controllers;

use App\Services\ReportService;

class ReportController extends BaseController
{
    public function index()
    {
        $organizerId = session()->get('role_slug') === 'event_organizer' ? (int) session()->get('user_id') : null;
        return view('admin/reports', [
            'title' => 'Laporan Penjualan — TIKETIN',
            'stats' => (new ReportService())->getDashboardStats($organizerId),
        ]);
    }

    public function exportPdf()
    {
        // Implementasi ekspor PDF menggunakan Dompdf
        return $this->response->setJSON(['message' => 'Siap diintegrasikan dengan Dompdf.']);
    }

    public function exportExcel()
    {
        // Implementasi ekspor Excel menggunakan PhpSpreadsheet
        return $this->response->setJSON(['message' => 'Siap diintegrasikan dengan PhpSpreadsheet.']);
    }
}
