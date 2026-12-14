<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDpToReservations extends Migration
{
    public function up()
    {
        $this->forge->addColumn('reservations', [
            'dp_nominal' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 50000,
                'after'      => 'nomor_meja',
            ],
            'metode_dp' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'qris',
                'after'      => 'dp_nominal',
            ],
            'status_dp' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'belum_bayar',
                'after'      => 'metode_dp',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('reservations', ['dp_nominal', 'metode_dp', 'status_dp']);
    }
}
