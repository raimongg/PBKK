<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FoodOrderSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $foodVarian = json_encode([
            'label'   => 'Level Pedas',
            'options' => [
                ['name' => 'Tidak Pedas', 'price' => 0],
                ['name' => 'Pedas Sedang', 'price' => 0],
                ['name' => 'Pedas', 'price' => 0],
                ['name' => 'Ekstra Pedas', 'price' => 2000],
            ],
            'addons' => [
                ['name' => 'Extra Telur Mata Sapi', 'price' => 5000],
                ['name' => 'Extra Kerupuk Udang', 'price' => 3000],
                ['name' => 'Nasi Putih Tambah', 'price' => 6000],
            ],
        ]);

        $drinkVarian = json_encode([
            'label'   => 'Ukuran & Takaran',
            'options' => [
                ['name' => 'Regular (Normal)', 'price' => 0],
                ['name' => 'Regular (Less Sugar)', 'price' => 0],
                ['name' => 'Regular (Less Ice)', 'price' => 0],
                ['name' => 'Large (+4000)', 'price' => 4000],
            ],
            'addons' => [
                ['name' => 'Extra Espresso Shot', 'price' => 6000],
                ['name' => 'Topping Jelly', 'price' => 4000],
            ],
        ]);

        $snackVarian = json_encode([
            'label'   => 'Pilihan Saus',
            'options' => [
                ['name' => 'Original', 'price' => 0],
                ['name' => 'Saus Pedas Chili Oil', 'price' => 0],
                ['name' => 'Saus Keju', 'price' => 3000],
            ],
            'addons' => [
                ['name' => 'Extra Keju Parut', 'price' => 4000],
                ['name' => 'Extra Saus Aioli', 'price' => 3000],
            ],
        ]);

        $westernSteakVarian = json_encode([
            'label'   => 'Tingkat Kematangan & Saus',
            'options' => [
                ['name' => 'Medium Rare (Mushroom)', 'price' => 0],
                ['name' => 'Medium (Blackpepper)', 'price' => 0],
                ['name' => 'Medium Well (BBQ)', 'price' => 0],
                ['name' => 'Well Done (Mushroom)', 'price' => 0],
            ],
            'addons' => [
                ['name' => 'Extra Potato Wedges', 'price' => 12000],
                ['name' => 'Extra Mushroom Sauce', 'price' => 7000],
                ['name' => 'Extra Melted Cheese', 'price' => 8000],
            ],
        ]);

        $westernDishVarian = json_encode([
            'label'   => 'Pilihan Porsi & Saus',
            'options' => [
                ['name' => 'Regular Classic', 'price' => 0],
                ['name' => 'Extra Creamy / Spicy', 'price' => 3000],
                ['name' => 'Large Portion', 'price' => 10000],
            ],
            'addons' => [
                ['name' => 'Extra Smoked Beef', 'price' => 9000],
                ['name' => 'Extra Mozzarella / Cheddar', 'price' => 7000],
                ['name' => 'Side French Fries', 'price' => 12000],
            ],
        ]);

        $users = [
            ['id' => 1, 'nama' => 'Administrator ManganRek', 'email' => 'admin@foodorder.id', 'password' => password_hash('admin123', PASSWORD_BCRYPT), 'role' => 'admin', 'no_hp' => '081200000001', 'alamat' => 'Jl. Tunjungan Kuliner No. 18, Surabaya, Jawa Timur', 'is_active' => 1, 'created_at' => '2026-12-01 08:00:00', 'updated_at' => '2026-12-01 08:00:00'],
            ['id' => 2, 'nama' => 'Rina Kasir', 'email' => 'kasir@foodorder.id', 'password' => password_hash('kasir123', PASSWORD_BCRYPT), 'role' => 'kasir', 'no_hp' => '081200000002', 'alamat' => 'Jl. Tunjungan Kuliner No. 18, Surabaya, Jawa Timur', 'is_active' => 1, 'created_at' => '2026-12-01 08:05:00', 'updated_at' => '2026-12-01 08:05:00'],
            ['id' => 3, 'nama' => 'Budi Santoso', 'email' => 'budi@foodorder.id', 'password' => password_hash('customer123', PASSWORD_BCRYPT), 'role' => 'customer', 'no_hp' => '081234567890', 'alamat' => 'Jl. Darmo Permai No. 24, Surabaya', 'is_active' => 1, 'created_at' => '2026-12-02 09:00:00', 'updated_at' => '2026-12-02 09:00:00'],
            ['id' => 4, 'nama' => 'Siti Rahmawati', 'email' => 'siti@foodorder.id', 'password' => password_hash('customer123', PASSWORD_BCRYPT), 'role' => 'customer', 'no_hp' => '081298765432', 'alamat' => 'Jl. Raya Gubeng No. 88, Surabaya', 'is_active' => 1, 'created_at' => '2026-12-02 10:15:00', 'updated_at' => '2026-12-02 10:15:00'],
        ];
        $this->db->table('users')->insertBatch($users);

        $categories = [
            ['id' => 1, 'nama_kategori' => 'Makanan Utama', 'slug' => 'makanan-utama', 'deskripsi' => 'Hidangan utama khas Nusantara dan modern yang mengenyangkan.', 'ikon' => 'ti-flame', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'nama_kategori' => 'Minuman', 'slug' => 'minuman', 'deskripsi' => 'Aneka minuman segar, kopi racikan barista, dan teh pilihan.', 'ikon' => 'ti-cup', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'nama_kategori' => 'Camilan', 'slug' => 'camilan', 'deskripsi' => 'Makanan ringan renyah dan gurih cocok untuk teman santai.', 'ikon' => 'ti-cookie', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'nama_kategori' => 'Dessert', 'slug' => 'dessert', 'deskripsi' => 'Hidangan penutup manis untuk melengkapi santapan Anda.', 'ikon' => 'ti-cake', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'nama_kategori' => 'Paket Hemat', 'slug' => 'paket-hemat', 'deskripsi' => 'Kombinasi makanan dan minuman dengan harga lebih ekonomis.', 'ikon' => 'ti-package', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'nama_kategori' => 'Makanan Western', 'slug' => 'makanan-western', 'deskripsi' => 'Steak panggang, pasta creamy, burger brioche, dan hidangan khas Barat.', 'ikon' => 'ti-meat', 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('categories')->insertBatch($categories);

        $menus = [
            ['id' => 1, 'category_id' => 1, 'nama_menu' => 'Nasi Goreng Spesial', 'slug' => 'nasi-goreng-spesial', 'deskripsi' => 'Nasi goreng bumbu rempah dengan telur mata sapi, ayam suwir, sate ayam, dan kerupuk udang.', 'harga' => 28000, 'stok' => 35, 'gambar' => 'nasi-goreng.jpg', 'is_tersedia' => 1, 'is_baru' => 0, 'varian_json' => $foodVarian, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'category_id' => 1, 'nama_menu' => 'Ayam Bakar Madu', 'slug' => 'ayam-bakar-madu', 'deskripsi' => 'Ayam kampung bakar olesan madu murni disajikan dengan nasi hangat, lalapan, dan sambal terasi.', 'harga' => 34000, 'stok' => 28, 'gambar' => 'ayam-bakar.jpg', 'is_tersedia' => 1, 'is_baru' => 0, 'varian_json' => $foodVarian, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'category_id' => 1, 'nama_menu' => 'Mie Goreng Seafood', 'slug' => 'mie-goreng-seafood', 'deskripsi' => 'Mie telur tumis dengan udang segar, cumi, bakso ikan, dan sayuran hijau renyah.', 'harga' => 32000, 'stok' => 24, 'gambar' => 'mie-seafood.jpg', 'is_tersedia' => 1, 'is_baru' => 1, 'varian_json' => $foodVarian, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'category_id' => 1, 'nama_menu' => 'Soto Betawi Daging', 'slug' => 'soto-betawi-daging', 'deskripsi' => 'Kuah santan gurih khas Betawi dengan potongan daging sapi empuk, kentang, tomat, dan emping.', 'harga' => 36000, 'stok' => 18, 'gambar' => 'soto-betawi.jpg', 'is_tersedia' => 1, 'is_baru' => 0, 'varian_json' => $foodVarian, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'category_id' => 2, 'nama_menu' => 'Es Kopi Susu Gula Aren', 'slug' => 'es-kopi-susu-gula-aren', 'deskripsi' => 'Espresso arabika pilihan berpadu susu segar dan manis alami gula aren Nusantara.', 'harga' => 22000, 'stok' => 50, 'gambar' => 'kopi-susu.jpg', 'is_tersedia' => 1, 'is_baru' => 0, 'varian_json' => $drinkVarian, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'category_id' => 2, 'nama_menu' => 'Es Teh Leci Segar', 'slug' => 'es-teh-leci-segar', 'deskripsi' => 'Teh melati dingin disajikan dengan buah leci utuh dan daun mint menyegarkan.', 'harga' => 16000, 'stok' => 45, 'gambar' => 'teh-leci.jpg', 'is_tersedia' => 1, 'is_baru' => 0, 'varian_json' => $drinkVarian, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'category_id' => 2, 'nama_menu' => 'Jus Alpukat Cokelat', 'slug' => 'jus-alpukat-cokelat', 'deskripsi' => 'Alpukat mentega lembut diblender kental dengan topping saus cokelat premium.', 'harga' => 20000, 'stok' => 0, 'gambar' => 'jus-alpukat.jpg', 'is_tersedia' => 1, 'is_baru' => 0, 'varian_json' => $drinkVarian, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'category_id' => 3, 'nama_menu' => 'Kentang Goreng Truffle', 'slug' => 'kentang-goreng-truffle', 'deskripsi' => 'Kentang goreng renyah dibumbui garam laut, parmesan, dan aroma minyak truffle.', 'harga' => 22000, 'stok' => 40, 'gambar' => 'kentang-goreng.jpg', 'is_tersedia' => 1, 'is_baru' => 1, 'varian_json' => $snackVarian, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'category_id' => 3, 'nama_menu' => 'Dimsum Ayam Udang (4 pcs)', 'slug' => 'dimsum-ayam-udang', 'deskripsi' => 'Dimsum kukus isi ayam dan udang cincang disajikan bersama saus chili oil rumahan.', 'harga' => 25000, 'stok' => 6, 'gambar' => 'dimsum.jpg', 'is_tersedia' => 1, 'is_baru' => 0, 'varian_json' => $snackVarian, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 10, 'category_id' => 4, 'nama_menu' => 'Pudding Karamel Klasik', 'slug' => 'pudding-karamel-klasik', 'deskripsi' => 'Puding custard lembut dengan saus karamel keemasan yang lumer di mulut.', 'harga' => 18000, 'stok' => 22, 'gambar' => 'pudding-karamel.jpg', 'is_tersedia' => 1, 'is_baru' => 1, 'varian_json' => $snackVarian, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 11, 'category_id' => 4, 'nama_menu' => 'Pisang Goreng Keju Cokelat', 'slug' => 'pisang-goreng-keju-cokelat', 'deskripsi' => 'Pisang kepok goreng krispi dengan taburan keju parut melimpah dan meses cokelat.', 'harga' => 19000, 'stok' => 25, 'gambar' => 'pisang-keju.jpg', 'is_tersedia' => 1, 'is_baru' => 0, 'varian_json' => $snackVarian, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 12, 'category_id' => 5, 'nama_menu' => 'Paket Kenyang Berdua', 'slug' => 'paket-kenyang-berdua', 'deskripsi' => '1 Nasi Goreng Spesial + 1 Ayam Bakar Madu + 2 Es Teh Leci Segar (lebih hemat Rp 12.000).', 'harga' => 82000, 'stok' => 15, 'gambar' => 'paket-berdua.jpg', 'is_tersedia' => 1, 'is_baru' => 0, 'varian_json' => $foodVarian, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 13, 'category_id' => 6, 'nama_menu' => 'Beef Sirloin Steak', 'slug' => 'beef-sirloin-steak', 'deskripsi' => 'Steak daging sirloin 200gr panggang juicy disajikan dengan saus mushroom atau blackpepper, potato wedges, dan sayuran panggang.', 'harga' => 78000, 'stok' => 20, 'gambar' => 'beef-sirloin-steak.jpg', 'is_tersedia' => 1, 'is_baru' => 1, 'varian_json' => $westernSteakVarian, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 14, 'category_id' => 6, 'nama_menu' => 'Spaghetti Carbonara Creamy', 'slug' => 'spaghetti-carbonara-creamy', 'deskripsi' => 'Pasta spaghetti al dente berbalut saus krim keju parmesan lembut, smoked beef renyah, lada hitam, dan parsley segar.', 'harga' => 42000, 'stok' => 30, 'gambar' => 'spaghetti-carbonara.jpg', 'is_tersedia' => 1, 'is_baru' => 1, 'varian_json' => $westernDishVarian, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 15, 'category_id' => 6, 'nama_menu' => 'Classic Smash Cheese Burger', 'slug' => 'classic-smash-cheese-burger', 'deskripsi' => 'Double beef patty panggang juicy dengan keju cheddar leleh, selada, tomat, acar, roti brioche panggang, dan french fries.', 'harga' => 46000, 'stok' => 25, 'gambar' => 'smash-cheese-burger.jpg', 'is_tersedia' => 1, 'is_baru' => 1, 'varian_json' => $westernDishVarian, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 16, 'category_id' => 6, 'nama_menu' => 'Crispy Chicken Parmigiana', 'slug' => 'crispy-chicken-parmigiana', 'deskripsi' => 'Fillet dada ayam goreng renyah dilapisi saus marinara tomat dan keju mozzarella panggang, disajikan dengan creamy mashed potato.', 'harga' => 48000, 'stok' => 22, 'gambar' => 'chicken-parmigiana.jpg', 'is_tersedia' => 1, 'is_baru' => 0, 'varian_json' => $westernDishVarian, 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('menus')->insertBatch($menus);

        $orders = [
            ['id' => 1, 'kode_pesanan' => 'FO-20261205-0001', 'user_id' => 3, 'handled_by' => 2, 'tipe_pesanan' => 'dine_in', 'nomor_meja' => 'Meja 04', 'alamat_pengiriman' => null, 'metode_pembayaran' => 'qris', 'status_pembayaran' => 'lunas', 'status_pesanan' => 'selesai', 'total_harga' => 72000, 'ongkir' => 0, 'voucher_code' => null, 'diskon' => 0, 'estimasi_menit' => 20, 'catatan' => 'Sambal dipisah ya', 'created_at' => '2026-12-05 12:15:00', 'updated_at' => '2026-12-05 12:45:00'],
            ['id' => 2, 'kode_pesanan' => 'FO-20261206-0002', 'user_id' => 4, 'handled_by' => 2, 'tipe_pesanan' => 'delivery', 'nomor_meja' => null, 'alamat_pengiriman' => 'Jl. Sudirman No. 88, Jakarta Selatan', 'metode_pembayaran' => 'transfer', 'status_pembayaran' => 'lunas', 'status_pesanan' => 'selesai', 'total_harga' => 104000, 'ongkir' => 0, 'voucher_code' => null, 'diskon' => 0, 'estimasi_menit' => 35, 'catatan' => 'Tolong tambahkan sendok plastik', 'created_at' => '2026-12-06 18:30:00', 'updated_at' => '2026-12-06 19:10:00'],
            ['id' => 3, 'kode_pesanan' => 'FO-20261207-0003', 'user_id' => 3, 'handled_by' => 2, 'tipe_pesanan' => 'take_away', 'nomor_meja' => null, 'alamat_pengiriman' => null, 'metode_pembayaran' => 'ewallet', 'status_pembayaran' => 'lunas', 'status_pesanan' => 'selesai', 'total_harga' => 61000, 'ongkir' => 0, 'voucher_code' => null, 'diskon' => 0, 'estimasi_menit' => 15, 'catatan' => 'Level pedas sedang', 'created_at' => '2026-12-07 13:05:00', 'updated_at' => '2026-12-07 13:30:00'],
            ['id' => 4, 'kode_pesanan' => 'FO-20261208-0004', 'user_id' => 4, 'handled_by' => 2, 'tipe_pesanan' => 'dine_in', 'nomor_meja' => 'Meja 07', 'alamat_pengiriman' => null, 'metode_pembayaran' => 'qris', 'status_pembayaran' => 'lunas', 'status_pesanan' => 'selesai', 'total_harga' => 90000, 'ongkir' => 0, 'voucher_code' => null, 'diskon' => 0, 'estimasi_menit' => 20, 'catatan' => null, 'created_at' => '2026-12-08 19:20:00', 'updated_at' => '2026-12-08 20:00:00'],
            ['id' => 5, 'kode_pesanan' => 'FO-20261209-0005', 'user_id' => 3, 'handled_by' => 2, 'tipe_pesanan' => 'dine_in', 'nomor_meja' => 'Meja 02', 'alamat_pengiriman' => null, 'metode_pembayaran' => 'tunai', 'status_pembayaran' => 'lunas', 'status_pesanan' => 'diproses', 'total_harga' => 50000, 'ongkir' => 0, 'voucher_code' => null, 'diskon' => 0, 'estimasi_menit' => 15, 'catatan' => 'Es sedikit untuk kopinya', 'created_at' => '2026-12-09 11:40:00', 'updated_at' => '2026-12-09 11:45:00'],
            ['id' => 6, 'kode_pesanan' => 'FO-20261209-0006', 'user_id' => 4, 'handled_by' => null, 'tipe_pesanan' => 'delivery', 'nomor_meja' => null, 'alamat_pengiriman' => 'Jl. Sudirman No. 88, Jakarta Selatan', 'metode_pembayaran' => 'qris', 'status_pembayaran' => 'belum_bayar', 'status_pesanan' => 'menunggu', 'total_harga' => 82000, 'ongkir' => 10000, 'voucher_code' => 'GRATISONGKIR', 'diskon' => 10000, 'estimasi_menit' => 30, 'catatan' => 'Hubungi saat kurir sampai lobby', 'created_at' => '2026-12-09 12:10:00', 'updated_at' => '2026-12-09 12:10:00'],
        ];
        $this->db->table('orders')->insertBatch($orders);

        $items = [
            ['order_id' => 1, 'menu_id' => 1, 'nama_menu_snapshot' => 'Nasi Goreng Spesial', 'varian' => 'Pedas Sedang', 'addons' => null, 'harga_satuan' => 28000, 'qty' => 2, 'subtotal' => 56000, 'catatan' => '1 pedas, 1 tidak pedas', 'created_at' => '2026-12-05 12:15:00'],
            ['order_id' => 1, 'menu_id' => 6, 'nama_menu_snapshot' => 'Es Teh Leci Segar', 'varian' => 'Regular (Less Ice)', 'addons' => null, 'harga_satuan' => 16000, 'qty' => 1, 'subtotal' => 16000, 'catatan' => null, 'created_at' => '2026-12-05 12:15:00'],
            ['order_id' => 2, 'menu_id' => 12, 'nama_menu_snapshot' => 'Paket Kenyang Berdua', 'varian' => 'Pedas Sedang', 'addons' => null, 'harga_satuan' => 82000, 'qty' => 1, 'subtotal' => 82000, 'catatan' => null, 'created_at' => '2026-12-06 18:30:00'],
            ['order_id' => 2, 'menu_id' => 5, 'nama_menu_snapshot' => 'Es Kopi Susu Gula Aren', 'varian' => 'Regular (Less Sugar)', 'addons' => null, 'harga_satuan' => 22000, 'qty' => 1, 'subtotal' => 22000, 'catatan' => 'Less sugar', 'created_at' => '2026-12-06 18:30:00'],
            ['order_id' => 3, 'menu_id' => 4, 'nama_menu_snapshot' => 'Soto Betawi Daging', 'varian' => 'Pedas Sedang', 'addons' => null, 'harga_satuan' => 36000, 'qty' => 1, 'subtotal' => 36000, 'catatan' => null, 'created_at' => '2026-12-07 13:05:00'],
            ['order_id' => 3, 'menu_id' => 9, 'nama_menu_snapshot' => 'Dimsum Ayam Udang (4 pcs)', 'varian' => 'Saus Pedas Chili Oil', 'addons' => null, 'harga_satuan' => 25000, 'qty' => 1, 'subtotal' => 25000, 'catatan' => null, 'created_at' => '2026-12-07 13:05:00'],
            ['order_id' => 4, 'menu_id' => 2, 'nama_menu_snapshot' => 'Ayam Bakar Madu', 'varian' => 'Pedas', 'addons' => null, 'harga_satuan' => 34000, 'qty' => 2, 'subtotal' => 68000, 'catatan' => null, 'created_at' => '2026-12-08 19:20:00'],
            ['order_id' => 4, 'menu_id' => 8, 'nama_menu_snapshot' => 'Kentang Goreng Truffle', 'varian' => 'Original', 'addons' => null, 'harga_satuan' => 22000, 'qty' => 1, 'subtotal' => 22000, 'catatan' => null, 'created_at' => '2026-12-08 19:20:00'],
            ['order_id' => 5, 'menu_id' => 1, 'nama_menu_snapshot' => 'Nasi Goreng Spesial', 'varian' => 'Pedas', 'addons' => null, 'harga_satuan' => 28000, 'qty' => 1, 'subtotal' => 28000, 'catatan' => null, 'created_at' => '2026-12-09 11:40:00'],
            ['order_id' => 5, 'menu_id' => 5, 'nama_menu_snapshot' => 'Es Kopi Susu Gula Aren', 'varian' => 'Regular (Less Ice)', 'addons' => null, 'harga_satuan' => 22000, 'qty' => 1, 'subtotal' => 22000, 'catatan' => 'Less ice', 'created_at' => '2026-12-09 11:40:00'],
            ['order_id' => 6, 'menu_id' => 12, 'nama_menu_snapshot' => 'Paket Kenyang Berdua', 'varian' => 'Tidak Pedas', 'addons' => null, 'harga_satuan' => 82000, 'qty' => 1, 'subtotal' => 82000, 'catatan' => null, 'created_at' => '2026-12-09 12:10:00'],
        ];
        $this->db->table('order_items')->insertBatch($items);

        $vouchers = [
            ['kode' => 'HEMAT15', 'nama_promo' => 'Diskon 15% (Maks. Rp 20.000)', 'tipe' => 'percent', 'nilai' => 15, 'maks_diskon' => 20000, 'min_belanja' => 50000, 'is_active' => 1, 'berlaku_hingga' => '2027-12-31', 'created_at' => $now],
            ['kode' => 'GRATISONGKIR', 'nama_promo' => 'Potongan Ongkir Rp 10.000', 'tipe' => 'nominal', 'nilai' => 10000, 'maks_diskon' => 10000, 'min_belanja' => 40000, 'is_active' => 1, 'berlaku_hingga' => '2027-12-31', 'created_at' => $now],
            ['kode' => 'MAKANBARENG', 'nama_promo' => 'Potongan Langsung Rp 15.000', 'tipe' => 'nominal', 'nilai' => 15000, 'maks_diskon' => 15000, 'min_belanja' => 80000, 'is_active' => 1, 'berlaku_hingga' => '2027-12-31', 'created_at' => $now],
        ];
        $this->db->table('vouchers')->insertBatch($vouchers);

        $favorites = [
            ['user_id' => 3, 'menu_id' => 1, 'created_at' => $now],
            ['user_id' => 3, 'menu_id' => 5, 'created_at' => $now],
            ['user_id' => 4, 'menu_id' => 2, 'created_at' => $now],
        ];
        $this->db->table('favorites')->insertBatch($favorites);

        $reviews = [
            ['user_id' => 3, 'menu_id' => 1, 'order_id' => 1, 'rating' => 5, 'komentar' => 'Bumbu rempahnya gurih, porsi pas dan sate ayamnya empuk.', 'created_at' => '2026-12-05 13:10:00'],
            ['user_id' => 3, 'menu_id' => 6, 'order_id' => 1, 'rating' => 5, 'komentar' => 'Segar banget, buah lecinya utuh dan tidak terlalu manis.', 'created_at' => '2026-12-05 13:12:00'],
            ['user_id' => 4, 'menu_id' => 12, 'order_id' => 2, 'rating' => 5, 'komentar' => 'Paket berdua super hemat dan pengiriman cepat masih hangat.', 'created_at' => '2026-12-06 19:45:00'],
            ['user_id' => 4, 'menu_id' => 5, 'order_id' => 2, 'rating' => 4, 'komentar' => 'Kopi susunya creamy, pilihan less sugar pas di lidah.', 'created_at' => '2026-12-06 19:46:00'],
            ['user_id' => 3, 'menu_id' => 4, 'order_id' => 3, 'rating' => 5, 'komentar' => 'Kuah soto Betawinya kental dan dagingnya lembut.', 'created_at' => '2026-12-07 14:00:00'],
            ['user_id' => 4, 'menu_id' => 2, 'order_id' => 4, 'rating' => 5, 'komentar' => 'Ayam bakar madunya harum, sambal terasinya mantap.', 'created_at' => '2026-12-08 20:30:00'],
            ['user_id' => 3, 'menu_id' => 13, 'order_id' => 1, 'rating' => 5, 'komentar' => 'Sirloin steak medium-nya juicy banget, saus mushroom-nya gurih.', 'created_at' => '2026-12-09 19:00:00'],
            ['user_id' => 4, 'menu_id' => 14, 'order_id' => 2, 'rating' => 5, 'komentar' => 'Spaghetti carbonara super creamy dan smoked beef melimpah.', 'created_at' => '2026-12-09 19:30:00'],
        ];
        $this->db->table('reviews')->insertBatch($reviews);

        $today    = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $reservations = [
            [
                'kode_booking'    => 'BK-' . date('Ymd') . '-0001',
                'user_id'         => 3,
                'handled_by'      => 2,
                'nama_pemesan'    => 'Budi Santoso',
                'no_hp'           => '081234567890',
                'email'           => 'budi@foodorder.id',
                'tanggal_booking' => $today,
                'jam_booking'     => '19:00',
                'jumlah_tamu'     => 4,
                'area_tempat'     => 'indoor',
                'nomor_meja'      => 'Meja 05',
                'dp_nominal'      => 50000,
                'metode_dp'       => 'qris',
                'status_dp'       => 'lunas',
                'status_booking'  => 'dikonfirmasi',
                'catatan'         => 'Dekat jendela, makan malam keluarga.',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'kode_booking'    => 'BK-' . date('Ymd') . '-0002',
                'user_id'         => 4,
                'handled_by'      => null,
                'nama_pemesan'    => 'Siti Rahmawati',
                'no_hp'           => '081298765432',
                'email'           => 'siti@foodorder.id',
                'tanggal_booking' => $tomorrow,
                'jam_booking'     => '18:00',
                'jumlah_tamu'     => 8,
                'area_tempat'     => 'vip_room',
                'nomor_meja'      => null,
                'dp_nominal'      => 150000,
                'metode_dp'       => 'transfer',
                'status_dp'       => 'belum_bayar',
                'status_booking'  => 'menunggu',
                'catatan'         => 'Acara ulang tahun rekan kerja, mohon siapkan meja panjang.',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'kode_booking'    => 'BK-' . date('Ymd') . '-0003',
                'user_id'         => null,
                'handled_by'      => 2,
                'nama_pemesan'    => 'Dimas Pratama',
                'no_hp'           => '081377889900',
                'email'           => 'dimas@example.com',
                'tanggal_booking' => $tomorrow,
                'jam_booking'     => '12:00',
                'jumlah_tamu'     => 2,
                'area_tempat'     => 'outdoor',
                'nomor_meja'      => 'Taman 02',
                'dp_nominal'      => 50000,
                'metode_dp'       => 'ewallet',
                'status_dp'       => 'lunas',
                'status_booking'  => 'dikonfirmasi',
                'catatan'         => 'Area bebas asap rokok.',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
        ];
        $this->db->table('reservations')->insertBatch($reservations);
    }
}
