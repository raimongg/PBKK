<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc(str_replace('-', '|', $title ?? 'Dashboard Admin | TIKETIN')) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/fonts.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/tiketin.css') ?>">
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar no-print">
        <a href="<?= base_url('/admin') ?>" class="brand">
            <span class="brand-mark" aria-hidden="true">TK</span>
            <span>TIKETIN <small style="display:block; font-family:var(--font-mono); font-size:0.62rem; color:#a1a1aa; font-weight:500;">ADMIN SISTEM</small></span>
        </a>

        <nav class="admin-nav" aria-label="Menu Admin">
            <div class="admin-nav-section">Monitoring Sistem</div>
            <a href="<?= base_url('/admin') ?>" class="<?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>">Dashboard Utama</a>
            <a href="<?= base_url('/admin/acara') ?>" class="<?= ($activeMenu ?? '') === 'events' ? 'active' : '' ?>">Monitoring Event</a>
            <a href="<?= base_url('/admin/tiket') ?>" class="<?= ($activeMenu ?? '') === 'tickets' ? 'active' : '' ?>">Kategori &amp; Kuota Tiket</a>

            <div class="admin-nav-section">Pengguna &amp; Organizer</div>
            <a href="<?= base_url('/admin/pengguna') ?>" class="<?= ($activeMenu ?? '') === 'users' ? 'active' : '' ?>">Pengguna &amp; Peran</a>
            <a href="<?= base_url('/admin/organizer') ?>" class="<?= ($activeMenu ?? '') === 'organizers' ? 'active' : '' ?>">Verifikasi Organizer</a>

            <div class="admin-nav-section">Transaksi &amp; Validasi</div>
            <a href="<?= base_url('/admin/transaksi') ?>" class="<?= ($activeMenu ?? '') === 'orders' ? 'active' : '' ?>">Transaksi &amp; Refund</a>
            <a href="<?= base_url('/admin/pembayaran') ?>" class="<?= ($activeMenu ?? '') === 'payments' ? 'active' : '' ?>">Pembayaran &amp; Webhook</a>
            <a href="<?= base_url('/officer') ?>">Portal Ticket Officer</a>

            <div class="admin-nav-section">Laporan &amp; Sistem</div>
            <a href="<?= base_url('/admin/laporan') ?>" class="<?= ($activeMenu ?? '') === 'reports' ? 'active' : '' ?>">Laporan Penjualan</a>
            <a href="<?= base_url('/admin/pengaturan') ?>" class="<?= ($activeMenu ?? '') === 'settings' ? 'active' : '' ?>">Pengaturan Sistem</a>
        </nav>

        <div style="margin-top:auto; padding-top:20px; border-top:1px solid #27272a; display:flex; flex-direction:column; gap:8px;">
            <a href="<?= base_url('/') ?>" class="btn btn-sm btn-outline-subtle" style="background:transparent; color:#e4e4e7; border-color:#3f3f46;">Lihat Situs Publik</a>
            <a href="<?= base_url('/logout') ?>" class="btn btn-sm btn-danger">Keluar</a>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar no-print">
            <div>
                <strong style="font-family:var(--font-display); font-size:1.05rem;"><?= esc(str_replace('-', '|', $title ?? 'Dashboard Admin')) ?></strong>
            </div>
            <div style="display:flex; align-items:center; gap:10px;">
                <a href="<?= base_url('/admin/organizer') ?>" class="btn btn-sm btn-outline-subtle">Verifikasi Organizer</a>
                <a href="<?= base_url('/officer') ?>" class="btn btn-sm btn-primary">Scanner Officer</a>
                <span style="font-size:0.84rem; color:var(--text-muted);">
                    Admin: <strong style="color:var(--text-main);"><?= esc(session()->get('user_name')) ?></strong>
                </span>
            </div>
        </header>

        <div class="admin-content">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success no-print" role="status"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger no-print" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger no-print" role="alert">
                    <ul style="margin:0; padding-left:18px;">
                        <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </div>
</div>
<?= $this->renderSection('scripts') ?>
</body>
</html>
