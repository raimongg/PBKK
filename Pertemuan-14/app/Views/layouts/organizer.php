<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc(str_replace('-', '|', $title ?? 'Portal Organizer | TIKETIN')) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/fonts.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/tiketin.css') ?>">
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar no-print">
        <a href="<?= base_url('/organizer') ?>" class="brand">
            <span class="brand-mark" aria-hidden="true">TK</span>
            <span>TIKETIN <small style="display:block; font-family:var(--font-mono); font-size:0.62rem; color:#a1a1aa; font-weight:500;">ORGANIZER</small></span>
        </a>

        <nav class="admin-nav" aria-label="Menu Organizer">
            <div class="admin-nav-section">Ringkasan Penjualan</div>
            <a href="<?= base_url('/organizer') ?>" class="<?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>">Dashboard Organizer</a>

            <div class="admin-nav-section">Kelola Event</div>
            <a href="<?= base_url('/organizer/acara') ?>" class="<?= ($activeMenu ?? '') === 'events' ? 'active' : '' ?>">Buat &amp; Kelola Event</a>
            <a href="<?= base_url('/organizer/tiket') ?>" class="<?= ($activeMenu ?? '') === 'tickets' ? 'active' : '' ?>">Kategori &amp; Kuota Tiket</a>

            <div class="admin-nav-section">Peserta &amp; Laporan</div>
            <a href="<?= base_url('/organizer/peserta') ?>" class="<?= ($activeMenu ?? '') === 'attendees' ? 'active' : '' ?>">Kelola Peserta</a>
            <a href="<?= base_url('/organizer/laporan') ?>" class="<?= ($activeMenu ?? '') === 'reports' ? 'active' : '' ?>">Laporan Event</a>
        </nav>

        <div style="margin-top:auto; padding-top:20px; border-top:1px solid #27272a; display:flex; flex-direction:column; gap:8px;">
            <a href="<?= base_url('/') ?>" class="btn btn-sm btn-outline-subtle" style="background:transparent; color:#e4e4e7; border-color:#3f3f46;">Lihat Katalog Publik</a>
            <a href="<?= base_url('/logout') ?>" class="btn btn-sm btn-danger">Keluar</a>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar no-print">
            <div>
                <strong style="font-family:var(--font-display); font-size:1.05rem;"><?= esc(str_replace('-', '|', $title ?? 'Portal Organizer')) ?></strong>
            </div>
            <div style="display:flex; align-items:center; gap:10px;">
                <span class="badge badge-info">Organizer</span>
                <strong style="font-size:0.88rem;"><?= esc(session()->get('organizer_name') ?: session()->get('user_name')) ?></strong>
            </div>
        </header>

        <div class="admin-content">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success no-print" role="status"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger no-print" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>
            <?= $this->renderSection('content') ?>
        </div>
    </div>
</div>
</body>
</html>
