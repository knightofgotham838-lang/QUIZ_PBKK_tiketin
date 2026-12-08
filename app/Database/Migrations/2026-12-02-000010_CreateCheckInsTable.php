<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCheckInsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'e_ticket_id'  => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'officer_id'   => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'checkin_time' => ['type' => 'DATETIME'],
            'status'       => ['type' => 'ENUM', 'constraint' => ['success', 'rejected'], 'default' => 'success'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('e_ticket_id', 'e_tickets', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('officer_id', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('check_ins');
    }

    public function down()
    {
        $this->forge->dropTable('check_ins');
    }
}
