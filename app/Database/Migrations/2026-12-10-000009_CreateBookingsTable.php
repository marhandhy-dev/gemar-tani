<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBookingsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'code'           => ['type' => 'VARCHAR', 'constraint' => 12, 'null' => true],     // BK-0001, diisi otomatis oleh model
            'listing_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'requester_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'provider_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'target_date'    => ['type' => 'DATE'],
            'quantity_or_area' => ['type' => 'VARCHAR', 'constraint' => 100],
            'location_note'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'         => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'menunggu'], // menunggu|dikonfirmasi|selesai|batal|kedaluwarsa
            'wa_opened_at'   => ['type' => 'DATETIME', 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addKey(['listing_id', 'target_date', 'status']); // dipakai pengecekan bentrok jadwal
        $this->forge->addKey('status');
        $this->forge->addForeignKey('listing_id', 'listings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('requester_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('provider_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('bookings', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('bookings', true);
    }
}