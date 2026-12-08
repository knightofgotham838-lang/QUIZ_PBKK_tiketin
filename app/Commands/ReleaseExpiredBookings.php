<?php

namespace App\Commands;

use App\Services\BookingService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class ReleaseExpiredBookings extends BaseCommand
{
    protected $group       = 'TIKETIN';
    protected $name        = 'bookings:release-expired';
    protected $description = 'Membatalkan booking Pending yang melewati batas waktu dan melepas stok.';

    public function run(array $params)
    {
        $count = (new BookingService())->releaseExpiredBookings();
        CLI::write("Selesai. {$count} booking kedaluwarsa telah dilepaskan stoknya.", 'green');
    }
}
