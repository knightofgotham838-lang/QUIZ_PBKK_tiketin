<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTicketCategoriesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'event_id'      => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'ticket_name'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'price'         => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'quota'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'reserved_qty'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'sold_qty'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'max_per_order' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 5],
            'sale_start'    => ['type' => 'DATETIME'],
            'sale_end'      => ['type' => 'DATETIME'],
            'status'        => ['type' => 'ENUM', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('event_id');
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('ticket_categories');
    }

    public function down()
    {
        $this->forge->dropTable('ticket_categories');
    }
}
