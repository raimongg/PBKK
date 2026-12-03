<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Dashboard Pustakawan</h1>
    <div>
        <a href="<?= base_url('/admin/books/create') ?>" class="btn btn-sm btn-primary shadow-sm mr-1">
            <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Tambah Buku
        </a>
        <a href="<?= base_url('/admin/borrowings') ?>" class="btn btn-sm btn-info shadow-sm">
            <i class="fas fa-exchange-alt fa-sm text-white-50 mr-1"></i> Kelola Peminjaman
            <?php if ((int) $pendingBorrowings > 0): ?>
                <span class="badge badge-warning ml-1"><?= (int) $pendingBorrowings ?></span>
            <?php endif; ?>
        </a>
    </div>
</div>

<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Buku</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $totalBooks ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-book fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Kategori Buku</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $totalCategories ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-tags fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Anggota</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $totalMembers ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Peminjaman Aktif</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $activeBorrowings ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exchange-alt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-history mr-1"></i> Peminjaman Terbaru
        </h6>
        <a href="<?= base_url('/admin/borrowings') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body">
        <?php if (empty($recentBorrowings)): ?>
            <p class="text-muted text-center my-4">Belum ada data transaksi peminjaman.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Kategori</th>
                            <th>Tgl Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $badgeMap = [
                            'pending'  => ['warning', 'Menunggu'],
                            'borrowed' => ['primary', 'Dipinjam'],
                            'returned' => ['success', 'Dikembalikan'],
                            'rejected' => ['danger', 'Ditolak'],
                        ];
                        ?>
                        <?php foreach ($recentBorrowings as $row): ?>
                            <?php [$badgeColor, $badgeLabel] = $badgeMap[$row['status']] ?? ['secondary', $row['status']]; ?>
                            <tr>
                                <td>
                                    <strong><?= esc($row['member_name']) ?></strong><br>
                                    <small class="text-muted"><?= esc($row['member_code']) ?></small>
                                </td>
                                <td>
                                    <strong><?= esc($row['book_title']) ?></strong><br>
                                    <small class="text-muted"><?= esc($row['book_code']) ?></small>
                                </td>
                                <td><span class="badge badge-light border"><?= esc($row['category_name']) ?></span></td>
                                <td><?= esc($row['borrow_date']) ?></td>
                                <td><?= esc($row['due_date']) ?></td>
                                <td><span class="badge badge-<?= esc($badgeColor) ?>"><?= esc($badgeLabel) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
