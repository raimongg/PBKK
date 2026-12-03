<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <div class="d-none d-sm-inline-block mr-auto ml-md-3 my-2 my-md-0">
        <span class="badge badge-pill badge-secondary px-3 py-2">
            <i class="fas fa-user-tag mr-1"></i>
            <?= session()->get('user_role') === 'admin' ? 'Administrator / Barista' : 'Pelanggan Kopi Nusantara' ?>
        </span>
    </div>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a class="nav-link text-gray-600" href="<?= site_url('etalase') ?>" title="Etalase Menu">
                <i class="fas fa-store mr-1"></i> <span class="d-none d-md-inline">Etalase</span>
            </a>
        </li>

        <div class="topbar-divider d-none d-sm-block"></div>

        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small font-weight-bold"><?= esc(session()->get('user_name')) ?></span>
                <i class="fas fa-user-circle fa-lg text-gray-500"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <div class="dropdown-item-text small text-muted"><?= esc(session()->get('user_email')) ?></div>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="<?= site_url('/') ?>">
                    <i class="fas fa-home fa-sm fa-fw mr-2 text-gray-400"></i> Ke Beranda Toko
                </a>
                <a class="dropdown-item text-danger" href="<?= site_url('logout') ?>">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-danger"></i> Keluar
                </a>
            </div>
        </li>
    </ul>
</nav>
