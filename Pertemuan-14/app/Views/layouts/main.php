<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc(str_replace('-', '|', $title ?? 'TIKETIN | Konser & Pertunjukan')) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/fonts.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/tiketin.css') ?>">
</head>
<body>
    <header class="navbar no-print">
        <div class="container navbar-inner">
            <a href="<?= base_url('/') ?>" class="brand">
                <span class="brand-mark" aria-hidden="true">TK</span>
                <span>TIKETIN</span>
            </a>

            <nav class="nav-links" aria-label="Navigasi Utama">
                <a href="<?= base_url('/') ?>" class="<?= uri_string() === '' ? 'active' : '' ?>">Beranda</a>
                <a href="<?= base_url('/konser') ?>" class="<?= str_starts_with(uri_string(), 'konser') ? 'active' : '' ?>">Jadwal Konser</a>
                <?php if (session()->get('isLoggedIn')): ?>
                    <a href="<?= base_url('/pesanan') ?>" class="<?= str_starts_with(uri_string(), 'pesanan') || str_starts_with(uri_string(), 'eticket') ? 'active' : '' ?>">Tiket Saya</a>
                <?php endif; ?>
                <?php if (session()->get('user_role') === 'organizer'): ?>
                    <a href="<?= base_url('/organizer') ?>">Portal Organizer</a>
                <?php elseif (session()->get('user_role') === 'officer'): ?>
                    <a href="<?= base_url('/officer') ?>">Portal Officer</a>
                <?php elseif (session()->get('user_role') === 'admin'): ?>
                    <a href="<?= base_url('/admin') ?>">Dashboard Admin</a>
                <?php endif; ?>
            </nav>

            <div class="nav-actions">
                <?php if (session()->get('isLoggedIn')): ?>
                    <?php $rm = role_meta((string) session()->get('user_role')); ?>
                    <span style="font-size:0.84rem; color:var(--text-secondary);">
                        <strong><?= esc(session()->get('user_name')) ?></strong>
                        <span class="badge <?= $rm['class'] ?>" style="margin-left:6px;"><?= esc($rm['label']) ?></span>
                    </span>
                    <a href="<?= base_url('/logout') ?>" class="btn btn-sm btn-outline-subtle">Keluar</a>
                <?php else: ?>
                    <a href="<?= base_url('/login') ?>" class="btn btn-sm btn-outline-subtle">Masuk</a>
                    <a href="<?= base_url('/register') ?>" class="btn btn-sm btn-primary">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="container" style="padding-top:18px;">
                <div class="alert alert-success" role="status"><?= esc(session()->getFlashdata('success')) ?></div>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="container" style="padding-top:18px;">
                <div class="alert alert-danger" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="container" style="padding-top:18px;">
                <div class="alert alert-danger" role="alert">
                    <ul style="margin:0; padding-left:18px;">
                        <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>

    <footer class="footer no-print">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <a href="<?= base_url('/') ?>" class="brand" style="margin-bottom:12px;">
                        <span class="brand-mark" aria-hidden="true">TK</span>
                        <span>TIKETIN</span>
                    </a>
                    <p style="font-size:0.88rem; max-width:38ch; margin:0; color:var(--text-muted);">
                        Platform pemesanan tiket konser dan pertunjukan berbasis CodeIgniter 4 dan MySQL, dari pemilihan kursi hingga validasi QR di gerbang venue.
                    </p>
                </div>
                <div>
                    <h4>Akses Peran</h4>
                    <ul>
                        <li><a href="<?= base_url('/konser') ?>">Katalog Konser &amp; Pertunjukan</a></li>
                        <li><a href="<?= base_url('/pesanan') ?>">Pesanan &amp; E-Ticket Customer</a></li>
                        <li><a href="<?= base_url('/organizer') ?>">Portal Event Organizer</a></li>
                        <li><a href="<?= base_url('/officer') ?>">Portal Ticket Officer</a></li>
                        <li><a href="<?= base_url('/admin') ?>">Dashboard Admin Sistem</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Jenis Tiket TIKETIN</h4>
                    <ul>
                        <li><a href="<?= base_url('/konser') ?>" style="color:var(--text-main); font-weight:700;">Konser dan Pertunjukan (Aktif)</a></li>
                        <li>Seminar dan Workshop</li>
                        <li>Kegiatan Pendidikan</li>
                        <li>Festival dan Pameran</li>
                        <li>Kegiatan Komunitas</li>
                    </ul>
                </div>
            </div>
            <div style="padding-top:20px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px; font-size:0.8rem; font-family:var(--font-mono);">
                <span>&copy; <?= date('Y') ?> TIKETIN Indonesia</span>
                <span>CodeIgniter 4 / MySQL / QR E-Ticket</span>
            </div>
        </div>
    </footer>

    <script src="<?= base_url('assets/js/motion.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
