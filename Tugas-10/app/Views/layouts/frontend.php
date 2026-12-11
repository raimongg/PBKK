<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc(($title ?? 'Toko Online') . ' | ' . store_setting('store_name', 'ShopEase')) ?></title>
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
<body class="d-flex flex-column">

<?php
$user      = current_user();
$cartCount = cart_item_count();
$current   = uri_string();
?>

<header class="sticky-top">
    <nav class="navbar navbar-expand-lg se-navbar" aria-label="Navigasi utama">
        <div class="container se-container">
            <a class="se-wordmark me-4" href="<?= base_url('/') ?>">
                <span class="se-wordmark-rule" aria-hidden="true"></span>
                <span><?= esc(store_setting('store_name', 'ShopEase')) ?></span>
            </a>

            <div class="d-flex align-items-center gap-2 d-lg-none">
                <button type="button" class="btn btn-se-icon" data-theme-toggle aria-label="Ganti ke tema gelap" aria-pressed="false">
                    <i class="ti ti-moon" data-theme-icon aria-hidden="true"></i>
                </button>
                <button class="btn btn-se-icon" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Buka menu navigasi">
                    <i class="ti ti-menu-2" aria-hidden="true"></i>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link <?= $current === '' ? 'active' : '' ?>" href="<?= base_url('/') ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_starts_with($current, 'products') ? 'active' : '' ?>" href="<?= base_url('/products') ?>">Katalog</a>
                    </li>
                    <?php if ($user !== null && $user['role'] === 'customer') : ?>
                        <li class="nav-item">
                            <a class="nav-link <?= str_starts_with($current, 'orders') ? 'active' : '' ?>" href="<?= base_url('/orders') ?>">Pesanan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= str_starts_with($current, 'addresses') ? 'active' : '' ?>" href="<?= base_url('/addresses') ?>">Alamat</a>
                        </li>
                    <?php endif ?>
                    <?php if ($user !== null && in_array($user['role'], ['admin', 'operator'], true)) : ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url($user['role'] === 'admin' ? '/admin' : '/admin/orders') ?>">
                                Panel <?= $user['role'] === 'admin' ? 'Admin' : 'Operator' ?>
                            </a>
                        </li>
                    <?php endif ?>
                </ul>

                <form class="se-nav-search position-relative me-lg-3 my-2 my-lg-0" action="<?= base_url('/products') ?>" method="get" role="search">
                    <i class="ti ti-search se-nav-search-icon" aria-hidden="true"></i>
                    <label for="navSearchInput" class="visually-hidden">Cari produk</label>
                    <input id="navSearchInput" type="search" name="q" class="form-control" placeholder="Cari produk..." value="<?= esc((string) service('request')->getGet('q')) ?>">
                </form>

                <div class="d-flex flex-wrap align-items-center gap-2 py-2 py-lg-0">
                    <button type="button" class="btn btn-se-icon d-none d-lg-inline-flex" data-theme-toggle aria-label="Ganti ke tema gelap" aria-pressed="false">
                        <i class="ti ti-moon" data-theme-icon aria-hidden="true"></i>
                    </button>

                    <?php if ($user !== null && $user['role'] === 'customer') : ?>
                        <a href="<?= base_url('/cart') ?>" class="btn btn-se-secondary">
                            <i class="ti ti-shopping-cart" aria-hidden="true"></i>
                            <span>Keranjang</span>
                            <?php if ($cartCount > 0) : ?>
                                <span class="se-cart-count"><?= $cartCount ?></span>
                            <?php endif ?>
                        </a>
                    <?php endif ?>

                    <?php if ($user === null) : ?>
                        <a href="<?= base_url('/login') ?>" class="btn btn-se-ghost">Masuk</a>
                        <a href="<?= base_url('/register') ?>" class="btn btn-se-primary">Daftar</a>
                    <?php else : ?>
                        <div class="dropdown">
                            <button class="btn btn-se-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span><?= esc($user['name']) ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li class="px-3 py-2 border-bottom mb-1">
                                    <div class="fw-semibold small"><?= esc($user['name']) ?></div>
                                    <div class="small text-muted"><?= esc($user['email']) ?></div>
                                </li>
                                <?php if ($user['role'] === 'customer') : ?>
                                    <li><a class="dropdown-item" href="<?= base_url('/profile') ?>">Profil &amp; Password</a></li>
                                    <li><a class="dropdown-item" href="<?= base_url('/orders') ?>">Riwayat Pesanan</a></li>
                                    <li><a class="dropdown-item" href="<?= base_url('/addresses') ?>">Buku Alamat</a></li>
                                <?php elseif ($user['role'] === 'admin') : ?>
                                    <li><a class="dropdown-item" href="<?= base_url('/admin') ?>">Dashboard Admin</a></li>
                                    <li><a class="dropdown-item" href="<?= base_url('/profile') ?>">Profil &amp; Password</a></li>
                                <?php else : ?>
                                    <li><a class="dropdown-item" href="<?= base_url('/admin/orders') ?>">Kelola Pesanan</a></li>
                                    <li><a class="dropdown-item" href="<?= base_url('/profile') ?>">Profil &amp; Password</a></li>
                                <?php endif ?>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <form action="<?= base_url('/logout') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="dropdown-item text-danger">Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </nav>
</header>

<main class="flex-grow-1 py-4">
    <div class="container se-container">
        <?= view('layouts/partials/flash') ?>
        <?= $this->renderSection('content') ?>
    </div>
</main>

<footer class="se-footer py-4 mt-5">
    <div class="container se-container">
        <div class="row gy-3 align-items-center">
            <div class="col-md-7">
                <div class="fw-bold mb-1" style="font-family:var(--se-font-display); color:var(--se-ink);"><?= esc(store_setting('store_name', 'ShopEase')) ?></div>
                <p class="small mb-1 text-muted"><?= esc(store_setting('store_tagline', 'Aplikasi toko online CodeIgniter 4 dengan katalog terpusat, checkout transaksional, dan pencatatan pengiriman.')) ?></p>
                <div class="small text-muted">
                    <?= esc(store_setting('store_email', 'support@shopease.local')) ?> | <span class="se-mono"><?= esc(store_setting('store_phone', '(021) 500-8890')) ?></span>
                </div>
            </div>
            <div class="col-md-5 text-md-end small d-flex flex-wrap justify-content-md-end gap-3 align-items-center">
                <a href="<?= base_url('/') ?>" class="text-decoration-none text-secondary">Beranda</a>
                <a href="<?= base_url('/products') ?>" class="text-decoration-none text-secondary">Katalog</a>
                <?php if ($user === null) : ?>
                    <a href="<?= base_url('/login') ?>" class="text-decoration-none text-secondary">Masuk</a>
                <?php elseif ($user['role'] === 'customer') : ?>
                    <a href="<?= base_url('/orders') ?>" class="text-decoration-none text-secondary">Pesanan</a>
                <?php endif ?>
                <span class="text-muted">&copy; <?= date('Y') ?> <?= esc(store_setting('store_name', 'ShopEase')) ?></span>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="<?= base_url('assets/js/shopease-ui.js') ?>" defer></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
