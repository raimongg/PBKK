<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Panel Backoffice - ManganRek (FOODORDER)') ?></title>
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
  <link href="<?= base_url('assets/css/foodorder.css') ?>" rel="stylesheet">
</head>
<body>
<?php
  $uri  = uri_string();
  $role = (string) session()->get('user_role');
?>
<div id="sidebarBackdrop" class="d-none position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50" style="z-index: var(--z-backdrop);"></div>

<div class="fo-admin-wrapper">
  <aside id="adminSidebar" class="fo-sidebar p-3 d-flex flex-column no-print">
    <a href="<?= site_url('admin/dashboard') ?>" class="d-flex align-items-center gap-2 text-dark text-decoration-none mb-4 px-2 pt-1">
      <span class="fo-brand-mark" aria-hidden="true"><i class="ti ti-tools-kitchen-2"></i></span>
      <div>
        <div class="fo-display fw-bold fs-5 lh-1">Mangan<span class="text-brand">Rek</span></div>
        <div class="small text-muted" style="font-size: 0.72rem;">FOODORDER Backoffice</div>
      </div>
    </a>

    <div class="small fw-semibold text-muted px-2 mb-2" style="font-size: 0.75rem;">Operasional</div>
    <nav class="nav flex-column mb-3" aria-label="Navigasi Operasional">
      <a class="nav-link <?= $uri === 'admin/dashboard' ? 'active' : '' ?>" href="<?= site_url('admin/dashboard') ?>">
        <i class="ti ti-layout-dashboard fs-5"></i><span>Dashboard</span>
      </a>
      <a class="nav-link <?= str_starts_with($uri, 'admin/orders') ? 'active' : '' ?>" href="<?= site_url('admin/orders') ?>">
        <i class="ti ti-receipt-2 fs-5"></i><span>Kelola Pesanan</span>
      </a>
      <a class="nav-link <?= str_starts_with($uri, 'admin/reservations') ? 'active' : '' ?>" href="<?= site_url('admin/reservations') ?>">
        <i class="ti ti-calendar-event fs-5"></i><span>Booking Tempat</span>
      </a>
      <a class="nav-link <?= str_starts_with($uri, 'admin/reports') ? 'active' : '' ?>" href="<?= site_url('admin/reports') ?>">
        <i class="ti ti-chart-bar fs-5"></i><span>Laporan Transaksi</span>
      </a>
    </nav>

    <?php if ($role === 'admin'): ?>
      <div class="small fw-semibold text-muted px-2 mb-2" style="font-size: 0.75rem;">Master Data</div>
      <nav class="nav flex-column mb-3" aria-label="Navigasi Master Data">
        <a class="nav-link <?= str_starts_with($uri, 'admin/categories') ? 'active' : '' ?>" href="<?= site_url('admin/categories') ?>">
          <i class="ti ti-category fs-5"></i><span>Kategori Menu</span>
        </a>
        <a class="nav-link <?= str_starts_with($uri, 'admin/menus') ? 'active' : '' ?>" href="<?= site_url('admin/menus') ?>">
          <i class="ti ti-tools-kitchen-2 fs-5"></i><span>Daftar Menu</span>
        </a>
        <a class="nav-link <?= str_starts_with($uri, 'admin/users') ? 'active' : '' ?>" href="<?= site_url('admin/users') ?>">
          <i class="ti ti-users fs-5"></i><span>Kelola Pengguna</span>
        </a>
      </nav>
    <?php endif; ?>

    <div class="mt-auto pt-3 border-top">
      <a class="nav-link" href="<?= site_url('/') ?>">
        <i class="ti ti-building-store fs-5"></i><span>Lihat Katalog Depan</span>
      </a>
      <a class="nav-link" href="<?= site_url('profile') ?>">
        <i class="ti ti-user-cog fs-5"></i><span>Profil Saya</span>
      </a>
      <form action="<?= site_url('logout') ?>" method="post" class="mt-1">
        <?= csrf_field() ?>
        <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent text-danger">
          <i class="ti ti-logout fs-5"></i><span>Keluar</span>
        </button>
      </form>
    </div>
  </aside>

  <div class="fo-admin-main">
    <header class="bg-white border-bottom px-4 py-2 d-flex align-items-center justify-content-between sticky-top no-print" style="min-height: 68px; z-index: var(--z-sticky);">
      <div class="d-flex align-items-center gap-3">
        <button id="sidebarToggle" class="btn btn-ghost d-lg-none px-2" type="button" aria-label="Buka menu samping">
          <i class="ti ti-menu-2 fs-5"></i>
        </button>
        <h1 class="h5 mb-0 fw-bold text-dark"><?= esc($pageHeading ?? $title ?? 'Dashboard') ?></h1>
      </div>

      <div class="d-flex align-items-center gap-3">
        <button type="button" class="fo-theme-btn" data-theme-toggle aria-label="Ganti tema">
          <i class="ti ti-moon"></i>
        </button>
        <div class="text-end d-none d-sm-block">
          <div class="fw-semibold small lh-1 text-dark"><?= esc(session()->get('user_nama')) ?></div>
          <div class="mt-1"><?= role_badge($role) ?></div>
        </div>
      </div>
    </header>

    <main class="p-4 flex-grow-1">
      <?= view('partials/alerts') ?>
      <?= $this->renderSection('content') ?>
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/foodorder.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
