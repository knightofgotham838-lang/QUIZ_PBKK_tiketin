<?php

namespace App\Controllers;

use App\Models\PaymentModel;
use App\Services\PaymentService;

class PaymentController extends BaseController
{
    public function index()
    {
        return view('admin/payments', [
            'title'    => 'Data Pembayaran — TIKETIN',
            'payments' => (new PaymentModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function store()
    {
        $payment = (new PaymentService())->createPayment(
            (int) $this->request->getPost('booking_id'),
            (string) $this->request->getPost('payment_method')
        );

        return $this->response->setJSON(['status' => 'ok', 'payment' => $payment]);
    }

    public function webhook()
    {
        $payload = $this->request->getJSON(true) ?? [];
        $signature = $this->request->getHeaderLine('X-Payment-Signature');

        $ok = (new PaymentService())->handleWebhook($payload, $signature);
        return $this->response->setStatusCode($ok ? 200 : 403)->setJSON(['processed' => $ok]);
    }
}
