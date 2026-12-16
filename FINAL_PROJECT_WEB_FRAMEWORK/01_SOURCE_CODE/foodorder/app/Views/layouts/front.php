<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-name" content="<?= esc(csrf_token()) ?>">
  <meta name="csrf-hash" content="<?= esc(csrf_hash()) ?>">
  <meta name="base-url" content="<?= esc(site_url('/')) ?>">
  <title><?= esc($title ?? 'ManganRek (FOODORDER) - Satu Restoran, Banyak Cita Rasa Dunia') ?></title>
  <script>
    (function () {
      try {
        var saved = localStorage.getItem('fo_theme');
        var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.setAttribute('data-theme', saved || (prefersDark ? 'dark' : 'light'));
      } catch (e) {
        document.documentElement.setAttribute('data-theme', 'light');
      }
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css" rel="stylesheet">
  <link href="<?= base_url('assets/css/foodorder.css?v=20261216b') ?>" rel="stylesheet">
</head>
<?php
  $isLoggedIn  = (bool) session()->get('isLoggedIn');
  $userRole    = (string) session()->get('user_role');
  $isCustomer  = $isLoggedIn && $userRole === 'customer';
  $cartInfo    = $isCustomer ? cart_summary() : ['count' => 0, 'total' => 0.0];
  $storeStatus = store_open_status();
?>
<body class="d-flex flex-column <?= $isCustomer && $cartInfo['count'] > 0 ? 'has-mobile-cart' : '' ?>"
      data-is-loggedin="<?= $isLoggedIn ? '1' : '0' ?>"
      data-is-customer="<?= $isCustomer ? '1' : '0' ?>">

<!-- Corak Batik Jawa (Kawung & Tumpal) pada sisi kiri dan kanan -->
<div class="fo-batik-rail fo-batik-left no-print" aria-hidden="true"></div>
<div class="fo-batik-rail fo-batik-right no-print" aria-hidden="true"></div>

<nav class="navbar navbar-expand-lg fo-navbar sticky-top">
  <div class="container fo-container">
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark m-0" href="<?= site_url('/') ?>">
      <span class="fo-brand-mark" aria-hidden="true"><i class="ti ti-tools-kitchen-2"></i></span>
      <span class="d-flex flex-column lh-1">
        <span class="fo-display fs-5">Mangan<span class="text-brand">Rek</span></span>
        <span class="text-muted fo-mono" style="font-size: 0.62rem; letter-spacing: 0.08em;">FOODORDER</span>
      </span>
    </a>

    <div class="d-flex align-items-center gap-2 d-lg-none">
      <button type="button" class="fo-theme-btn" data-theme-toggle aria-label="Ganti tema">
        <i class="ti ti-moon"></i>
      </button>
      <button class="navbar-toggler border px-2" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Buka navigasi">
        <i class="ti ti-menu-2 fs-4 text-dark"></i>
      </button>
    </div>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-1 align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link <?= uri_string() === '' ? 'active' : '' ?>" href="<?= site_url('/') ?>">
            <i class="ti ti-layout-grid"></i><span>Katalog</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= str_starts_with(uri_string(), 'booking') ? 'active' : '' ?>" href="<?= site_url('booking') ?>">
            <i class="ti ti-calendar-event"></i><span>Booking Tempat</span>
          </a>
        </li>
        <?php if ($isCustomer): ?>
          <li class="nav-item">
            <a class="nav-link <?= str_starts_with(uri_string(), 'orders') ? 'active' : '' ?>" href="<?= site_url('orders') ?>">
              <i class="ti ti-receipt"></i><span>Pesanan Saya</span>
            </a>
          </li>
        <?php endif; ?>
        <?php if ($isLoggedIn && in_array($userRole, ['admin', 'kasir'], true)): ?>
          <li class="nav-item">
            <a class="nav-link text-brand" href="<?= site_url('admin/dashboard') ?>">
              <i class="ti ti-layout-dashboard"></i><span>Panel <?= esc(ucfirst($userRole)) ?></span>
            </a>
          </li>
        <?php endif; ?>
        <li class="nav-item d-none d-xl-block ms-2">
          <span class="fo-store-pill" title="Jam operasional restoran setiap hari">
            <span class="fo-status-dot <?= $storeStatus['is_open'] ? 'is-open' : 'is-closed' ?>" aria-hidden="true"></span>
            <span><?= esc($storeStatus['label']) ?></span>
            <span class="text-muted fo-mono fw-normal"><?= esc($storeStatus['hours']) ?></span>
          </span>
        </li>
      </ul>

      <div class="d-flex align-items-center gap-2 pt-2 pt-lg-0">
        <button type="button" class="fo-theme-btn d-none d-lg-inline-flex" data-theme-toggle aria-label="Ganti tema">
          <i class="ti ti-moon"></i>
        </button>

        <?php if ($isLoggedIn): ?>
          <?php if ($isCustomer): ?>
            <a href="<?= site_url('cart') ?>" class="btn btn-outline-brand position-relative px-3">
              <i class="ti ti-shopping-cart"></i><span>Keranjang</span>
              <span id="navCartCount" class="fo-badge bg-brand fo-mono ms-1 <?= $cartInfo['count'] > 0 ? '' : 'd-none' ?>">
                <?= (int) $cartInfo['count'] ?>
              </span>
            </a>
          <?php endif; ?>

          <div class="dropdown">
            <button class="btn btn-ghost dropdown-toggle px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="ti ti-user text-brand"></i>
              <span class="small"><?= esc(session()->get('user_nama')) ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end mt-2 p-2">
              <li class="px-2 py-2 border-bottom mb-1">
                <div class="small fw-bold"><?= esc(session()->get('user_nama')) ?></div>
                <div class="small text-muted"><?= esc(session()->get('user_email')) ?></div>
                <div class="mt-1"><?= role_badge($userRole) ?></div>
              </li>
              <li><a class="dropdown-item py-2 d-flex align-items-center gap-2" href="<?= site_url('profile') ?>"><i class="ti ti-user-cog"></i>Profil Saya</a></li>
              <?php if (in_array($userRole, ['admin', 'kasir'], true)): ?>
                <li><a class="dropdown-item py-2 d-flex align-items-center gap-2" href="<?= site_url('admin/dashboard') ?>"><i class="ti ti-layout-dashboard"></i>Dashboard Backoffice</a></li>
              <?php else: ?>
                <li><a class="dropdown-item py-2 d-flex align-items-center gap-2" href="<?= site_url('orders') ?>"><i class="ti ti-history"></i>Riwayat Pesanan</a></li>
              <?php endif; ?>
              <li><hr class="dropdown-divider my-1"></li>
              <li>
                <form action="<?= site_url('logout') ?>" method="post">
                  <?= csrf_field() ?>
                  <button type="submit" class="dropdown-item py-2 text-danger d-flex align-items-center gap-2">
                    <i class="ti ti-logout"></i>Keluar
                  </button>
                </form>
              </li>
            </ul>
          </div>
        <?php else: ?>
          <a href="<?= site_url('login') ?>" class="btn btn-ghost px-3">Masuk</a>
          <a href="<?= site_url('register') ?>" class="btn btn-brand px-3">Daftar Akun</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<main class="flex-grow-1 py-4">
  <div class="container fo-container">
    <?= view('partials/alerts') ?>
    <?= $this->renderSection('content') ?>
  </div>
</main>

<!-- Footer Lengkap: Alamat, Jam Buka, Kontak/WhatsApp, Metode Pembayaran, Sosial Media -->
<footer class="border-top py-5 mt-5 bg-white">
  <div class="container fo-container">
    <div class="row g-4 pb-4 border-bottom">
      <div class="col-lg-4">
        <div class="d-flex align-items-center gap-2 mb-2">
          <span class="fo-brand-mark" aria-hidden="true"><i class="ti ti-tools-kitchen-2"></i></span>
          <span class="d-flex flex-column lh-1">
            <span class="fo-display fw-bold fs-5 text-dark">Mangan<span class="text-brand">Rek</span></span>
            <span class="text-muted fo-mono" style="font-size: 0.62rem; letter-spacing: 0.08em;">FOODORDER</span>
          </span>
        </div>
        <p class="small text-muted mb-3">
          Satu restoran, banyak cita rasa dunia dengan keramahan khas Jawa Timur. Pesan cepat lewat Delivery Order, Online Order, Dine In, atau Booking Tempat dengan DP yang disepakati.
        </p>
        <div class="fo-store-pill">
          <span class="fo-status-dot <?= $storeStatus['is_open'] ? 'is-open' : 'is-closed' ?>" aria-hidden="true"></span>
          <span><?= esc($storeStatus['label']) ?></span>
          <span class="text-muted fo-mono fw-normal">Setiap hari, <?= esc($storeStatus['hours']) ?></span>
        </div>
      </div>

      <div class="col-sm-6 col-lg-3">
        <h2 class="h6 fw-bold mb-3">Alamat &amp; Kontak</h2>
        <ul class="list-unstyled small text-muted d-flex flex-column gap-2 mb-0">
          <li class="d-flex gap-2"><i class="ti ti-map-pin text-brand fs-5"></i><span>Jl. Tunjungan Kuliner No. 18, Genteng, Surabaya, Jawa Timur</span></li>
          <li class="d-flex gap-2"><i class="ti ti-phone text-brand fs-5"></i><span class="fo-mono">(031) 555-0199</span></li>
          <li class="d-flex gap-2">
            <i class="ti ti-brand-whatsapp text-brand fs-5"></i>
            <a href="https://wa.me/6281200000001" target="_blank" rel="noopener" class="text-decoration-none text-muted fo-mono">+62 812-0000-0001</a>
          </li>
        </ul>
      </div>

      <div class="col-sm-6 col-lg-3">
        <h2 class="h6 fw-bold mb-3">Metode Pembayaran</h2>
        <div class="d-flex flex-wrap gap-2">
          <span class="fo-badge fo-badge-neutral"><i class="ti ti-qrcode"></i>QRIS</span>
          <span class="fo-badge fo-badge-neutral"><i class="ti ti-building-bank"></i>Transfer Bank</span>
          <span class="fo-badge fo-badge-neutral"><i class="ti ti-device-mobile"></i>E-Wallet</span>
          <span class="fo-badge fo-badge-neutral"><i class="ti ti-cash"></i>Tunai</span>
        </div>
        <div class="small text-muted mt-3">Gratis ongkir untuk Delivery Order minimal <span class="fo-mono fw-semibold text-dark">Rp 100.000</span>.</div>
      </div>

      <div class="col-lg-2">
        <h2 class="h6 fw-bold mb-3">Ikuti Kami</h2>
        <div class="d-flex gap-2">
          <a href="https://instagram.com" target="_blank" rel="noopener" class="fo-theme-btn" aria-label="Instagram ManganRek"><i class="ti ti-brand-instagram"></i></a>
          <a href="https://tiktok.com" target="_blank" rel="noopener" class="fo-theme-btn" aria-label="TikTok ManganRek"><i class="ti ti-brand-tiktok"></i></a>
          <a href="https://wa.me/6281200000001" target="_blank" rel="noopener" class="fo-theme-btn" aria-label="WhatsApp ManganRek"><i class="ti ti-brand-whatsapp"></i></a>
        </div>
      </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 small text-muted">
      <span>&copy; <?= date('Y') ?> ManganRek (FOODORDER). Final Project Web Framework (CodeIgniter 4 + Bootstrap 5).</span>
      <span>Identitas lokal Jawa Timur, cita rasa global.</span>
    </div>
  </div>
</footer>

<!-- Mobile Sticky Bottom Cart Bar (< 992px) -->
<?php if ($isCustomer): ?>
  <a id="mobileCartBar" href="<?= site_url('cart') ?>" class="fo-mobile-cart-bar d-lg-none <?= $cartInfo['count'] > 0 ? '' : 'is-hidden' ?>">
    <div class="d-flex align-items-center gap-2">
      <i class="ti ti-shopping-cart fs-5"></i>
      <div>
        <div id="mobileCartCount" class="small fw-bold lh-1"><?= (int) $cartInfo['count'] ?> item</div>
        <div id="mobileCartTotal" class="fo-mono fw-bold"><?= format_rupiah($cartInfo['total']) ?></div>
      </div>
    </div>
    <span class="small fw-bold d-inline-flex align-items-center gap-1">
      <span>Lihat Keranjang</span><i class="ti ti-arrow-right"></i>
    </span>
  </a>
<?php endif; ?>

<!-- Live Toast Notification Stack -->
<div id="foToastStack" class="fo-toast-stack" aria-live="polite" aria-atomic="true"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/foodorder.js?v=20261216') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
