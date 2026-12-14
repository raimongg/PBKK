<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReservationsTable extends Migration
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
            'kode_booking' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'handled_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'nama_pemesan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'no_hp' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
                'null'       => true,
            ],
            'tanggal_booking' => [
                'type' => 'DATE',
            ],
            'jam_booking' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
            ],
            'jumlah_tamu' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 2,
            ],
            'area_tempat' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'indoor',
            ],
            'nomor_meja' => [
                'type'       => 'VARCHAR',
                'constraint' => 25,
                'null'       => true,
            ],
            'status_booking' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'menunggu',
            ],
            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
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
        $this->forge->addUniqueKey('kode_booking');
        $this->forge->addKey('tanggal_booking');
        $this->forge->addKey('status_booking');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('handled_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('reservations', true);
    }

    public function down()
    {
        $this->forge->dropTable('reservations', true);
    }
}
