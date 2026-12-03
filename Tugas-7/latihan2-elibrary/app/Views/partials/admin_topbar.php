<?php
$userName  = (string) session()->get('name');
$userRole  = (string) session()->get('role');
$userPhoto = (string) (session()->get('photo') ?: ($userRole === 'admin' ? 'avatar-admin.png' : 'avatar-member1.png'));
?>
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <div class="d-none d-sm-inline-block mr-auto ml-md-3 my-2 my-md-0">
        <span class="badge badge-<?= $userRole === 'admin' ? 'primary' : 'info' ?> px-3 py-2">
            <i class="fas fa-shield-alt mr-1"></i>
            <?= $userRole === 'admin' ? 'Panel Pustakawan (Admin)' : 'Panel Anggota Perpustakaan' ?>
        </span>
    </div>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a class="nav-link text-gray-600" href="<?= base_url('/') ?>" title="Ke Halaman Depan">
                <i class="fas fa-globe mr-1"></i>
                <span class="d-none d-md-inline small">Portal Publik</span>
            </a>
        </li>

        <div class="topbar-divider d-none d-sm-block"></div>

        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-700 small font-weight-bold"><?= esc($userName) ?></span>
                <img class="img-profile rounded-circle" src="<?= base_url('uploads/members/' . $userPhoto) ?>" alt="<?= esc($userName) ?>" style="object-fit: cover;">
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <?php if ($userRole === 'member'): ?>
                    <a class="dropdown-item" href="<?= base_url('/member/profile') ?>">
                        <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>Profil Saya
                    </a>
                    <a class="dropdown-item" href="<?= base_url('/member/borrowings') ?>">
                        <i class="fas fa-bookmark fa-sm fa-fw mr-2 text-gray-400"></i>Peminjaman Saya
                    </a>
                    <div class="dropdown-divider"></div>
                <?php endif; ?>
                <a class="dropdown-item text-danger" href="<?= base_url('/logout') ?>">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-danger"></i>Keluar
                </a>
            </div>
        </li>
    </ul>
</nav>
