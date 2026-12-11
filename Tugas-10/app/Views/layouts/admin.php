<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc(($title ?? 'Panel Operasional') . ' | ' . store_setting('store_name', 'ShopEase') . ' Admin') ?></title>
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('shopease-theme');
                var theme = saved === 'dark' ? 'dark' : 'light';
                document.documentElement.setAttribute('data-theme', theme);
                document.documentElement.setAttribute('data-bs-theme', theme);
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/shopease.css') ?>" rel="stylesheet">
</head>
<body class="se-admin-shell">
<?php
$user    = current_user();
$role    = $user['role'] ?? '';
$current = uri_string();
?>
<div class="d-flex flex-column flex-lg-row min-vh-100">
    <aside class="se-admin-sidebar p-3">
        <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
            <a href="<?= base_url($role === 'admin' ? '/admin' : '/admin/orders') ?>" class="se-wordmark">
                <span class="se-wordmark-rule" aria-hidden="true"></span>
                <span><?= esc(store_setting('store_name', 'ShopEase')) ?></span>
            </a>
            <span class="se-badge se-badge-primary text-uppercase"><?= esc($role) ?></span>
        </div>

        <nav class="nav flex-column flex-grow-1" aria-label="Navigasi operasional">
            <?php if ($role === 'admin') : ?>
                <a class="nav-link <?= $current === 'admin' ? 'active' : '' ?>" href="<?= base_url('/admin') ?>">
                    <span>Dashboard</span>
                </a>
                <a class="nav-link <?= str_starts_with($current, 'admin/categories') ? 'active' : '' ?>" href="<?= base_url('/admin/categories') ?>">
                    <span>Kategori</span>
                </a>
                <a class="nav-link <?= str_starts_with($current, 'admin/products') ? 'active' : '' ?>" href="<?= base_url('/admin/products') ?>">
                    <span>Produk</span>
                </a>
                <a class="nav-link <?= str_starts_with($current, 'admin/stock') ? 'active' : '' ?>" href="<?= base_url('/admin/stock') ?>">
                    <span>Manajemen Stok</span>
                </a>
            <?php endif ?>

            <a class="nav-link <?= str_starts_with($current, 'admin/orders') ? 'active' : '' ?>" href="<?= base_url('/admin/orders') ?>">
                <span>Pesanan &amp; Pengiriman</span>
            </a>

            <?php if ($role === 'admin') : ?>
                <a class="nav-link <?= str_starts_with($current, 'admin/users') ? 'active' : '' ?>" href="<?= base_url('/admin/users') ?>">
                    <span>Pengguna</span>
                </a>
                <a class="nav-link <?= str_starts_with($current, 'admin/reports') ? 'active' : '' ?>" href="<?= base_url('/admin/reports') ?>">
                    <span>Laporan Penjualan</span>
                </a>
                <a class="nav-link <?= str_starts_with($current, 'admin/settings') ? 'active' : '' ?>" href="<?= base_url('/admin/settings') ?>">
                    <span>Pengaturan Toko</span>
                </a>
            <?php endif ?>

            <hr class="my-3">
            <a class="nav-link <?= str_starts_with($current, 'profile') ? 'active' : '' ?>" href="<?= base_url('/profile') ?>">
                <span>Profil &amp; Password</span>
            </a>
            <a class="nav-link" href="<?= base_url('/') ?>">
                <span>Lihat Toko Publik</span>
            </a>
        </nav>

        <div class="pt-3 border-top">
            <div class="mb-2">
                <div class="fw-semibold small text-truncate"><?= esc($user['name'] ?? '') ?></div>
                <div class="small text-muted text-truncate"><?= esc($user['email'] ?? '') ?></div>
            </div>
            <form action="<?= base_url('/logout') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-se-secondary btn-sm w-100">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="flex-grow-1 d-flex flex-column min-w-0">
        <header class="se-admin-topbar px-4 py-2 d-flex justify-content-between align-items-center gap-3">
            <h1 class="h5 mb-0 fw-bold"><?= esc($title ?? 'Panel Operasional') ?></h1>
            <div class="d-flex align-items-center gap-3">
                <span class="se-mono small text-muted d-none d-sm-inline"><?= date('d M Y, H:i') ?> WIB</span>
                <button type="button" class="btn btn-se-icon" data-theme-toggle aria-label="Ganti ke tema gelap" aria-pressed="false">
                    <i class="ti ti-moon" data-theme-icon aria-hidden="true"></i>
                </button>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
            <?= view('layouts/partials/flash') ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="<?= base_url('assets/js/shopease-ui.js') ?>" defer></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
