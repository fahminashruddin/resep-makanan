<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFavoritesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'recipe_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'recipe_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'image_url' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'source' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'default'    => 'Indonesia Food API',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('recipe_id');
        $this->forge->createTable('favorites');
    }

    public function down()
    {
        $this->forge->dropTable('favorites');
    }
}
