<?php

namespace App\Services;

use Config\Database;

class ReportService
{
    public function getDashboardStats(?int $organizerId = null): array
    {
        $db = Database::connect();
        $eventBuilder = $db->table('events')->where('deleted_at IS NULL');
        if ($organizerId !== null) {
            $eventBuilder->where('organizer_id', $organizerId);
        }
        $totalEvents = $eventBuilder->countAllResults();

        $bookingBuilder = $db->table('bookings b')
            ->select('COUNT(b.id) AS total_transactions, COALESCE(SUM(b.total_amount), 0) AS total_revenue')
            ->join('events e', 'e.id = b.event_id')
            ->where('b.status', 'Paid');

        if ($organizerId !== null) {
            $bookingBuilder->where('e.organizer_id', $organizerId);
        }

        $sales = $bookingBuilder->get()->getRowArray();

        return [
            'total_events'       => $totalEvents,
            'total_transactions' => (int) ($sales['total_transactions'] ?? 0),
            'total_revenue'      => (float) ($sales['total_revenue'] ?? 0),
        ];
    }
}
