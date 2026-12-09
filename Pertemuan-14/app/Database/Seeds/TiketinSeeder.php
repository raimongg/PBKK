<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TiketinSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Seed Users (4 Peran Lengkap: Admin, Organizer, Ticket Officer, Customer)
        $users = [
            [
                'id'               => 1,
                'name'             => 'Admin Sistem TIKETIN',
                'email'            => 'admin@tiketin.id',
                'phone'            => '081100001001',
                'password_hash'    => password_hash('admin123', PASSWORD_BCRYPT),
                'role'             => 'admin',
                'organizer_name'   => null,
                'organizer_status' => 'none',
                'is_active'        => 1,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'id'               => 2,
                'name'             => 'Budi Santoso',
                'email'            => 'budi@tiketin.id',
                'phone'            => '081234567890',
                'password_hash'    => password_hash('user123', PASSWORD_BCRYPT),
                'role'             => 'customer',
                'organizer_name'   => null,
                'organizer_status' => 'none',
                'is_active'        => 1,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'id'               => 3,
                'name'             => 'Siti Rahmawati',
                'email'            => 'siti@tiketin.id',
                'phone'            => '081398765432',
                'password_hash'    => password_hash('user123', PASSWORD_BCRYPT),
                'role'             => 'customer',
                'organizer_name'   => null,
                'organizer_status' => 'none',
                'is_active'        => 1,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'id'               => 4,
                'name'             => 'Dimas Pratama',
                'email'            => 'dimas@tiketin.id',
                'phone'            => '085611223344',
                'password_hash'    => password_hash('user123', PASSWORD_BCRYPT),
                'role'             => 'customer',
                'organizer_name'   => null,
                'organizer_status' => 'none',
                'is_active'        => 1,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'id'               => 5,
                'name'             => 'Nadia Putri (Promotor)',
                'email'            => 'organizer@tiketin.id',
                'phone'            => '081288990011',
                'password_hash'    => password_hash('organizer123', PASSWORD_BCRYPT),
                'role'             => 'organizer',
                'organizer_name'   => 'Harmoni Live Entertainment',
                'organizer_status' => 'verified',
                'is_active'        => 1,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'id'               => 6,
                'name'             => 'Rizky Petugas Gerbang',
                'email'            => 'officer@tiketin.id',
                'phone'            => '081277665544',
                'password_hash'    => password_hash('officer123', PASSWORD_BCRYPT),
                'role'             => 'officer',
                'organizer_name'   => null,
                'organizer_status' => 'none',
                'is_active'        => 1,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'id'               => 7,
                'name'             => 'Fajar Nusantara Stage',
                'email'            => 'organizer2@tiketin.id',
                'phone'            => '081355443322',
                'password_hash'    => password_hash('organizer123', PASSWORD_BCRYPT),
                'role'             => 'organizer',
                'organizer_name'   => 'Nusantara Sound Festival',
                'organizer_status' => 'pending',
                'is_active'        => 1,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
        ];
        $this->db->table('users')->insertBatch($users);

        // 2. Seed 5 Jenis Tiket Versi Awal TIKETIN
        $categories = [
            [
                'id'          => 1,
                'name'        => 'Konser dan Pertunjukan',
                'slug'        => 'konser-pertunjukan',
                'description' => 'Konser musik, festival musik, teater musikal, orkestra, dan pertunjukan panggung langsung.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 2,
                'name'        => 'Seminar dan Workshop',
                'slug'        => 'seminar-workshop',
                'description' => 'Seminar nasional, konferensi profesional, dan pelatihan praktik intensif.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 3,
                'name'        => 'Kegiatan Pendidikan',
                'slug'        => 'kegiatan-pendidikan',
                'description' => 'Kuliah umum, bootcamp, simposium kampus, dan kompetisi akademik.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 4,
                'name'        => 'Festival dan Pameran',
                'slug'        => 'festival-pameran',
                'description' => 'Pameran seni, festival kuliner, expo teknologi, dan bazar kreatif.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 5,
                'name'        => 'Kegiatan Komunitas',
                'slug'        => 'kegiatan-komunitas',
                'description' => 'Meetup komunitas, fun run, gathering hobi, dan acara sosial.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];
        $this->db->table('event_categories')->insertBatch($categories);

        // 3. Seed Acara Konser dan Pertunjukan (dimiliki oleh Organizer id=5)
        $events = [
            [
                'id'           => 1,
                'category_id'  => 1,
                'organizer_id' => 5,
                'title'        => 'Nusantara Harmoni Live in Concert 2026',
                'slug'         => 'nusantara-harmoni-live-in-concert-2026',
                'sub_type'     => 'Konser Musik',
                'performers'   => 'Tulus, Raisa, Hindia, Nadin Amizah',
                'promoter'     => 'Harmoni Live Entertainment',
                'venue_name'   => 'Stadion Madya Gelora Bung Karno',
                'city'         => 'Jakarta',
                'address'      => 'Jl. Asia Afrika, Senayan, Tanah Abang, Jakarta Pusat',
                'event_date'   => '2026-12-20',
                'start_time'   => '18:30',
                'end_time'     => '23:00',
                'description'  => 'Konser megah akhir tahun yang menghadirkan musisi papan atas Indonesia dalam tata panggung 360 derajat, tata suara kelas stadion, serta aransemen live band spesial.',
                'terms'        => "1. E-Ticket (QR Code) wajib ditunjukkan saat memasuki gerbang venue.\n2. Penukaran wristband dibuka pukul 14:00 WIB.\n3. Dilarang membawa kamera profesional dan makanan/minuman dari luar.",
                'poster'       => 'assets/img/posters/concert-1.jpg',
                'banner_theme' => 'violet',
                'is_featured'  => 1,
                'status'       => 'published',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id'           => 2,
                'category_id'  => 1,
                'organizer_id' => 5,
                'title'        => 'Midnight Synth & Indie Fest Jakarta',
                'slug'         => 'midnight-synth-indie-fest-jakarta',
                'sub_type'     => 'Festival Musik',
                'performers'   => 'Efek Rumah Kaca, Reality Club, Barasuara, .Feast',
                'promoter'     => 'Harmoni Live Entertainment',
                'venue_name'   => 'JIExpo Kemayoran Gambir Expo',
                'city'         => 'Jakarta',
                'address'      => 'Jl. Benyamin Sueb, Kemayoran, Jakarta Pusat',
                'event_date'   => '2026-12-27',
                'start_time'   => '16:00',
                'end_time'     => '23:30',
                'description'  => 'Festival musik alternatif dan indie terbesar dengan 2 panggung utama, instalasi cahaya interaktif, area vinyl market, serta kolaborasi lintas band.',
                'terms'        => "1. Satu E-Ticket berlaku untuk 1 pengunjung.\n2. Open gate pukul 15:00 WIB.\n3. Scan QR Code E-Ticket langsung di gerbang masuk.",
                'poster'       => 'assets/img/posters/concert-2.jpg',
                'banner_theme' => 'rose',
                'is_featured'  => 1,
                'status'       => 'published',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id'           => 3,
                'category_id'  => 1,
                'organizer_id' => 5,
                'title'        => 'Simfoni Nusantara: Orkestra Malam Gemilang',
                'slug'         => 'simfoni-nusantara-orkestra-malam-gemilang',
                'sub_type'     => 'Orkestra & Klasik',
                'performers'   => 'Jakarta Philharmonic Orchestra feat. Isyana Sarasvati',
                'promoter'     => 'Yayasan Musik Klasik Indonesia',
                'venue_name'   => 'Aula Simfonia Jakarta',
                'city'         => 'Jakarta',
                'address'      => 'Jl. Industri Blok B14 Kav. 1, Kemayoran, Jakarta Pusat',
                'event_date'   => '2027-01-10',
                'start_time'   => '19:30',
                'end_time'     => '22:00',
                'description'  => 'Pertunjukan orkestra simfoni penuh berisi 75 musisi yang memadukan repertoar klasik dunia dengan gubahan lagu daerah Nusantara.',
                'terms'        => "1. Berpakaian rapi (smart casual / formal).\n2. Pintu auditorium ditutup tepat pukul 19:25 WIB.",
                'poster'       => 'assets/img/posters/concert-3.jpg',
                'banner_theme' => 'amber',
                'is_featured'  => 1,
                'status'       => 'published',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id'           => 4,
                'category_id'  => 1,
                'organizer_id' => 5,
                'title'        => 'Teater Musikal: Laskar Bintang di Ujung Senja',
                'slug'         => 'teater-musikal-laskar-bintang-di-ujung-senja',
                'sub_type'     => 'Teater & Musikal',
                'performers'   => 'Jakarta Musical Ensemble & Sanggar Panggung Nusantara',
                'promoter'     => 'Panggung Karya Produksi',
                'venue_name'   => 'Ciputra Artpreneur Theater',
                'city'         => 'Jakarta',
                'address'      => 'Ciputra World 1, Jl. Prof. DR. Satrio Kav. 3-5, Jakarta Selatan',
                'event_date'   => '2027-01-17',
                'start_time'   => '19:00',
                'end_time'     => '21:45',
                'description'  => 'Drama musikal orisinal dengan koreografi kontemporer, orkestra pengiring langsung, dan tata panggung sinematik.',
                'terms'        => "1. Nomor kursi sesuai kategori tiket.\n2. Dilarang merekam video selama pementasan berlangsung.",
                'poster'       => 'assets/img/posters/concert-4.jpg',
                'banner_theme' => 'cyan',
                'is_featured'  => 0,
                'status'       => 'published',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id'           => 5,
                'category_id'  => 1,
                'organizer_id' => 5,
                'title'        => 'Bandung Acoustic Night: Senandung Parahyangan',
                'slug'         => 'bandung-acoustic-night-senandung-parahyangan',
                'sub_type'     => 'Konser Musik',
                'performers'   => 'Sheila on 7, Maliq & D\'Essentials, Juicy Luicy',
                'promoter'     => 'Parahyangan Soundscape',
                'venue_name'   => 'Eldorado Dome Lembang',
                'city'         => 'Bandung',
                'address'      => 'Jl. Dr. Setiabudi No. 438, Bandung Barat',
                'event_date'   => '2027-01-24',
                'start_time'   => '18:00',
                'end_time'     => '22:30',
                'description'  => 'Malam konser akustik penuh nostalgia bersama tiga grup musik favorit lintas generasi di Eldorado Dome Lembang.',
                'terms'        => "1. Disarankan membawa jaket hangat.\n2. Validasi E-Ticket menggunakan QR Code di loket masuk.",
                'poster'       => 'assets/img/posters/concert-5.jpg',
                'banner_theme' => 'emerald',
                'is_featured'  => 0,
                'status'       => 'published',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'id'           => 6,
                'category_id'  => 1,
                'organizer_id' => 5,
                'title'        => 'Tawa Panggung Spesial: Stand-Up Concert Tour',
                'slug'         => 'tawa-panggung-spesial-stand-up-concert-tour',
                'sub_type'     => 'Stand-Up & Pertunjukan',
                'performers'   => 'Raditya Dika, Pandji Pragiwaksono, Arie Kriting',
                'promoter'     => 'Komika Raya Live',
                'venue_name'   => 'Balai Sarbini Jakarta',
                'city'         => 'Jakarta',
                'address'      => 'Jl. Jend. Sudirman Kav. 50, Semanggi, Jakarta Selatan',
                'event_date'   => '2027-02-06',
                'start_time'   => '19:30',
                'end_time'     => '22:00',
                'description'  => 'Pertunjukan stand-up comedy spesial satu malam dengan segmen musik komedi langsung di panggung ikonik Balai Sarbini.',
                'terms'        => "1. Usia minimal penonton 17 tahun.\n2. Tunjukkan QR Code E-Ticket kepada Ticket Officer saat masuk.",
                'poster'       => 'assets/img/posters/concert-6.jpg',
                'banner_theme' => 'indigo',
                'is_featured'  => 0,
                'status'       => 'published',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];
        $this->db->table('events')->insertBatch($events);

        // 4. Seed Kategori Tiket
        $ticketTypes = [
            ['id' => 1, 'event_id' => 1, 'name' => 'VVIP Soundcheck', 'description' => 'Baris terdepan duduk bernomor, akses soundcheck, lanyard eksklusif.', 'gate_info' => 'Gate VVIP Utara', 'price' => 1850000, 'quota' => 120, 'sold' => 42, 'max_per_order' => 4, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'event_id' => 1, 'name' => 'VIP Seated', 'description' => 'Kursi tribun VIP dengan pandangan panggung utama tanpa halangan.', 'gate_info' => 'Gate VIP Timur', 'price' => 1150000, 'quota' => 300, 'sold' => 118, 'max_per_order' => 5, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'event_id' => 1, 'name' => 'Festival Standing (Regular)', 'description' => 'Area berdiri tepat di depan panggung utama.', 'gate_info' => 'Gate A - Festival', 'price' => 650000, 'quota' => 800, 'sold' => 345, 'max_per_order' => 6, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'event_id' => 1, 'name' => 'Early Bird Tribune', 'description' => 'Area duduk tribun melingkar harga spesial.', 'gate_info' => 'Gate B - Tribune', 'price' => 375000, 'quota' => 1000, 'sold' => 410, 'max_per_order' => 6, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 5, 'event_id' => 2, 'name' => 'VIP Lounge Pass', 'description' => 'Akses VIP deck berpandangan ke 2 stage + merchandise resmi.', 'gate_info' => 'Gate VIP Gambir', 'price' => 750000, 'quota' => 200, 'sold' => 74, 'max_per_order' => 4, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'event_id' => 2, 'name' => 'Regular Festival', 'description' => 'Akses penuh seluruh panggung festival dan vinyl market.', 'gate_info' => 'Gate Utama 1', 'price' => 320000, 'quota' => 1200, 'sold' => 520, 'max_per_order' => 6, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'event_id' => 2, 'name' => 'Early Bird Standing', 'description' => 'Harga hemat terbatas akses penuh area festival.', 'gate_info' => 'Gate Utama 2', 'price' => 225000, 'quota' => 300, 'sold' => 295, 'max_per_order' => 4, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 8, 'event_id' => 3, 'name' => 'Diamond Orchestra Box', 'description' => 'Zona akustik terbaik + buku program eksklusif.', 'gate_info' => 'Lobby Utama - Box A', 'price' => 1450000, 'quota' => 80, 'sold' => 38, 'max_per_order' => 4, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'event_id' => 3, 'name' => 'Gold Auditorium', 'description' => 'Kursi tengah lantai 1 kejernihan suara optimal.', 'gate_info' => 'Pintu Timur Lt. 1', 'price' => 850000, 'quota' => 250, 'sold' => 102, 'max_per_order' => 5, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 10, 'event_id' => 3, 'name' => 'Silver Balcony', 'description' => 'Kursi balkon atas dengan panorama penuh orkestra.', 'gate_info' => 'Pintu Balkon Lt. 2', 'price' => 450000, 'quota' => 300, 'sold' => 115, 'max_per_order' => 6, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 11, 'event_id' => 4, 'name' => 'Platinum Row', 'description' => 'Baris depan zona tengah teater + foto bersama pemeran.', 'gate_info' => 'Theater Door A', 'price' => 950000, 'quota' => 100, 'sold' => 41, 'max_per_order' => 4, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 12, 'event_id' => 4, 'name' => 'Gold Dress Circle', 'description' => 'Kursi tengah bertingkat ideal untuk koreografi.', 'gate_info' => 'Theater Door B', 'price' => 575000, 'quota' => 260, 'sold' => 120, 'max_per_order' => 5, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 13, 'event_id' => 4, 'name' => 'Silver Regular', 'description' => 'Kursi teater reguler audio merata.', 'gate_info' => 'Theater Door C', 'price' => 325000, 'quota' => 350, 'sold' => 140, 'max_per_order' => 6, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 14, 'event_id' => 5, 'name' => 'VIP Dome Seated', 'description' => 'Tempat duduk dekat panggung akustik + minuman hangat.', 'gate_info' => 'Gate VIP Dome', 'price' => 780000, 'quota' => 220, 'sold' => 95, 'max_per_order' => 4, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 15, 'event_id' => 5, 'name' => 'Festival Standing', 'description' => 'Area berdiri di tengah dome dekat panggung.', 'gate_info' => 'Gate Festival Barat', 'price' => 420000, 'quota' => 600, 'sold' => 260, 'max_per_order' => 6, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 16, 'event_id' => 5, 'name' => 'Tribune Santai', 'description' => 'Kursi tribun melingkar santai.', 'gate_info' => 'Gate Tribune Selatan', 'price' => 260000, 'quota' => 500, 'sold' => 190, 'max_per_order' => 6, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],

            ['id' => 17, 'event_id' => 6, 'name' => 'VIP Baris Depan', 'description' => 'Duduk paling depan dekat panggung komika.', 'gate_info' => 'Pintu Utama VIP', 'price' => 550000, 'quota' => 120, 'sold' => 68, 'max_per_order' => 4, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 18, 'event_id' => 6, 'name' => 'Regular Lantai 1', 'description' => 'Area duduk nyaman lantai utama Balai Sarbini.', 'gate_info' => 'Pintu Timur Lt. 1', 'price' => 300000, 'quota' => 400, 'sold' => 210, 'max_per_order' => 6, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 19, 'event_id' => 6, 'name' => 'Early Bird Balkon', 'description' => 'Kursi balkon dengan layar LED besar.', 'gate_info' => 'Pintu Balkon Lt. 2', 'price' => 185000, 'quota' => 350, 'sold' => 155, 'max_per_order' => 6, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('ticket_types')->insertBatch($ticketTypes);

        // 5. Seed Contoh Transaksi, Pembayaran, E-Ticket, Email Logs, dan System Settings
        $orders = [
            [
                'id' => 1, 'order_code' => 'TKT-20261201-8A4F', 'user_id' => 2, 'event_id' => 1,
                'buyer_name' => 'Budi Santoso', 'buyer_email' => 'budi@tiketin.id', 'buyer_phone' => '081234567890',
                'subtotal' => 1300000, 'service_fee' => 20000, 'total_amount' => 1320000,
                'status' => 'paid', 'expires_at' => '2026-12-01 23:59:59', 'paid_at' => '2026-12-01 14:22:10',
                'notes' => 'Pembelian 2 tiket Festival Standing',
                'created_at' => '2026-12-01 14:15:00', 'updated_at' => '2026-12-01 14:22:10',
            ],
            [
                'id' => 2, 'order_code' => 'TKT-20261201-5C9D', 'user_id' => 3, 'event_id' => 3,
                'buyer_name' => 'Siti Rahmawati', 'buyer_email' => 'siti@tiketin.id', 'buyer_phone' => '081398765432',
                'subtotal' => 1700000, 'service_fee' => 20000, 'total_amount' => 1720000,
                'status' => 'paid', 'expires_at' => '2026-12-01 23:59:59', 'paid_at' => '2026-12-01 18:10:00',
                'notes' => 'Orkestra Simfoni Nusantara',
                'created_at' => '2026-12-01 18:02:00', 'updated_at' => '2026-12-01 18:10:00',
            ],
            [
                'id' => 3, 'order_code' => 'TKT-20261202-3E7B', 'user_id' => 4, 'event_id' => 2,
                'buyer_name' => 'Dimas Pratama', 'buyer_email' => 'dimas@tiketin.id', 'buyer_phone' => '085611223344',
                'subtotal' => 750000, 'service_fee' => 10000, 'total_amount' => 760000,
                'status' => 'waiting_verification', 'expires_at' => '2026-12-03 12:00:00', 'paid_at' => null,
                'notes' => 'Transfer Bank manual, menunggu konfirmasi',
                'created_at' => '2026-12-02 09:30:00', 'updated_at' => '2026-12-02 09:42:00',
            ],
        ];
        $this->db->table('orders')->insertBatch($orders);

        $orderItems = [
            ['id' => 1, 'order_id' => 1, 'ticket_type_id' => 3, 'ticket_name' => 'Festival Standing (Regular)', 'unit_price' => 650000, 'quantity' => 2, 'subtotal' => 1300000, 'created_at' => '2026-12-01 14:15:00', 'updated_at' => '2026-12-01 14:15:00'],
            ['id' => 2, 'order_id' => 2, 'ticket_type_id' => 9, 'ticket_name' => 'Gold Auditorium', 'unit_price' => 850000, 'quantity' => 2, 'subtotal' => 1700000, 'created_at' => '2026-12-01 18:02:00', 'updated_at' => '2026-12-01 18:02:00'],
            ['id' => 3, 'order_id' => 3, 'ticket_type_id' => 5, 'ticket_name' => 'VIP Lounge Pass', 'unit_price' => 750000, 'quantity' => 1, 'subtotal' => 750000, 'created_at' => '2026-12-02 09:30:00', 'updated_at' => '2026-12-02 09:30:00'],
        ];
        $this->db->table('order_items')->insertBatch($orderItems);

        $payments = [
            [
                'id' => 1, 'order_id' => 1, 'payment_code' => 'PAY-20261201-0001',
                'method' => 'va_bca', 'account_number' => '8801081234567890', 'gateway_ref' => 'GW-VA-20261201-991',
                'webhook_payload' => json_encode(['event' => 'payment.settled', 'channel' => 'VA_BCA', 'status' => 'PAID']),
                'amount' => 1320000, 'status' => 'verified', 'proof_file' => null, 'paid_at' => '2026-12-01 14:20:00',
                'verified_by' => null, 'verified_at' => '2026-12-01 14:22:10',
                'admin_note' => 'Terverifikasi otomatis via Webhook Payment Gateway',
                'created_at' => '2026-12-01 14:15:00', 'updated_at' => '2026-12-01 14:22:10',
            ],
            [
                'id' => 2, 'order_id' => 2, 'payment_code' => 'PAY-20261201-0002',
                'method' => 'qris', 'account_number' => 'QRIS-TIKETIN-002', 'gateway_ref' => 'GW-QRIS-20261201-842',
                'webhook_payload' => json_encode(['event' => 'payment.settled', 'channel' => 'QRIS', 'status' => 'PAID']),
                'amount' => 1720000, 'status' => 'verified', 'proof_file' => null, 'paid_at' => '2026-12-01 18:09:00',
                'verified_by' => null, 'verified_at' => '2026-12-01 18:10:00',
                'admin_note' => 'Terverifikasi otomatis via Webhook QRIS',
                'created_at' => '2026-12-01 18:02:00', 'updated_at' => '2026-12-01 18:10:00',
            ],
            [
                'id' => 3, 'order_id' => 3, 'payment_code' => 'PAY-20261202-0003',
                'method' => 'bank_transfer', 'account_number' => 'BCA 123-456-7890 a.n. PT TIKETIN Indonesia', 'gateway_ref' => null,
                'webhook_payload' => null,
                'amount' => 760000, 'status' => 'waiting_verification', 'proof_file' => null, 'paid_at' => '2026-12-02 09:42:00',
                'verified_by' => null, 'verified_at' => null, 'admin_note' => null,
                'created_at' => '2026-12-02 09:30:00', 'updated_at' => '2026-12-02 09:42:00',
            ],
        ];
        $this->db->table('payments')->insertBatch($payments);

        $etickets = [
            [
                'id' => 1, 'order_id' => 1, 'order_item_id' => 1, 'event_id' => 1, 'ticket_type_id' => 3, 'user_id' => 2,
                'ticket_code' => 'ETK-NH26-A104F9', 'holder_name' => 'Budi Santoso', 'holder_email' => 'budi@tiketin.id',
                'gate_info' => 'Gate A - Festival', 'status' => 'valid', 'checked_in_at' => null, 'checked_in_by' => null,
                'created_at' => '2026-12-01 14:22:10', 'updated_at' => '2026-12-01 14:22:10',
            ],
            [
                'id' => 2, 'order_id' => 1, 'order_item_id' => 1, 'event_id' => 1, 'ticket_type_id' => 3, 'user_id' => 2,
                'ticket_code' => 'ETK-NH26-B208C3', 'holder_name' => 'Budi Santoso', 'holder_email' => 'budi@tiketin.id',
                'gate_info' => 'Gate A - Festival', 'status' => 'valid', 'checked_in_at' => null, 'checked_in_by' => null,
                'created_at' => '2026-12-01 14:22:10', 'updated_at' => '2026-12-01 14:22:10',
            ],
            [
                'id' => 3, 'order_id' => 2, 'order_item_id' => 2, 'event_id' => 3, 'ticket_type_id' => 9, 'user_id' => 3,
                'ticket_code' => 'ETK-SN27-C912D4', 'holder_name' => 'Siti Rahmawati', 'holder_email' => 'siti@tiketin.id',
                'gate_info' => 'Pintu Timur Lt. 1', 'status' => 'used', 'checked_in_at' => '2026-12-02 10:05:00', 'checked_in_by' => 6,
                'created_at' => '2026-12-01 18:10:00', 'updated_at' => '2026-12-02 10:05:00',
            ],
            [
                'id' => 4, 'order_id' => 2, 'order_item_id' => 2, 'event_id' => 3, 'ticket_type_id' => 9, 'user_id' => 3,
                'ticket_code' => 'ETK-SN27-D447E8', 'holder_name' => 'Siti Rahmawati', 'holder_email' => 'siti@tiketin.id',
                'gate_info' => 'Pintu Timur Lt. 1', 'status' => 'valid', 'checked_in_at' => null, 'checked_in_by' => null,
                'created_at' => '2026-12-01 18:10:00', 'updated_at' => '2026-12-01 18:10:00',
            ],
        ];
        $this->db->table('etickets')->insertBatch($etickets);

        // 6. Seed Sample Email Logs (Notifikasi E-Ticket)
        $this->db->table('email_logs')->insertBatch([
            [
                'user_id'         => 2,
                'order_id'        => 1,
                'recipient_email' => 'budi@tiketin.id',
                'subject'         => '[TIKETIN] E-Ticket Anda Siap Digunakan | Nusantara Harmoni Live in Concert 2026',
                'body'            => "Halo Budi Santoso,\n\nPembayaran pesanan TKT-20261201-8A4F telah terverifikasi via Payment Gateway.\nKode E-Ticket Anda:\n- ETK-NH26-A104F9 (Festival Standing - Gate A)\n- ETK-NH26-B208C3 (Festival Standing - Gate A)\n\nTunjukkan QR Code di aplikasi TIKETIN kepada Ticket Officer saat masuk venue.",
                'type'            => 'eticket',
                'status'          => 'sent',
                'created_at'      => '2026-12-01 14:22:11',
                'updated_at'      => '2026-12-01 14:22:11',
            ],
        ]);

        // 7. Seed System Settings (Pengaturan Sistem Admin)
        $this->db->table('system_settings')->insertBatch([
            ['setting_key' => 'app_name', 'setting_value' => 'TIKETIN', 'description' => 'Nama platform pemesanan tiket', 'updated_at' => $now],
            ['setting_key' => 'service_fee_per_ticket', 'setting_value' => '10000', 'description' => 'Biaya layanan per tiket (Rp)', 'updated_at' => $now],
            ['setting_key' => 'service_fee_max', 'setting_value' => '25000', 'description' => 'Batas maksimal biaya layanan per transaksi (Rp)', 'updated_at' => $now],
            ['setting_key' => 'payment_gateway_mode', 'setting_value' => 'sandbox', 'description' => 'Mode integrasi Payment Gateway (sandbox / production)', 'updated_at' => $now],
            ['setting_key' => 'webhook_secret', 'setting_value' => 'TIKETIN-WH-SECRET-2026', 'description' => 'Secret key validasi webhook callback Payment Gateway', 'updated_at' => $now],
            ['setting_key' => 'email_sender', 'setting_value' => 'noreply@tiketin.id', 'description' => 'Alamat email pengirim notifikasi E-Ticket & Transaksi', 'updated_at' => $now],
        ]);
    }
}
