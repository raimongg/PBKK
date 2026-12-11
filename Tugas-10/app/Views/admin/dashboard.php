<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="se-kpi-card h-100">
            <div class="se-kpi-label mb-2">Penjualan Terverifikasi</div>
            <div class="se-kpi-value" style="color: var(--se-success);"><?= format_rupiah($stats['total_sales']) ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="se-kpi-card h-100">
            <div class="se-kpi-label mb-2">Total Pesanan</div>
            <div class="se-kpi-value"><?= (int) $stats['total_orders'] ?></div>
            <div class="small mt-1" style="color: var(--se-warning);"><?= (int) $stats['pending_verify'] ?> menunggu verifikasi</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="se-kpi-card h-100">
            <div class="se-kpi-label mb-2">Produk Aktif / Total</div>
            <div class="se-kpi-value"><?= (int) $stats['active_products'] ?> <span class="fs-6 fw-normal text-muted">/ <?= (int) $stats['total_products'] ?></span></div>
            <div class="small text-muted mt-1"><?= (int) $stats['total_categories'] ?> kategori</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="se-kpi-card h-100">
            <div class="se-kpi-label mb-2">Total Customer</div>
            <div class="se-kpi-value"><?= (int) $stats['total_customers'] ?></div>
            <div class="small text-muted mt-1"><?= (int) $stats['processing_orders'] ?> pesanan diproses</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="se-panel overflow-hidden">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0 fw-bold">Pesanan Terbaru</h2>
                <a href="<?= base_url('/admin/orders') ?>" class="btn btn-se-secondary btn-sm">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if ($recentOrders === []) : ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
                    <?php else : ?>
                        <?php foreach ($recentOrders as $ord) : ?>
                            <tr>
                                <td class="se-mono fw-semibold"><?= esc($ord['order_number']) ?></td>
                                <td><?= esc($ord['customer_name']) ?></td>
                                <td class="se-price"><?= format_rupiah($ord['total']) ?></td>
                                <td><?= payment_status_badge((string) ($ord['payment_status'] ?? 'unpaid')) ?></td>
                                <td><?= order_status_badge((string) $ord['order_status']) ?></td>
                                <td class="text-end">
                                    <a href="<?= base_url('/admin/orders/' . $ord['id']) ?>" class="btn btn-se-secondary btn-sm">Detail</a>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="se-panel p-4 mb-4">
            <h2 class="h6 fw-bold mb-3">Ringkasan Status Pesanan</h2>
            <?php if ($statusCounts === []) : ?>
                <p class="text-muted small mb-0">Belum ada data transaksi.</p>
            <?php else : ?>
                <div class="d-flex flex-column gap-2">
                    <?php foreach ($statusCounts as $sc) : ?>
                        <div class="d-flex justify-content-between align-items-center py-1">
                            <?= order_status_badge((string) $sc['order_status']) ?>
                            <span class="se-mono fw-bold"><?= (int) $sc['qty'] ?></span>
                        </div>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
        </div>

        <div class="se-panel p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 mb-0 fw-bold">Stok Menipis (&le; <?= (int) ($lowStockThreshold ?? 10) ?>)</h2>
                <a href="<?= base_url('/admin/stock') ?>" class="small fw-semibold text-decoration-none">Kelola Stok</a>
            </div>
            <?php if ($lowStockProducts === []) : ?>
                <p class="small mb-0" style="color: var(--se-success);"><i class="ti ti-circle-check me-1"></i>Seluruh stok produk aman.</p>
            <?php else : ?>
                <div class="d-flex flex-column gap-2">
                    <?php foreach ($lowStockProducts as $lp) : ?>
                        <div class="d-flex justify-content-between align-items-center py-2 border-top">
                            <div>
                                <div class="small fw-semibold"><?= esc($lp['name']) ?></div>
                                <div class="text-muted" style="font-size: 0.74rem;"><?= esc($lp['category_name']) ?></div>
                            </div>
                            <span class="se-badge se-badge-<?= (int) $lp['stock'] === 0 ? 'danger' : 'warning' ?> se-mono">
                                Stok <?= (int) $lp['stock'] ?>
                            </span>
                        </div>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
