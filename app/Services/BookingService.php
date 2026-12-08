<?php

namespace App\Services;

use App\Models\BookingItemModel;
use App\Models\BookingModel;
use App\Models\TicketCategoryModel;
use Config\Database;
use RuntimeException;

class BookingService
{
    public function createBooking(int $userId, int $eventId, array $items, float $discount = 0): array
    {
        $db = Database::connect();
        $db->transException(true)->transStart();

        $subtotal = 0.0;
        $bookingItemsPayload = [];
        $now = date('Y-m-d H:i:s');

        foreach ($items as $item) {
            $categoryId = (int) $item['ticket_category_id'];
            $qty = (int) $item['quantity'];

            if ($qty <= 0) {
                throw new RuntimeException('Jumlah tiket harus lebih dari 0.');
            }

            // Lock baris kategori tiket untuk mencegah overselling (PRD 8.4)
            $category = $db->query(
                'SELECT * FROM ticket_categories WHERE id = ? AND event_id = ? AND deleted_at IS NULL FOR UPDATE',
                [$categoryId, $eventId]
            )->getRowArray();

            if (! $category || $category['status'] !== 'active') {
                throw new RuntimeException('Kategori tiket tidak tersedia.');
            }

            if ($now < $category['sale_start'] || $now > $category['sale_end']) {
                throw new RuntimeException("Periode penjualan tiket {$category['ticket_name']} tidak aktif.");
            }

            if ($qty > (int) $category['max_per_order']) {
                throw new RuntimeException("Maksimal pembelian {$category['ticket_name']} adalah {$category['max_per_order']} tiket.");
            }

            $available = (int) $category['quota'] - (int) $category['reserved_qty'] - (int) $category['sold_qty'];
            if ($available < $qty) {
                throw new RuntimeException("Stok tiket {$category['ticket_name']} tidak mencukupi.");
            }

            // Reservasi stok atomik
            $db->table('ticket_categories')
                ->where('id', $categoryId)
                ->set('reserved_qty', "reserved_qty + {$qty}", false)
                ->update();

            $unitPrice = (float) $category['price'];
            $itemSubtotal = $unitPrice * $qty;
            $subtotal += $itemSubtotal;

            $bookingItemsPayload[] = [
                'ticket_category_id' => $categoryId,
                'quantity'           => $qty,
                'unit_price'         => $unitPrice,
                'subtotal'           => $itemSubtotal,
            ];
        }

        $adminFee = (float) (getenv('tiketin.defaultAdminFee') ?: 5000);
        $totalAmount = max(0, ($subtotal + $adminFee) - $discount);
        $expiryMinutes = (int) (getenv('tiketin.bookingExpiryMinutes') ?: 15);
        $bookingCode = 'TKT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $bookingModel = new BookingModel();
        $bookingId = $bookingModel->insert([
            'booking_code' => $bookingCode,
            'user_id'      => $userId,
            'event_id'     => $eventId,
            'booking_date' => $now,
            'subtotal'     => $subtotal,
            'admin_fee'    => $adminFee,
            'discount'     => $discount,
            'total_amount' => $totalAmount,
            'status'       => 'Pending',
            'expired_at'   => date('Y-m-d H:i:s', strtotime("+{$expiryMinutes} minutes")),
        ], true);

        $itemModel = new BookingItemModel();
        foreach ($bookingItemsPayload as $payload) {
            $payload['booking_id'] = $bookingId;
            $itemModel->insert($payload);
        }

        $db->transComplete();

        return $bookingModel->find($bookingId);
    }

    public function releaseExpiredBookings(): int
    {
        $db = Database::connect();
        $now = date('Y-m-d H:i:s');
        $expiredBookings = $db->table('bookings')
            ->where('status', 'Pending')
            ->where('expired_at <', $now)
            ->get()
            ->getResultArray();

        $releasedCount = 0;
        foreach ($expiredBookings as $booking) {
            $db->transException(true)->transStart();

            $locked = $db->query(
                'SELECT * FROM bookings WHERE id = ? AND status = ? FOR UPDATE',
                [$booking['id'], 'Pending']
            )->getRowArray();

            if ($locked) {
                $items = $db->table('booking_items')->where('booking_id', $locked['id'])->get()->getResultArray();
                foreach ($items as $item) {
                    $qty = (int) $item['quantity'];
                    $db->table('ticket_categories')
                        ->where('id', $item['ticket_category_id'])
                        ->set('reserved_qty', "GREATEST(0, reserved_qty - {$qty})", false)
                        ->update();
                }

                $db->table('bookings')->where('id', $locked['id'])->update(['status' => 'Expired', 'updated_at' => $now]);
                $releasedCount++;
            }

            $db->transComplete();
        }

        return $releasedCount;
    }
}
