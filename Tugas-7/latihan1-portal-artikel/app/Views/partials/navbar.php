<?php
$isLoggedIn = (bool) session()->get('isLoggedIn');
$role       = (string) session()->get('role');
$userName   = (string) session()->get('name');
$dashboardUrl = $role === 'admin' ? base_url('admin/dashboard') : base_url('user/dashboard');
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand font-weight-bold" href="<?= base_url('/') ?>">
            <i class="fas fa-newspaper mr-2"></i>Portal Kampus
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#publicNavbar" aria-controls="publicNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="publicNavbar">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item <?= uri_string() === '' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('/') ?>">
                        <i class="fas fa-home mr-1"></i>Beranda
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ml-auto align-items-lg-center">
                <?php if ($isLoggedIn): ?>
                    <li class="nav-item mr-lg-2">
                        <a class="nav-link text-white" href="<?= $dashboardUrl ?>">
                            <i class="fas fa-tachometer-alt mr-1"></i>Dashboard (<?= esc($userName) ?>)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm" href="<?= base_url('logout') ?>">
                            <i class="fas fa-sign-out-alt mr-1"></i>Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item mr-lg-2">
                        <a class="nav-link <?= uri_string() === 'login' ? 'active font-weight-bold' : '' ?>" href="<?= base_url('login') ?>">
                            <i class="fas fa-sign-in-alt mr-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light text-primary font-weight-bold btn-sm px-3" href="<?= base_url('register') ?>">
                            <i class="fas fa-user-plus mr-1"></i>Daftar
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
