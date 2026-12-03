<?php
$userName = (string) session()->get('name');
$userRole = (string) session()->get('role');
$avatar   = session()->get('avatar');
?>
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <div class="d-none d-sm-inline-block mr-auto ml-md-2 my-2 my-md-0">
        <span class="badge badge-<?= $userRole === 'admin' ? 'primary' : 'info' ?> px-3 py-2 text-uppercase">
            <i class="fas fa-shield-alt mr-1"></i><?= $userRole === 'admin' ? 'Administrator' : 'Penulis / Mahasiswa' ?>
        </span>
    </div>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-700 small font-weight-bold"><?= esc($userName) ?></span>
                <?php if (! empty($avatar) && is_file(FCPATH . 'uploads/avatars/' . $avatar)): ?>
                    <img class="img-profile rounded-circle avatar-circle" src="<?= base_url('uploads/avatars/' . rawurlencode($avatar)) ?>" alt="<?= esc($userName) ?>">
                <?php else: ?>
                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center font-weight-bold" style="width:34px;height:34px;font-size:0.85rem;">
                        <?= esc(strtoupper(substr($userName !== '' ? $userName : 'U', 0, 1))) ?>
                    </div>
                <?php endif; ?>
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <div class="dropdown-header text-gray-600"><?= esc(session()->get('email')) ?></div>
                <?php if ($userRole === 'user'): ?>
                    <a class="dropdown-item" href="<?= base_url('user/profile') ?>">
                        <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>Profil Saya
                    </a>
                <?php endif; ?>
                <a class="dropdown-item" href="<?= base_url('/') ?>">
                    <i class="fas fa-globe fa-sm fa-fw mr-2 text-gray-400"></i>Portal Publik
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-danger" href="<?= base_url('logout') ?>">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-danger"></i>Logout
                </a>
            </div>
        </li>
    </ul>
</nav>
