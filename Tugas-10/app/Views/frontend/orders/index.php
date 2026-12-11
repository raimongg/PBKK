<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<?php
$summary = $summary ?? ['total' => 0, 'pending' => 0, 'in_transit' => 0, 'completed' => 0];
$filters = $filters ?? ['q' => '', 'status' => $currentStatus ?? '', 'payment_status' => ''];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Riwayat Pesanan</h1>
        <p class="small text-muted mb-0">Pantau status pembayaran, pengiriman, dan cetak invoice pesanan Anda.</p>
    </div>
    <a href="<?= base_url('/products') ?>" class="btn btn-se-secondary btn-sm">Belanja Lagi</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="se-kpi-card h-100">
            <div class="se-kpi-label mb-1">Total Pesanan</div>
            <div class="se-kpi-value"><?= (int) $summary['total'] ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="se-kpi-card h-100">
            <div class="se-kpi-label mb-1">Menunggu Bayar / Verifikasi</div>
            <div class="se-kpi-value" style="color: var(--se-warning);"><?= (int) $summary['pending'] ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="se-kpi-card h-100">
            <div class="se-kpi-label mb-1">Diproses &amp; Dikirim</div>
            <div class="se-kpi-value" style="color: var(--se-accent-ink);"><?= (int) $summary['in_transit'] ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="se-kpi-card h-100">
            <div class="se-kpi-label mb-1">Selesai</div>
            <div class="se-kpi-value" style="color: var(--se-success);"><?= (int) $summary['completed'] ?></div>
        </div>
    </div>
</div>

<div class="se-panel p-3 mb-4">
    <form method="get" action="<?= base_url('/orders') ?>" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="orderSearchInput" class="form-label small mb-1">Cari No. Pesanan</label>
            <input id="orderSearchInput" type="search" name="q" value="<?= esc($filters['q']) ?>" class="form-control form-control-sm se-mono" placeholder="Contoh: SE-2026...">
        </div>
        <div class="col-md-3">
            <label for="orderStatusFilter" class="form-label small mb-1">Status Pesanan</label>
            <select id="orderStatusFilter" name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <?php foreach (['pending_payment', 'waiting_verification', 'processing', 'shipped', 'completed', 'cancelled'] as $st) : ?>
                    <option value="<?= $st ?>" <?= $filters['status'] === $st ? 'selected' : '' ?>>
                        <?= esc(order_status_meta($st)['label']) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-md-3">
            <label for="paymentStatusFilter" class="form-label small mb-1">Status Pembayaran</label>
            <select id="paymentStatusFilter" name="payment_status" class="form-select form-select-sm">
                <option value="">Semua Pembayaran</option>
                <?php foreach (['unpaid', 'submitted', 'verified', 'rejected'] as $ps) : ?>
                    <option value="<?= $ps ?>" <?= $filters['payment_status'] === $ps ? 'selected' : '' ?>>
                        <?= esc(payment_status_meta($ps)['label']) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-se-primary btn-sm flex-grow-1">Filter</button>
            <a href="<?= base_url('/orders') ?>" class="btn btn-se-secondary btn-sm">Reset</a>
        </div>
    </form>
</div>

<?php if ($orders === []) : ?>
    <div class="se-panel text-center py-5 px-3">
        <h2 class="h5 fw-bold mb-1">Belum ada pesanan yang cocok</h2>
        <p class="text-muted small mb-4">Pesanan yang Anda buat akan muncul di sini lengkap dengan status pembayaran, pengiriman, dan invoice.</p>
        <a href="<?= base_url('/products') ?>" class="btn btn-se-primary">Buka Katalog</a>
    </div>
<?php else : ?>
    <div class="se-panel overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status Pesanan</th>
                    <th>Pengiriman</th>
                    <th class="text-end">Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($orders as $ord) : ?>
                    <tr>
                        <td class="se-mono fw-semibold"><?= esc($ord['order_number']) ?></td>
                        <td class="small se-mono text-muted"><?= esc(date('d M Y H:i', strtotime($ord['order_date']))) ?></td>
                        <td class="se-price"><?= format_rupiah($ord['total']) ?></td>
                        <td><?= payment_status_badge((string) ($ord['payment_status'] ?? 'unpaid')) ?></td>
                        <td><?= order_status_badge((string) $ord['order_status']) ?></td>
                        <td class="small">
                            <?= shipment_status_badge((string) ($ord['shipment_status'] ?? 'pending')) ?>
                            <?php if (! empty($ord['tracking_number'])) : ?>
                                <div class="text-muted se-mono mt-1"><?= esc($ord['courier']) ?>: <?= esc($ord['tracking_number']) ?></div>
                            <?php endif ?>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="<?= base_url('/orders/' . $ord['id']) ?>" class="btn btn-se-secondary btn-sm">Detail</a>
                                <a href="<?= base_url('/orders/' . $ord['id'] . '/invoice') ?>" class="btn btn-se-ghost btn-sm" title="Cetak Invoice">Invoice</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        <?= $pager->links('my_orders', 'bootstrap_full') ?>
    </div>
<?php endif ?>

<?= $this->endSection() ?>
