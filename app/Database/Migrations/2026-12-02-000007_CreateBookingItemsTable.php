<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBookingItemsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                 => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'booking_id'         => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'ticket_category_id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'quantity'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'unit_price'         => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'subtotal'           => ['type' => 'DECIMAL', 'constraint' => '12,2'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('ticket_category_id', 'ticket_categories', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('booking_items');
    }

    public function down()
    {
        $this->forge->dropTable('booking_items');
    }
}
