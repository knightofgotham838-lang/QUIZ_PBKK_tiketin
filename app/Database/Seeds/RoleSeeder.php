<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            ['role_name' => 'Super Admin', 'role_slug' => 'super_admin', 'description' => 'Akses penuh terhadap sistem.'],
            ['role_name' => 'Event Organizer', 'role_slug' => 'event_organizer', 'description' => 'Mengelola acara, tiket, dan laporan acara miliknya.'],
            ['role_name' => 'Ticket Officer', 'role_slug' => 'ticket_officer', 'description' => 'Memindai QR Code dan memvalidasi check-in peserta.'],
            ['role_name' => 'Customer', 'role_slug' => 'customer', 'description' => 'Mencari acara, memesan tiket, dan mengunduh e-ticket.'],
        ];
        $this->db->table('roles')->insertBatch($roles);
    }
}
