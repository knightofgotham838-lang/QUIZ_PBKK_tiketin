<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEventCategoriesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'category_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'slug'          => ['type' => 'VARCHAR', 'constraint' => 120, 'unique' => true],
            'description'   => ['type' => 'TEXT', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('event_categories');
    }

    public function down()
    {
        $this->forge->dropTable('event_categories');
    }
}
