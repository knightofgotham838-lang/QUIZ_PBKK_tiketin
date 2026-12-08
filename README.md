# TIKETIN — Online Ticket Booking & Management System

Aplikasi pemesanan dan pengelolaan tiket berbasis web menggunakan **CodeIgniter 4**, **PHP 8.2+**, **MySQL 8 / MariaDB**, dan **Bootstrap 5**.

## Jenis Acara / Kategori Awal
1. Seminar dan Workshop
2. Konser dan Pertunjukan
3. Kegiatan Pendidikan
4. Festival dan Pameran
5. Kegiatan Komunitas

## Setup Lokal
1. Salin `.env.example` menjadi `.env` dan sesuaikan koneksi database MySQL serta kunci payment gateway.
2. Instal dependensi:
   ```bash
   composer install
   ```
3. Jalankan migrasi dan seeder:
   ```bash
   php spark migrate
   php spark db:seed DatabaseSeeder
   ```
4. Jalankan server pengembangan:
   ```bash
   php spark serve
   ```
5. Jadwalkan cron job tiap menit untuk melepas stok booking yang kedaluwarsa:
   ```bash
   * * * * * cd /path/to/tiketin && php spark bookings:release-expired >> /dev/null 2>&1
   ```
