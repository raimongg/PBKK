<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Peminjaman Saya</h1>
    <a href="<?= base_url('/katalog') ?>" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm mr-1"></i> Pinjam Buku Lain
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <div class="btn-group btn-group-sm" role="group">
            <a href="<?= base_url('/member/borrowings') ?>" class="btn btn-<?= $status === '' ? 'primary' : 'outline-primary' ?>">Semua</a>
            <a href="<?= base_url('/member/borrowings?status=pending') ?>" class="btn btn-<?= $status === 'pending' ? 'warning' : 'outline-warning' ?>">Menunggu</a>
            <a href="<?= base_url('/member/borrowings?status=borrowed') ?>" class="btn btn-<?= $status === 'borrowed' ? 'info' : 'outline-info' ?>">Dipinjam</a>
            <a href="<?= base_url('/member/borrowings?status=returned') ?>" class="btn btn-<?= $status === 'returned' ? 'success' : 'outline-success' ?>">Dikembalikan</a>
            <a href="<?= base_url('/member/borrowings?status=rejected') ?>" class="btn btn-<?= $status === 'rejected' ? 'danger' : 'outline-danger' ?>">Ditolak</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 65px;">Cover</th>
                        <th>Buku</th>
                        <th>Kategori</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th>Catatan</th>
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
                    <?php if (empty($borrowings)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada data peminjaman.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($borrowings as $row): ?>
                            <?php [$badgeColor, $badgeLabel] = $badgeMap[$row['status']] ?? ['secondary', $row['status']]; ?>
                            <tr>
                                <td class="text-center">
                                    <img src="<?= base_url('uploads/books/' . ($row['book_cover'] ?: 'book-1.png')) ?>" alt="<?= esc($row['book_title']) ?>" class="book-mini-thumb">
                                </td>
                                <td>
                                    <a href="<?= base_url('/buku/' . (int) $row['book_id']) ?>" class="font-weight-bold text-dark">
                                        <?= esc($row['book_title']) ?>
                                    </a><br>
                                    <small class="text-muted"><?= esc($row['book_code']) ?> &bull; <?= esc($row['book_author']) ?></small>
                                </td>
                                <td><span class="badge badge-info"><?= esc($row['category_name']) ?></span></td>
                                <td><?= esc($row['borrow_date']) ?></td>
                                <td><?= esc($row['due_date']) ?></td>
                                <td><?= esc((string) ($row['return_date'] ?: '-')) ?></td>
                                <td><span class="badge badge-<?= esc($badgeColor) ?> px-2 py-1"><?= esc($badgeLabel) ?></span></td>
                                <td class="small text-muted"><?= esc((string) ($row['notes'] ?: '-')) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            <?= $pager->links('borrowings', 'bootstrap_full') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
