<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateListingsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'listing_type'      => ['type' => 'VARCHAR', 'constraint' => 20],                   // alat | buruh (R2: saprotan, panen)
            'commodity'         => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'umum'],
            'title'             => ['type' => 'VARCHAR', 'constraint' => 150],
            'description'       => ['type' => 'TEXT', 'null' => true],
            'price'             => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'price_unit'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'per_hari'],
            'location_note'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'availability_status' => ['type' => 'ENUM', 'constraint' => ['tersedia', 'penuh', 'habis'], 'default' => 'tersedia'],
            'moderation_status' => ['type' => 'ENUM', 'constraint' => ['menunggu', 'disetujui', 'ditolak'], 'default' => 'menunggu'],
            'moderation_note'   => ['type' => 'TEXT', 'null' => true],
            'is_sponsored'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'expired_at'        => ['type' => 'DATETIME', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['listing_type', 'commodity']);
        $this->forge->addKey(['moderation_status', 'availability_status']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('listings', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('listings', true);
    }
}