<?php
$uri      = service('uri');
$seg1     = $uri->getSegment(1);
$seg2     = $uri->getSegment(2);
$userRole = session()->get('user_role');
?>
<ul class="navbar-nav bg-gradient-coffee sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url($userRole === 'admin' ? 'admin/dashboard' : 'customer/dashboard') ?>">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-mug-hot text-warning"></i>
        </div>
        <div class="sidebar-brand-text mx-2">Kopi Nusantara</div>
    </a>

    <hr class="sidebar-divider my-0">

    <?php if ($userRole === 'admin'): ?>
        <li class="nav-item <?= $seg1 === 'admin' && $seg2 === 'dashboard' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= site_url('admin/dashboard') ?>">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">Manajemen Kedai</div>

        <li class="nav-item <?= $seg1 === 'admin' && $seg2 === 'categories' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= site_url('admin/categories') ?>">
                <i class="fas fa-fw fa-tags"></i>
                <span>Kategori Menu</span>
            </a>
        </li>

        <li class="nav-item <?= $seg1 === 'admin' && $seg2 === 'menus' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= site_url('admin/menus') ?>">
                <i class="fas fa-fw fa-coffee"></i>
                <span>Daftar Menu</span>
            </a>
        </li>

        <li class="nav-item <?= $seg1 === 'admin' && $seg2 === 'orders' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= site_url('admin/orders') ?>">
                <i class="fas fa-fw fa-receipt"></i>
                <span>Pesanan Masuk</span>
            </a>
        </li>
    <?php else: ?>
        <li class="nav-item <?= $seg1 === 'customer' && $seg2 === 'dashboard' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= site_url('customer/dashboard') ?>">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard Saya</span>
            </a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">Aktivitas Belanja</div>

        <li class="nav-item <?= $seg1 === 'customer' && $seg2 === 'orders' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= site_url('customer/orders') ?>">
                <i class="fas fa-fw fa-receipt"></i>
                <span>Riwayat Pesanan</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('keranjang') ?>">
                <i class="fas fa-fw fa-shopping-cart"></i>
                <span>Keranjang (<?= esc(cart_total_items()) ?>)</span>
            </a>
        </li>
    <?php endif; ?>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Toko Publik</div>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('/') ?>">
            <i class="fas fa-fw fa-store"></i>
            <span>Lihat Etalase Toko</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('logout') ?>">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span>Keluar</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
