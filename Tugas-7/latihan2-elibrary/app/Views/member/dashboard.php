<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Dashboard Anggota</h1>
        <p class="small text-muted mb-0">
            Selamat datang, <strong><?= esc((string) session()->get('name')) ?></strong>
            (Kode Anggota: <code><?= esc((string) (session()->get('member_code') ?: '-')) ?></code>)
        </p>
    </div>
    <a href="<?= base_url('/katalog') ?>" class="btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-search fa-sm mr-1"></i> Cari &amp; Pinjam Buku
    </a>
</div>

<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Riwayat</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $totalBorrowings ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-bookmark fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Sedang Dipinjam</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $activeBorrowings ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-book-open fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Menunggu Persetujuan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $pendingCount ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-clock fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Sudah Dikembalikan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $returnedCount ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-check-circle fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Aktivitas Peminjaman Terakhir</h6>
                <a href="<?= base_url('/member/borrowings') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                <?php if (empty($recentBorrowings)): ?>
                    <p class="text-muted text-center my-4">
                        Anda belum memiliki riwayat peminjaman.
                        <a href="<?= base_url('/katalog') ?>">Jelajahi katalog buku sekarang!</a>
                    </p>
                <?php else: ?>
                    <?php
                    $badgeMap = [
                        'pending'  => ['warning', 'Menunggu'],
                        'borrowed' => ['primary', 'Dipinjam'],
                        'returned' => ['success', 'Dikembalikan'],
                        'rejected' => ['danger', 'Ditolak'],
                    ];
                    ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Buku</th>
                                    <th>Pinjam</th>
                                    <th>Tempo</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentBorrowings as $row): ?>
                                    <?php [$badgeColor, $badgeLabel] = $badgeMap[$row['status']] ?? ['secondary', $row['status']]; ?>
                                    <tr>
                                        <td>
                                            <strong><?= esc($row['book_title']) ?></strong><br>
                                            <small class="text-muted"><?= esc($row['category_name']) ?></small>
                                        </td>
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
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Rekomendasi Buku</h6>
            </div>
            <div class="card-body">
                <?php foreach ($recommendedBooks as $book): ?>
                    <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                        <img src="<?= base_url('uploads/books/' . ($book['cover'] ?: 'book-1.png')) ?>" alt="<?= esc($book['title']) ?>" class="book-mini-thumb mr-3">
                        <div class="flex-grow-1">
                            <a href="<?= base_url('/buku/' . (int) $book['id']) ?>" class="font-weight-bold text-dark d-block small">
                                <?= esc($book['title']) ?>
                            </a>
                            <small class="text-muted"><?= esc($book['author']) ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
                <a href="<?= base_url('/katalog') ?>" class="btn btn-sm btn-outline-primary btn-block">Buka Katalog Lengkap</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
