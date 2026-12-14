<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStorefrontEnhancements extends Migration
{
    public function up()
    {
        // 1. Tambah kolom is_baru & varian_json pada tabel menus
        $this->forge->addColumn('menus', [
            'is_baru' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'after'      => 'is_tersedia',
            ],
            'varian_json' => [
                'type'  => 'TEXT',
                'null'  => true,
                'after' => 'is_baru',
            ],
        ]);

        // 2. Tambah kolom varian, addons, harga_tambahan pada carts
        $this->forge->addColumn('carts', [
            'varian' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'qty',
            ],
            'addons' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'varian',
            ],
            'harga_tambahan' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0,
                'after'      => 'addons',
            ],
        ]);

        // 3. Tambah kolom ongkir, voucher_code, diskon, estimasi_menit pada orders
        $this->forge->addColumn('orders', [
            'ongkir' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0,
                'after'      => 'total_harga',
            ],
            'voucher_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 40,
                'null'       => true,
                'after'      => 'ongkir',
            ],
            'diskon' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0,
                'after'      => 'voucher_code',
            ],
            'estimasi_menit' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 20,
                'after'      => 'diskon',
            ],
        ]);

        // 4. Tambah kolom varian & addons pada order_items
        $this->forge->addColumn('order_items', [
            'varian' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'nama_menu_snapshot',
            ],
            'addons' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'varian',
            ],
        ]);

        // 5. Tabel vouchers
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kode' => ['type' => 'VARCHAR', 'constraint' => 40],
            'nama_promo' => ['type' => 'VARCHAR', 'constraint' => 120],
            'tipe' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'nominal'], // percent | nominal
            'nilai' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'maks_diskon' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'min_belanja' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'is_active' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'berlaku_hingga' => ['type' => 'DATE', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode');
        $this->forge->createTable('vouchers', true);

        // 6. Tabel favorites
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'menu_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'menu_id']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('menu_id', 'menus', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('favorites', true);

        // 7. Tabel reviews
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'menu_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'order_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'rating' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 5],
            'komentar' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('menu_id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('menu_id', 'menus', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('reviews', true);
    }

    public function down()
    {
        $this->forge->dropTable('reviews', true);
        $this->forge->dropTable('favorites', true);
        $this->forge->dropTable('vouchers', true);
        $this->forge->dropColumn('order_items', ['varian', 'addons']);
        $this->forge->dropColumn('orders', ['ongkir', 'voucher_code', 'diskon', 'estimasi_menit']);
        $this->forge->dropColumn('carts', ['varian', 'addons', 'harga_tambahan']);
        $this->forge->dropColumn('menus', ['is_baru', 'varian_json']);
    }
}
