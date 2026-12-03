<?php
$uri       = service('uri');
$segment1  = $uri->getSegment(1);
$cartCount = cart_total_items();
$loggedIn  = session()->get('isLoggedIn');
$role      = session()->get('user_role');
$userName  = session()->get('user_name');
?>
<nav class="navbar navbar-expand-lg navbar-dark navbar-coffee sticky-top">
    <div class="container">
        <a class="navbar-brand font-weight-bold d-flex align-items-center" href="<?= site_url('/') ?>">
            <i class="fas fa-mug-hot mr-2 text-warning"></i>
            <span>Kopi Nusantara</span>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#publicNavbar" aria-controls="publicNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="publicNavbar">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item <?= $segment1 === '' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= site_url('/') ?>"><i class="fas fa-home mr-1"></i> Beranda</a>
                </li>
                <li class="nav-item <?= $segment1 === 'etalase' || $segment1 === 'menu' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= site_url('etalase') ?>"><i class="fas fa-coffee mr-1"></i> Etalase Menu</a>
                </li>
                <li class="nav-item <?= $segment1 === 'keranjang' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= site_url('keranjang') ?>">
                        <i class="fas fa-shopping-cart mr-1"></i> Keranjang
                        <span class="badge badge-warning badge-pill ml-1"><?= esc($cartCount) ?></span>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ml-auto align-items-lg-center">
                <?php if ($loggedIn): ?>
                    <li class="nav-item mr-2">
                        <a class="nav-link" href="<?= site_url($role === 'admin' ? 'admin/dashboard' : 'customer/dashboard') ?>">
                            <i class="fas fa-tachometer-alt mr-1"></i>
                            <?= $role === 'admin' ? 'Panel Admin' : 'Dashboard Saya' ?>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-warning font-weight-bold" href="#" id="userDropdownPublic" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-user-circle mr-1"></i> <?= esc($userName) ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow" aria-labelledby="userDropdownPublic">
                            <a class="dropdown-item" href="<?= site_url($role === 'admin' ? 'admin/dashboard' : 'customer/dashboard') ?>">
                                <i class="fas fa-columns fa-sm mr-2 text-muted"></i> Dashboard
                            </a>
                            <?php if ($role === 'customer'): ?>
                                <a class="dropdown-item" href="<?= site_url('customer/orders') ?>">
                                    <i class="fas fa-receipt fa-sm mr-2 text-muted"></i> Pesanan Saya
                                </a>
                            <?php endif; ?>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="<?= site_url('logout') ?>">
                                <i class="fas fa-sign-out-alt fa-sm mr-2"></i> Keluar
                            </a>
                        </div>
                    </li>
                <?php else: ?>
                    <li class="nav-item mr-2">
                        <a class="btn btn-outline-light btn-sm px-3" href="<?= site_url('login') ?>">
                            <i class="fas fa-sign-in-alt mr-1"></i> Masuk
                        </a>
                    </li>
                    <li class="nav-item mt-2 mt-lg-0">
                        <a class="btn btn-warning btn-sm px-3 font-weight-bold text-dark" href="<?= site_url('register') ?>">
                            <i class="fas fa-user-plus mr-1"></i> Daftar
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
