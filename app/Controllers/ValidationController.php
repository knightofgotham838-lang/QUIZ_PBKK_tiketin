<?php

namespace App\Controllers;

use App\Services\QRCodeService;

class ValidationController extends BaseController
{
    public function index()
    {
        return view('officer/scanner', ['title' => 'Validasi QR Check-in — TIKETIN']);
    }

    public function validateQr()
    {
        $qrToken = (string) ($this->request->getPost('qr_token') ?? $this->request->getJSON(true)['qr_token'] ?? '');
        $result = (new QRCodeService())->validateAndCheckIn($qrToken, (int) session()->get('user_id'));

        return $this->response->setJSON($result);
    }
}
