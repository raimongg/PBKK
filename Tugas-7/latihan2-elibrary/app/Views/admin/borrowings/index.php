<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Kelola Peminjaman Buku</h1>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center">
        <div class="btn-group btn-group-sm mb-2 mb-md-0" role="group">
            <a href="<?= base_url('/admin/borrowings') ?>" class="btn btn-<?= $status === '' ? 'primary' : 'outline-primary' ?>">Semua</a>
            <a href="<?= base_url('/admin/borrowings?status=pending') ?>" class="btn btn-<?= $status === 'pending' ? 'warning' : 'outline-warning' ?>">Menunggu</a>
            <a href="<?= base_url('/admin/borrowings?status=borrowed') ?>" class="btn btn-<?= $status === 'borrowed' ? 'info' : 'outline-info' ?>">Dipinjam</a>
            <a href="<?= base_url('/admin/borrowings?status=returned') ?>" class="btn btn-<?= $status === 'returned' ? 'success' : 'outline-success' ?>">Dikembalikan</a>
            <a href="<?= base_url('/admin/borrowings?status=rejected') ?>" class="btn btn-<?= $status === 'rejected' ? 'danger' : 'outline-danger' ?>">Ditolak</a>
        </div>
        <small class="text-muted">Menyetujui peminjaman otomatis mengurangi stok buku; pengembalian menambah stok kembali.</small>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>Anggota</th>
                        <th>Buku &amp; Kategori</th>
                        <th>Tgl Pinjam / Tempo</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <th style="width: 195px;" class="text-center">Aksi</th>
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
                            <td colspan="7" class="text-center text-muted py-4">Tidak ada data peminjaman pada filter ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($borrowings as $row): ?>
                            <?php [$badgeColor, $badgeLabel] = $badgeMap[$row['status']] ?? ['secondary', $row['status']]; ?>
                            <tr>
                                <td>
                                    <strong><?= esc($row['member_name']) ?></strong><br>
                                    <small class="text-muted"><?= esc((string) ($row['member_code'] ?: $row['member_email'])) ?></small>
                                </td>
                                <td>
                                    <strong><?= esc($row['book_title']) ?></strong><br>
                                    <small class="text-muted"><?= esc($row['book_code']) ?> &bull; <?= esc($row['category_name']) ?> (Stok: <?= (int) $row['book_stock'] ?>)</small>
                                </td>
                                <td class="small">
                                    Pinjam: <strong><?= esc($row['borrow_date']) ?></strong><br>
                                    Tempo: <span class="text-danger"><?= esc($row['due_date']) ?></span>
                                </td>
                                <td class="small"><?= esc((string) ($row['return_date'] ?: '-')) ?></td>
                                <td><span class="badge badge-<?= esc($badgeColor) ?> px-2 py-1"><?= esc($badgeLabel) ?></span></td>
                                <td class="small text-muted"><?= esc((string) ($row['notes'] ?: '-')) ?></td>
                                <td class="text-center">
                                    <?php if ($row['status'] === 'pending'): ?>
                                        <form action="<?= base_url('/admin/borrowings/approve/' . (int) $row['id']) ?>" method="post" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-success mb-1" title="Setujui Peminjaman">
                                                <i class="fas fa-check"></i> Setujui
                                            </button>
                                        </form>
                                        <form action="<?= base_url('/admin/borrowings/reject/' . (int) $row['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Tolak pengajuan peminjaman ini?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-warning mb-1" title="Tolak">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    <?php elseif ($row['status'] === 'borrowed'): ?>
                                        <form action="<?= base_url('/admin/borrowings/return/' . (int) $row['id']) ?>" method="post" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-info mb-1" title="Tandai Dikembalikan">
                                                <i class="fas fa-undo"></i> Kembalikan
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <form action="<?= base_url('/admin/borrowings/delete/' . (int) $row['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus data peminjaman ini?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-danger mb-1" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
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
