<?php
$uriPath = trim((string) service('uri')->getPath(), '/');
$role    = (string) session()->get('role');
?>
<ul class="navbar-nav bg-gradient-elibrary sidebar sidebar-dark accordion" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url($role === 'admin' ? '/admin/dashboard' : '/member/dashboard') ?>">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-book-reader"></i>
        </div>
        <div class="sidebar-brand-text mx-3">E-Library</div>
    </a>

    <hr class="sidebar-divider my-0">

    <?php if ($role === 'admin'): ?>
        <li class="nav-item <?= $uriPath === 'admin/dashboard' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('/admin/dashboard') ?>">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">Master Perpustakaan</div>

        <li class="nav-item <?= str_starts_with($uriPath, 'admin/categories') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('/admin/categories') ?>">
                <i class="fas fa-fw fa-tags"></i>
                <span>Kategori Buku</span>
            </a>
        </li>

        <li class="nav-item <?= str_starts_with($uriPath, 'admin/books') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('/admin/books') ?>">
                <i class="fas fa-fw fa-book"></i>
                <span>Data Buku</span>
            </a>
        </li>

        <li class="nav-item <?= str_starts_with($uriPath, 'admin/members') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('/admin/members') ?>">
                <i class="fas fa-fw fa-users"></i>
                <span>Data Anggota</span>
            </a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">Sirkulasi</div>

        <li class="nav-item <?= str_starts_with($uriPath, 'admin/borrowings') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('/admin/borrowings') ?>">
                <i class="fas fa-fw fa-exchange-alt"></i>
                <span>Peminjaman</span>
            </a>
        </li>
    <?php else: ?>
        <li class="nav-item <?= $uriPath === 'member/dashboard' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('/member/dashboard') ?>">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">Layanan Anggota</div>

        <li class="nav-item <?= str_starts_with($uriPath, 'member/borrowings') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('/member/borrowings') ?>">
                <i class="fas fa-fw fa-bookmark"></i>
                <span>Peminjaman Saya</span>
            </a>
        </li>

        <li class="nav-item <?= str_starts_with($uriPath, 'member/profile') ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('/member/profile') ?>">
                <i class="fas fa-fw fa-user-cog"></i>
                <span>Profil Saya</span>
            </a>
        </li>
    <?php endif; ?>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Portal Publik</div>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('/katalog') ?>">
            <i class="fas fa-fw fa-search"></i>
            <span>Jelajahi Katalog</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('/logout') ?>">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span>Keluar</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
