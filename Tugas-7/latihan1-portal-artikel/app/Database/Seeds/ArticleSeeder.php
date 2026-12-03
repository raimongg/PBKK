<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run()
    {
        $admin = $this->db->table('users')->where('email', 'admin@portal.test')->get()->getRowArray();
        $user  = $this->db->table('users')->where('email', 'user@portal.test')->get()->getRowArray();

        $categoriesRaw = $this->db->table('categories')->get()->getResultArray();
        $categories    = [];
        foreach ($categoriesRaw as $cat) {
            $categories[$cat['slug']] = (int) $cat['id'];
        }

        $adminId = (int) ($admin['id'] ?? 1);
        $userId  = (int) ($user['id'] ?? 2);

        $articles = [
            [
                'category_id' => $categories['teknologi'] ?? 1,
                'user_id'     => $adminId,
                'title'       => 'Laboratorium Riset AI Kampus Luncurkan Klaster GPU untuk Skripsi Mahasiswa',
                'slug'        => 'laboratorium-riset-ai-kampus-luncurkan-klaster-gpu-untuk-skripsi-mahasiswa',
                'summary'     => 'Fakultas Teknik Informatika meresmikan fasilitas klaster komputasi berbasis GPU yang dapat dimanfaatkan mahasiswa tingkat akhir untuk eksperimen deep learning dan computer vision.',
                'content'     => "Fakultas Teknik Informatika secara resmi meluncurkan klaster GPU baru di Laboratorium Kecerdasan Buatan Gedung Riset Lantai 3. Fasilitas ini dirancang untuk mempercepat proses pelatihan model pembelajaran mesin bagi dosen dan mahasiswa tingkat akhir.\n\nKepala Laboratorium menjelaskan bahwa mahasiswa dapat mengajukan kuota komputasi melalui portal layanan laboratorium dengan melampirkan proposal tugas akhir atau proyek riset mata kuliah. Setiap tim memperoleh alokasi ruang penyimpanan aman dan lingkungan container terisolasi.\n\nDengan hadirnya infrastruktur komputasi mandiri ini, diharapkan kualitas publikasi ilmiah dan inovasi berbasis kecerdasan buatan dari sivitas akademika semakin meningkat serta mampu bersaing di tingkat internasional.",
                'thumbnail'   => 'sample-1.png',
                'status'      => 'published',
                'created_at'  => date('Y-m-d H:i:s', strtotime('-7 days')),
                'updated_at'  => date('Y-m-d H:i:s', strtotime('-7 days')),
            ],
            [
                'category_id' => $categories['akademik'] ?? 2,
                'user_id'     => $adminId,
                'title'       => 'Pembukaan Pendaftaran Beasiswa Prestasi Akademik Semester Genap 2026',
                'slug'        => 'pembukaan-pendaftaran-beasiswa-prestasi-akademik-semester-genap-2026',
                'summary'     => 'Direktorat Kemahasiswaan dan Akademik membuka pendaftaran program Beasiswa Prestasi bagi mahasiswa aktif minimal semester 3 dengan IPK kumulatif minimal 3,50.',
                'content'     => "Direktorat Kemahasiswaan dan Akademik resmi mengumumkan dibukanya pendaftaran Beasiswa Prestasi Akademik untuk periode Semester Genap 2026. Program ini mencakup bantuan biaya UKT serta tunjangan buku dan riset.\n\nPersyaratan utama pendaftar meliputi status mahasiswa aktif program sarjana minimal semester tiga, transkrip nilai terakhir dengan IPK minimal 3,50, surat rekomendasi dari dosen wali, serta esai rencana kontribusi di lingkungan kampus.\n\nSeluruh berkas diunggah secara daring melalui sistem informasi akademik paling lambat tanggal 25 bulan ini. Seleksi administrasi dan wawancara dijadwalkan berlangsung pada pekan pertama bulan depan.",
                'thumbnail'   => 'sample-2.png',
                'status'      => 'published',
                'created_at'  => date('Y-m-d H:i:s', strtotime('-6 days')),
                'updated_at'  => date('Y-m-d H:i:s', strtotime('-6 days')),
            ],
            [
                'category_id' => $categories['kemahasiswaan'] ?? 3,
                'user_id'     => $userId,
                'title'       => 'Tim Robotika Kampus Raih Juara Umum pada Kontes Robot Nasional 2026',
                'slug'        => 'tim-robotika-kampus-raih-juara-umum-pada-kontes-robot-nasional-2026',
                'summary'     => 'Setelah berlatih intensif selama enam bulan, delegasi UKM Robotika berhasil menyabet medali emas kategori robot otonom dan membawa pulang piala bergilir nasional.',
                'content'     => "Kabar membanggakan datang dari arena Kontes Robot Nasional 2026. Tim Robotika Kampus sukses meraih gelar Juara Umum setelah tampil dominan di babak final kategori robot pemadam api otonom dan robot sepak bola beroda.\n\nKetua tim menyampaikan bahwa keberhasilan ini tidak lepas dari kolaborasi lintas jurusan antara mahasiswa Informatika, Teknik Elektro, dan Teknik Mesin. Algoritma navigasi berbasis sensor LiDAR yang dikembangkan sendiri terbukti stabil di lintasan rintangan kompleks.\n\nRektor memberikan apresiasi tinggi atas dedikasi para mahasiswa dan pembimbing serta berjanji terus mendukung pengembangan ekosistem inovasi di seluruh Unit Kegiatan Mahasiswa.",
                'thumbnail'   => 'sample-3.png',
                'status'      => 'published',
                'created_at'  => date('Y-m-d H:i:s', strtotime('-5 days')),
                'updated_at'  => date('Y-m-d H:i:s', strtotime('-5 days')),
            ],
            [
                'category_id' => $categories['tutorial-ci4'] ?? 4,
                'user_id'     => $adminId,
                'title'       => 'Memahami Arsitektur MVC dan Routing di CodeIgniter 4 untuk Pemula',
                'slug'        => 'memahami-arsitektur-mvc-dan-routing-di-codeigniter-4-untuk-pemula',
                'summary'     => 'Pelajari bagaimana CodeIgniter 4 memisahkan logika bisnis di Model, alur kendali di Controller, dan antarmuka di View agar kode aplikasi web lebih rapi dan mudah dirawat.',
                'content'     => "CodeIgniter 4 hadir dengan arsitektur Model-View-Controller (MVC) modern yang memanfaatkan namespace PHP 8 dan PSR-4 autoloading. Pemisahan tanggung jawab ini membuat pengembangan aplikasi skala kecil maupun besar jauh lebih terstruktur.\n\nPada berkas app/Config/Routes.php, pengembang dapat mendefinisikan rute secara eksplisit lengkap dengan parameter dinamis seperti (:num) maupun pengelompokan rute menggunakan \$routes->group() untuk memisahkan area publik, admin, dan pengguna.\n\nDengan menggabungkan route group dan filter autentikasi, keamanan endpoint dapat dikelola secara terpusat tanpa perlu menulis pemeriksaan sesi berulang kali di setiap method controller.",
                'thumbnail'   => 'sample-4.png',
                'status'      => 'published',
                'created_at'  => date('Y-m-d H:i:s', strtotime('-4 days')),
                'updated_at'  => date('Y-m-d H:i:s', strtotime('-4 days')),
            ],
            [
                'category_id' => $categories['tutorial-ci4'] ?? 4,
                'user_id'     => $userId,
                'title'       => 'Implementasi Auth Filter, CSRF Protection, dan Upload Gambar Aman di CI4',
                'slug'        => 'implementasi-auth-filter-csrf-protection-dan-upload-gambar-aman-di-ci4',
                'summary'     => 'Langkah demi langkah mengamankan aplikasi CodeIgniter 4 menggunakan Filter berbasis role, proteksi token CSRF global, dan validasi file upload gambar.',
                'content'     => "Keamanan merupakan aspek krusial dalam pengembangan aplikasi web berbasis kerangka kerja. Di CodeIgniter 4, fitur Filters memungkinkan kita mencegat permintaan HTTP sebelum mencapai controller untuk memverifikasi status login dan peran pengguna.\n\nSelain autentikasi, mengaktifkan filter csrf secara global pada app/Config/Filters.php melindungi seluruh form POST dari serangan Cross-Site Request Forgery. Cukup sertakan fungsi csrf_field() di dalam setiap tag form HTML.\n\nUntuk fitur unggah berkas seperti thumbnail artikel atau foto profil, selalu gunakan aturan validasi is_image, max_size, dan mime_in serta simpan nama berkas secara acak dengan getRandomName() agar aman dari eksekusi skrip berbahaya.",
                'thumbnail'   => 'sample-4.png',
                'status'      => 'published',
                'created_at'  => date('Y-m-d H:i:s', strtotime('-3 days')),
                'updated_at'  => date('Y-m-d H:i:s', strtotime('-3 days')),
            ],
            [
                'category_id' => $categories['teknologi'] ?? 1,
                'user_id'     => $userId,
                'title'       => 'Workshop Cloud Computing & DevOps: Deploy Aplikasi Web Mahasiswa ke VPS',
                'slug'        => 'workshop-cloud-computing-devops-deploy-aplikasi-web-mahasiswa-ke-vps',
                'summary'     => 'Himpunan Mahasiswa Informatika menyelenggarakan workshop praktik langsung konfigurasi Nginx, PHP-FPM, dan CI/CD pipeline menggunakan GitHub Actions.',
                'content'     => "Lebih dari 120 mahasiswa mengikuti Workshop Cloud Computing dan DevOps yang diselenggarakan di Auditorium Pascasarjana akhir pekan lalu. Narasumber dari industri berbagi pengalaman mengenai praktik terbaik deployment aplikasi PHP modern.\n\nPeserta diajak langsung mengonfigurasi server Linux, memasang sertifikat SSL otomatis, mengelola variabel lingkungan produksi pada berkas .env, serta menyiapkan otomasi deployment setiap kali ada pembaruan pada branch utama repositori Git.\n\nKegiatan ini bertujuan menjembatani kesenjangan antara proyek tugas kuliah di localhost dengan standar operasional perangkat lunak di dunia kerja nyata.",
                'thumbnail'   => 'sample-1.png',
                'status'      => 'published',
                'created_at'  => date('Y-m-d H:i:s', strtotime('-2 days')),
                'updated_at'  => date('Y-m-d H:i:s', strtotime('-2 days')),
            ],
            [
                'category_id' => $categories['akademik'] ?? 2,
                'user_id'     => $adminId,
                'title'       => 'Panduan Penyusunan Proposal PKM 2026: Tips Lolos Pendanaan Nasional',
                'slug'        => 'panduan-penyusunan-proposal-pkm-2026-tips-lolos-pendanaan-nasional',
                'summary'     => 'Simak jadwal klinik proposal Program Kreativitas Mahasiswa (PKM) bersama dosen reviewer nasional untuk meningkatkan peluang lolos hingga PIMNAS.',
                'content'     => "Program Kreativitas Mahasiswa (PKM) kembali digelar sebagai wadah pengembangan ide kreatif, inovatif, dan solutif bagi mahasiswa di seluruh Indonesia. Kampus menyiapkan rangkaian klinik proposal intensif sepanjang bulan ini.\n\nPara dosen reviewer menekankan pentingnya ketajaman perumusan masalah, kebaruan metode, kesesuaian format administratif, serta kelayakan luaran yang terukur. Tim disarankan terdiri dari kolaborasi lintas angkatan dan lintas disiplin ilmu.\n\nMahasiswa yang berminat mengikuti sesi pendampingan dapat mendaftarkan judul gagasannya melalui koordinator PKM di masing-masing fakultas.",
                'thumbnail'   => 'sample-2.png',
                'status'      => 'published',
                'created_at'  => date('Y-m-d H:i:s', strtotime('-1 days')),
                'updated_at'  => date('Y-m-d H:i:s', strtotime('-1 days')),
            ],
            [
                'category_id' => $categories['kemahasiswaan'] ?? 3,
                'user_id'     => $userId,
                'title'       => 'Campus Tech Expo & Career Fair 2026 Hadirkan 40 Perusahaan Mitra',
                'slug'        => 'campus-tech-expo-career-fair-2026-hadirkan-40-perusahaan-mitra',
                'summary'     => 'Pameran karya proyek mahasiswa PBKK dan bursa magang serta lowongan kerja teknologi akan digelar selama dua hari di Gedung Graha Kampus.',
                'content'     => "Gedung Graha Kampus akan segera menjadi tuan rumah Campus Tech Expo & Career Fair 2026. Acara tahunan ini memadukan pameran prototipe aplikasi karya mahasiswa dengan bursa karier serta kesempatan magang bersertifikat.\n\nSebanyak 40 perusahaan teknologi, startup digital, dan perbankan nasional telah mengonfirmasi kehadirannya untuk membuka sesi rekrutmen langsung, review CV, serta diskusi panel mengenai tren keterampilan rekayasa perangkat lunak.\n\nAcara ini terbuka gratis bagi seluruh mahasiswa dan alumni. Peserta cukup membawa kartu tanda mahasiswa atau melakukan registrasi daring sebelum hari pelaksanaan.",
                'thumbnail'   => 'sample-3.png',
                'status'      => 'published',
                'created_at'  => date('Y-m-d H:i:s', strtotime('-6 hours')),
                'updated_at'  => date('Y-m-d H:i:s', strtotime('-6 hours')),
            ],
        ];

        $builder = $this->db->table('articles');

        foreach ($articles as $article) {
            $exists = $builder->where('slug', $article['slug'])->countAllResults();
            if ($exists === 0) {
                $builder->insert($article);
            }
        }
    }
}
