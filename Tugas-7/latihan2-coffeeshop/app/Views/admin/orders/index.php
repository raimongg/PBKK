<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Pesanan Masuk</h1>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary mb-2 mb-md-0">Daftar Semua Pesanan</h6>
        <form action="<?= site_url('admin/orders') ?>" method="get" class="form-inline">
            <select name="status" class="form-control form-control-sm mr-2">
                <option value="">Semua Status</option>
                <option value="pending" <?= ($selectedStatus ?? '') === 'pending' ? 'selected' : '' ?>>Menunggu (Pending)</option>
                <option value="processing" <?= ($selectedStatus ?? '') === 'processing' ? 'selected' : '' ?>>Diproses (Processing)</option>
                <option value="completed" <?= ($selectedStatus ?? '') === 'completed' ? 'selected' : '' ?>>Selesai (Completed)</option>
                <option value="cancelled" <?= ($selectedStatus ?? '') === 'cancelled' ? 'selected' : '' ?>>Dibatalkan (Cancelled)</option>
            </select>
            <button type="submit" class="btn btn-sm btn-primary mr-1">Filter</button>
            <?php if (! empty($selectedStatus)): ?>
                <a href="<?= site_url('admin/orders') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </form>
    </div>
    <div class="card-body p-0">
        <?php if (empty($orders)): ?>
            <p class="text-center text-muted py-4 mb-0">Belum ada pesanan yang sesuai filter.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tipe</th>
                            <th class="text-right">Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td class="font-weight-bold"><?= esc($order['order_code']) ?></td>
                                <td>
                                    <div class="font-weight-bold"><?= esc($order['customer_name'] ?? '-') ?></div>
                                    <small class="text-muted"><?= esc($order['customer_email'] ?? '') ?></small>
                                </td>
                                <td><?= esc(order_type_label($order['order_type'])) ?></td>
                                <td class="text-right font-weight-bold"><?= esc(format_rupiah($order['total_amount'])) ?></td>
                                <td><?= order_status_badge($order['status']) ?></td>
                                <td class="small text-muted"><?= esc($order['created_at']) ?></td>
                                <td class="text-center">
                                    <a href="<?= site_url('admin/orders/detail/' . (int) $order['id']) ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="<?= site_url('admin/orders/delete/' . (int) $order['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus pesanan ini secara permanen?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                <?= $pager->links('orders', 'bootstrap_full') ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
