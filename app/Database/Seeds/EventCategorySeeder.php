<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EventCategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['category_name' => 'Seminar dan Workshop', 'slug' => 'seminar-dan-workshop', 'description' => 'Acara pelatihan, seminar profesional, dan lokakarya.'],
            ['category_name' => 'Konser dan Pertunjukan', 'slug' => 'konser-dan-pertunjukan', 'description' => 'Konser musik, teater, dan seni pertunjukan.'],
            ['category_name' => 'Kegiatan Pendidikan', 'slug' => 'kegiatan-pendidikan', 'description' => 'Kuliah umum, simposium, dan lomba akademik.'],
            ['category_name' => 'Festival dan Pameran', 'slug' => 'festival-dan-pameran', 'description' => 'Festival budaya, bazar, dan pameran tematik.'],
            ['category_name' => 'Kegiatan Komunitas', 'slug' => 'kegiatan-komunitas', 'description' => 'Meetup, gathering, dan acara sosial komunitas.'],
        ];
        $this->db->table('event_categories')->insertBatch($categories);
    }
}
