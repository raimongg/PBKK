<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<form class="row g-2 align-items-center mb-3" method="get" action="<?= base_url('/admin/orders') ?>">
    <div class="col-md-3">
        <input type="search" name="q" value="<?= esc($filters['q']) ?>" class="form-control form-control-sm" placeholder="No. pesanan / nama customer..." aria-label="Cari pesanan">
    </div>
    <div class="col-auto">
        <select name="order_status" class="form-select form-select-sm" aria-label="Status pesanan">
            <option value="">Semua Status Pesanan</option>
            <?php foreach (['pending_payment', 'waiting_verification', 'processing', 'shipped', 'completed', 'cancelled'] as $st) : ?>
                <option value="<?= $st ?>" <?= $filters['order_status'] === $st ? 'selected' : '' ?>>
                    <?= esc(order_status_meta($st)['label']) ?>
                </option>
            <?php endforeach ?>
        </select>
    </div>
    <div class="col-auto">
        <select name="payment_status" class="form-select form-select-sm" aria-label="Status pembayaran">
            <option value="">Semua Status Pembayaran</option>
            <?php foreach (['unpaid', 'submitted', 'verified', 'rejected'] as $pst) : ?>
                <option value="<?= $pst ?>" <?= $filters['payment_status'] === $pst ? 'selected' : '' ?>>
                    <?= esc(payment_status_meta($pst)['label']) ?>
                </option>
            <?php endforeach ?>
        </select>
    </div>
    <div class="col-auto d-flex gap-1">
        <button type="submit" class="btn btn-se-primary btn-sm">Filter</button>
        <a href="<?= base_url('/admin/orders') ?>" class="btn btn-se-secondary btn-sm">Reset</a>
    </div>
</form>

<div class="se-panel overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>No. Pesanan</th>
                <th>Tanggal</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Pembayaran</th>
                <th>Status Pesanan</th>
                <th>Pengiriman</th>
                <th class="text-end">Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($orders === []) : ?>
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada pesanan yang sesuai filter.</td></tr>
            <?php else : ?>
                <?php foreach ($orders as $ord) : ?>
                    <tr>
                        <td class="se-mono fw-semibold"><?= esc($ord['order_number']) ?></td>
                        <td class="small se-mono text-muted"><?= esc(date('d M Y H:i', strtotime($ord['order_date']))) ?></td>
                        <td>
                            <div class="fw-medium"><?= esc($ord['customer_name']) ?></div>
                            <div class="small text-muted"><?= esc($ord['customer_email']) ?></div>
                        </td>
                        <td class="se-price"><?= format_rupiah($ord['total']) ?></td>
                        <td><?= payment_status_badge((string) ($ord['payment_status'] ?? 'unpaid')) ?></td>
                        <td><?= order_status_badge((string) $ord['order_status']) ?></td>
                        <td class="small">
                            <?= shipment_status_badge((string) ($ord['shipment_status'] ?? 'pending')) ?>
                            <?php if (! empty($ord['courier'])) : ?>
                                <div class="text-muted se-mono mt-1" style="font-size: 0.74rem;"><?= esc($ord['courier']) ?>: <?= esc($ord['tracking_number'] ?? '-') ?></div>
                            <?php endif ?>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="<?= base_url('/admin/orders/' . $ord['id']) ?>" class="btn btn-se-secondary btn-sm">Kelola</a>
                                <a href="<?= base_url('/admin/orders/' . $ord['id'] . '/invoice') ?>" class="btn btn-se-ghost btn-sm" title="Cetak Invoice">Invoice</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <?= $pager->links('orders', 'bootstrap_full') ?>
</div>

<?= $this->endSection() ?>
