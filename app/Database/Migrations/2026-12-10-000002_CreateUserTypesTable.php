<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserTypesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            // VARCHAR (bukan ENUM) agar Rilis 2 bisa menambah sponsor dan pembeli tanpa ubah struktur
            'type'    => ['type' => 'VARCHAR', 'constraint' => 30],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'type']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('user_types', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('user_types', true);
    }
}