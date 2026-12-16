<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMidtransPaymentColumns extends Migration
{
    public function up()
    {
        $orderColumns = [
            'midtrans_order_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 60,
                'null'       => true,
                'after'      => 'status_pembayaran',
            ],
            'snap_token' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'midtrans_order_id',
            ],
            'payment_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
                'after'      => 'snap_token',
            ],
            'payment_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'after'      => 'payment_url',
            ],
            'payment_status_detail' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
                'after'      => 'payment_type',
            ],
            'paid_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'payment_status_detail',
            ],
        ];

        $this->forge->addColumn('orders', $orderColumns);

        $reservationColumns = [
            'midtrans_order_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 60,
                'null'       => true,
                'after'      => 'status_dp',
            ],
            'snap_token' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'midtrans_order_id',
            ],
            'payment_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
                'after'      => 'snap_token',
            ],
            'payment_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'after'      => 'payment_url',
            ],
            'payment_status_detail' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
                'after'      => 'payment_type',
            ],
            'paid_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'payment_status_detail',
            ],
        ];

        $this->forge->addColumn('reservations', $reservationColumns);
    }

    public function down()
    {
        $cols = [
            'midtrans_order_id',
            'snap_token',
            'payment_url',
            'payment_type',
            'payment_status_detail',
            'paid_at',
        ];

        $this->forge->dropColumn('orders', $cols);
        $this->forge->dropColumn('reservations', $cols);
    }
}
