<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $passwordHash = password_hash('password123', PASSWORD_DEFAULT);

        // 1. Ambil role_id
        $roles = [];
        foreach ($this->db->table('roles')->get()->getResultArray() as $r) {
            $roles[$r['role_slug']] = $r['id'];
        }

        // 2. Buat 4 akun demo (jika belum ada)
        $demoUsers = [
            ['role_id' => $roles['super_admin'], 'name' => 'Super Admin TIKETIN', 'email' => 'admin@tiketin.test', 'phone' => '08110000001'],
            ['role_id' => $roles['event_organizer'], 'name' => 'Organizer TIKETIN', 'email' => 'organizer@tiketin.test', 'phone' => '08110000002'],
            ['role_id' => $roles['ticket_officer'], 'name' => 'Petugas Check-in', 'email' => 'officer@tiketin.test', 'phone' => '08110000003'],
            ['role_id' => $roles['customer'], 'name' => 'Budi Pelanggan', 'email' => 'customer@tiketin.test', 'phone' => '08110000004'],
        ];

        foreach ($demoUsers as $u) {
            $exists = $this->db->table('users')->where('email', $u['email'])->get()->getRowArray();
            if (! $exists) {
                $this->db->table('users')->insert([
                    'role_id'    => $u['role_id'],
                    'name'       => $u['name'],
                    'email'      => $u['email'],
                    'password'   => $passwordHash,
                    'phone'      => $u['phone'],
                    'status'     => 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $organizer = $this->db->table('users')->where('email', 'organizer@tiketin.test')->get()->getRowArray();
        $organizerId = $organizer['id'];

        // 3. Ambil 5 kategori awal
        $cats = [];
        foreach ($this->db->table('event_categories')->get()->getResultArray() as $c) {
            $cats[$c['slug']] = $c['id'];
        }

        // 4. Buat 5 acara contoh
        $demoEvents = [
            [
                'category_slug' => 'seminar-dan-workshop',
                'event_name'    => 'Tech & AI Innovation Summit 2026',
                'slug'          => 'tech-ai-innovation-summit-2026',
                'description'   => 'Seminar dan workshop praktis seputar pengembangan AI, arsitektur web modern, dan keamanan aplikasi.',
                'event_date'    => '2026-12-20',
                'start_time'    => '09:00:00',
                'end_time'      => '16:00:00',
                'venue'         => 'Grand City Convention Hall',
                'address'       => 'Jl. Kusuma Bangsa No. 1, Surabaya',
            ],
            [
                'category_slug' => 'konser-dan-pertunjukan',
                'event_name'    => 'Harmoni Malam Nusantara Live',
                'slug'          => 'harmoni-malam-nusantara-live',
                'description'   => 'Konser musik dan pertunjukan seni kolaborasi musisi lintas generasi.',
                'event_date'    => '2026-12-22',
                'start_time'    => '19:00:00',
                'end_time'      => '22:30:00',
                'venue'         => 'Dyandra Convention Center',
                'address'       => 'Jl. Basuki Rahmat No. 93-105, Surabaya',
            ],
            [
                'category_slug' => 'kegiatan-pendidikan',
                'event_name'    => 'Olimpiade Sains & Coding Nasional',
                'slug'          => 'olimpiade-sains-coding-nasional',
                'description'   => 'Kompetisi dan simposium pendidikan bagi pelajar dan mahasiswa di seluruh Indonesia.',
                'event_date'    => '2026-12-24',
                'start_time'    => '08:00:00',
                'end_time'      => '15:00:00',
                'venue'         => 'Aula Kampus Terpadu',
                'address'       => 'Jl. Raya ITS, Sukolilo, Surabaya',
            ],
            [
                'category_slug' => 'festival-dan-pameran',
                'event_name'    => 'Surabaya Creative Expo 2026',
                'slug'          => 'surabaya-creative-expo-2026',
                'description'   => 'Festival ekonomi kreatif, pameran UMKM, karya desain, dan kuliner lokal.',
                'event_date'    => '2026-12-26',
                'start_time'    => '10:00:00',
                'end_time'      => '21:00:00',
                'venue'         => 'Tunjungan Exhibition Hall',
                'address'       => 'Jl. Tunjungan No. 50, Surabaya',
            ],
            [
                'category_slug' => 'kegiatan-komunitas',
                'event_name'    => 'Developer & Startup Community Meetup',
                'slug'          => 'developer-startup-community-meetup',
                'description'   => 'Sesi networking, berbagi pengalaman membangun produk digital, dan diskusi santai komunitas.',
                'event_date'    => '2026-12-28',
                'start_time'    => '15:00:00',
                'end_time'      => '18:00:00',
                'venue'         => 'Co-Working Space Koridor',
                'address'       => 'Jl. Tunjungan No. 12, Surabaya',
            ],
        ];

        foreach ($demoEvents as $ev) {
            $exists = $this->db->table('events')->where('slug', $ev['slug'])->get()->getRowArray();
            if ($exists) {
                continue;
            }

            $catId = $cats[$ev['category_slug']] ?? reset($cats);
            $this->db->table('events')->insert([
                'organizer_id' => $organizerId,
                'category_id'  => $catId,
                'event_name'   => $ev['event_name'],
                'slug'         => $ev['slug'],
                'description'  => $ev['description'],
                'event_date'   => $ev['event_date'],
                'start_time'   => $ev['start_time'],
                'end_time'     => $ev['end_time'],
                'venue'        => $ev['venue'],
                'address'      => $ev['address'],
                'status'       => 'published',
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);
            $eventId = $this->db->insertID();

            $this->db->table('ticket_categories')->insertBatch([
                [
                    'event_id'      => $eventId,
                    'ticket_name'   => 'Early Bird',
                    'price'         => 75000,
                    'quota'         => 50,
                    'reserved_qty'  => 0,
                    'sold_qty'      => 0,
                    'max_per_order' => 4,
                    'sale_start'    => '2026-12-01 00:00:00',
                    'sale_end'      => '2026-12-31 23:59:59',
                    'status'        => 'active',
                ],
                [
                    'event_id'      => $eventId,
                    'ticket_name'   => 'Regular',
                    'price'         => 150000,
                    'quota'         => 150,
                    'reserved_qty'  => 0,
                    'sold_qty'      => 0,
                    'max_per_order' => 5,
                    'sale_start'    => '2026-12-01 00:00:00',
                    'sale_end'      => '2026-12-31 23:59:59',
                    'status'        => 'active',
                ],
                [
                    'event_id'      => $eventId,
                    'ticket_name'   => 'VIP',
                    'price'         => 300000,
                    'quota'         => 30,
                    'reserved_qty'  => 0,
                    'sold_qty'      => 0,
                    'max_per_order' => 3,
                    'sale_start'    => '2026-12-01 00:00:00',
                    'sale_end'      => '2026-12-31 23:59:59',
                    'status'        => 'active',
                ],
            ]);
        }
    }
}
