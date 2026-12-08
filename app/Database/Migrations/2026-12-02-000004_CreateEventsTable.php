<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEventsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'organizer_id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'category_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'event_name'   => ['type' => 'VARCHAR', 'constraint' => 180],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 200, 'unique' => true],
            'description'  => ['type' => 'TEXT', 'null' => true],
            'poster'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'event_date'   => ['type' => 'DATE'],
            'start_time'   => ['type' => 'TIME'],
            'end_time'     => ['type' => 'TIME'],
            'venue'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'address'      => ['type' => 'TEXT'],
            'status'       => ['type' => 'ENUM', 'constraint' => ['draft', 'published', 'archived'], 'default' => 'draft'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['event_date', 'status']);
        $this->forge->addForeignKey('organizer_id', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('category_id', 'event_categories', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('events');
    }

    public function down()
    {
        $this->forge->dropTable('events');
    }
}
