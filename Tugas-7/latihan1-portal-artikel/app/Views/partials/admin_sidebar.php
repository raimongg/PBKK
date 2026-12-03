<?php
$role       = (string) session()->get('role');
$activeMenu = $activeMenu ?? '';
$isAdmin    = $role === 'admin';
?>
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= $isAdmin ? base_url('admin/dashboard') : base_url('user/dashboard') ?>">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-newspaper"></i>
        </div>
        <div class="sidebar-brand-text mx-2">Portal Kampus</div>
    </a>

    <hr class="sidebar-divider my-0">

    <?php if ($isAdmin): ?>
        <li class="nav-item <?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('admin/dashboard') ?>">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard Admin</span>
            </a>
        </li>

        <hr class="sidebar-divider">

        <div class="sidebar-heading">Manajemen Konten</div>

        <li class="nav-item <?= $activeMenu === 'articles' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('admin/articles') ?>">
                <i class="fas fa-fw fa-file-alt"></i>
                <span>Kelola Artikel</span>
            </a>
        </li>

        <li class="nav-item <?= $activeMenu === 'categories' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('admin/categories') ?>">
                <i class="fas fa-fw fa-tags"></i>
                <span>Kelola Kategori</span>
            </a>
        </li>

        <hr class="sidebar-divider">

        <div class="sidebar-heading">Pengguna</div>

        <li class="nav-item <?= $activeMenu === 'users' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('admin/users') ?>">
                <i class="fas fa-fw fa-users"></i>
                <span>Kelola Pengguna</span>
            </a>
        </li>
    <?php else: ?>
        <li class="nav-item <?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('user/dashboard') ?>">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard Saya</span>
            </a>
        </li>

        <hr class="sidebar-divider">

        <div class="sidebar-heading">Kontribusi</div>

        <li class="nav-item <?= $activeMenu === 'articles' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('user/articles') ?>">
                <i class="fas fa-fw fa-pen-nib"></i>
                <span>Artikel Saya</span>
            </a>
        </li>

        <li class="nav-item <?= $activeMenu === 'profile' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('user/profile') ?>">
                <i class="fas fa-fw fa-user-cog"></i>
                <span>Profil &amp; Avatar</span>
            </a>
        </li>
    <?php endif; ?>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">Navigasi</div>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('/') ?>" target="_blank">
            <i class="fas fa-fw fa-globe"></i>
            <span>Lihat Portal Publik</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('logout') ?>">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
