<?php

namespace App\Services;

use App\Models\BookingModel;
use App\Models\PaymentLogModel;
use App\Models\PaymentModel;
use Config\Database;
use RuntimeException;

class PaymentService
{
    public function createPayment(int $bookingId, string $method): array
    {
        $booking = (new BookingModel())->find($bookingId);
        if (! $booking || $booking['status'] !== 'Pending') {
            throw new RuntimeException('Booking tidak valid atau sudah diproses.');
        }

        $reference = 'PAY-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $paymentModel = new PaymentModel();

        $id = $paymentModel->insert([
            'booking_id'        => $bookingId,
            'payment_reference' => $reference,
            'payment_method'    => $method,
            'amount'            => $booking['total_amount'],
            'payment_status'    => 'Pending',
            'created_at'        => date('Y-m-d H:i:s'),
        ], true);

        return $paymentModel->find($id);
    }

    public function handleWebhook(array $payload, string $signatureHeader): bool
    {
        $serverKey = getenv('payment.gateway.serverKey') ?: '';
        $expectedSig = hash('sha512', ($payload['payment_reference'] ?? '') . ($payload['status'] ?? '') . ($payload['amount'] ?? '') . $serverKey);
        $isValidSig = hash_equals($expectedSig, $signatureHeader);

        $paymentModel = new PaymentModel();
        $payment = $paymentModel->where('payment_reference', $payload['payment_reference'] ?? '')->first();

        (new PaymentLogModel())->insert([
            'payment_id'       => $payment['id'] ?? null,
            'gateway_event_id' => $payload['event_id'] ?? null,
            'payload'          => json_encode($payload),
            'signature_valid'  => $isValidSig ? 1 : 0,
            'processed_at'     => date('Y-m-d H:i:s'),
        ]);

        if (! $isValidSig || ! $payment) {
            return false;
        }

        // Idempotency: abaikan jika pembayaran sudah berstatus Paid (PRD 11.5)
        if ($payment['payment_status'] === 'Paid') {
            return true;
        }

        if (($payload['status'] ?? '') === 'PAID' && (float) ($payload['amount'] ?? 0) === (float) $payment['amount']) {
            $db = Database::connect();
            $db->transException(true)->transStart();

            $now = date('Y-m-d H:i:s');
            $paymentModel->update($payment['id'], ['payment_status' => 'Paid', 'paid_at' => $now]);

            $booking = $db->query('SELECT * FROM bookings WHERE id = ? FOR UPDATE', [$payment['booking_id']])->getRowArray();
            if ($booking && $booking['status'] === 'Pending') {
                $db->table('bookings')->where('id', $booking['id'])->update(['status' => 'Paid', 'updated_at' => $now]);

                $items = $db->table('booking_items')->where('booking_id', $booking['id'])->get()->getResultArray();
                foreach ($items as $item) {
                    $qty = (int) $item['quantity'];
                    $db->table('ticket_categories')
                        ->where('id', $item['ticket_category_id'])
                        ->set('reserved_qty', "GREATEST(0, reserved_qty - {$qty})", false)
                        ->set('sold_qty', "sold_qty + {$qty}", false)
                        ->update();
                }

                (new TicketService())->issueTicketsForBooking((int) $booking['id'], (int) $booking['user_id']);
            }

            $db->transComplete();
        }

        return true;
    }
}
