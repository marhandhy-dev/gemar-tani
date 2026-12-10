<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCommunityUpdatesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'author_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'type'         => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pengumuman'], // pengumuman | harga
            'commodity'    => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'title'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'body'         => ['type' => 'TEXT', 'null' => true],
            'price'        => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'price_unit'   => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'published_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['type', 'published_at']);
        $this->forge->addForeignKey('author_id', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('community_updates', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('community_updates', true);
    }
}