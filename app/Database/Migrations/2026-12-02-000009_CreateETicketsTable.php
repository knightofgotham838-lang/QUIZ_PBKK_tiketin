<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateETicketsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'booking_item_id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'ticket_code'     => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'attendee_name'   => ['type' => 'VARCHAR', 'constraint' => 120],
            'attendee_email'  => ['type' => 'VARCHAR', 'constraint' => 150],
            'qr_token'        => ['type' => 'VARCHAR', 'constraint' => 128, 'unique' => true],
            'status'          => ['type' => 'ENUM', 'constraint' => ['Valid', 'Used', 'Cancelled'], 'default' => 'Valid'],
            'issued_at'       => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('booking_item_id', 'booking_items', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('e_tickets');
    }

    public function down()
    {
        $this->forge->dropTable('e_tickets');
    }
}
