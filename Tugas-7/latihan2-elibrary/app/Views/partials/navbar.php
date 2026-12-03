<?php
$uriPath    = trim((string) service('uri')->getPath(), '/');
$isLoggedIn = (bool) session()->get('isLoggedIn');
$role       = (string) session()->get('role');
$userName   = (string) session()->get('name');
?>
<nav class="navbar navbar-expand-lg navbar-dark navbar-elibrary sticky-top">
    <div class="container">
        <a class="navbar-brand font-weight-bold" href="<?= base_url('/') ?>">
            <i class="fas fa-book-reader mr-2"></i>E-Library Digital
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#publicNavbar" aria-controls="publicNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="publicNavbar">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item <?= $uriPath === '' ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('/') ?>"><i class="fas fa-home mr-1"></i>Beranda</a>
                </li>
                <li class="nav-item <?= str_starts_with($uriPath, 'katalog') || str_starts_with($uriPath, 'buku') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('/katalog') ?>"><i class="fas fa-book mr-1"></i>Katalog Buku</a>
                </li>
            </ul>

            <ul class="navbar-nav ml-auto align-items-lg-center">
                <?php if ($isLoggedIn): ?>
                    <li class="nav-item mr-2">
                        <a class="nav-link text-white" href="<?= base_url($role === 'admin' ? '/admin/dashboard' : '/member/dashboard') ?>">
                            <i class="fas fa-tachometer-alt mr-1"></i>
                            <?= $role === 'admin' ? 'Panel Pustakawan' : 'Dashboard Anggota' ?>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle btn btn-sm btn-outline-light px-3 text-white" href="#" id="userDropdownPublic" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-user-circle mr-1"></i><?= esc($userName) ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow" aria-labelledby="userDropdownPublic">
                            <a class="dropdown-item" href="<?= base_url($role === 'admin' ? '/admin/dashboard' : '/member/dashboard') ?>">
                                <i class="fas fa-columns fa-sm mr-2 text-primary"></i>Dashboard
                            </a>
                            <?php if ($role === 'member'): ?>
                                <a class="dropdown-item" href="<?= base_url('/member/borrowings') ?>">
                                    <i class="fas fa-bookmark fa-sm mr-2 text-info"></i>Peminjaman Saya
                                </a>
                                <a class="dropdown-item" href="<?= base_url('/member/profile') ?>">
                                    <i class="fas fa-id-card fa-sm mr-2 text-secondary"></i>Profil Saya
                                </a>
                            <?php endif; ?>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="<?= base_url('/logout') ?>">
                                <i class="fas fa-sign-out-alt fa-sm mr-2"></i>Keluar
                            </a>
                        </div>
                    </li>
                <?php else: ?>
                    <li class="nav-item mr-2">
                        <a class="nav-link <?= $uriPath === 'login' ? 'active font-weight-bold' : '' ?>" href="<?= base_url('/login') ?>">
                            <i class="fas fa-sign-in-alt mr-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light btn-sm font-weight-bold text-primary px-3" href="<?= base_url('/register') ?>">
                            <i class="fas fa-user-plus mr-1"></i>Daftar Anggota
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
