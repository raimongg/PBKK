<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$role      = (string) session()->get('user_role');
$payStatus = (string) ($order['payment_status'] ?? 'unpaid');
$ordStatus = (string) $order['order_status'];
?>

<div class="mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <a href="<?= base_url('/admin/orders') ?>" class="btn btn-se-secondary btn-sm">
        <i class="ti ti-arrow-left" aria-hidden="true"></i>
        <span>Kembali ke Daftar Pesanan</span>
    </a>
    <a href="<?= base_url('/admin/orders/' . $order['id'] . '/invoice') ?>" class="btn btn-se-secondary btn-sm">
        <i class="ti ti-printer" aria-hidden="true"></i>
        <span>Cetak Invoice</span>
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="se-panel overflow-hidden mb-4">
            <div class="p-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h2 class="h6 mb-1 fw-bold se-mono"><?= esc($order['order_number']) ?></h2>
                    <div class="small text-muted">Dibuat: <?= esc(date('d M Y H:i', strtotime($order['order_date']))) ?> WIB</div>
                </div>
                <div class="d-flex gap-2">
                    <?= payment_status_badge($payStatus) ?>
                    <?= order_status_badge($ordStatus) ?>
                </div>
            </div>
            <div class="p-4">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="small text-muted fw-semibold mb-1">Informasi Customer</div>
                        <div class="fw-semibold"><?= esc($order['customer_name']) ?></div>
                        <div class="small text-muted"><?= esc($order['customer_email']) ?></div>
                        <div class="small text-muted se-mono"><?= esc($order['customer_phone'] ?? '-') ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted fw-semibold mb-1">Alamat Pengiriman</div>
                        <div class="fw-semibold"><?= esc($order['recipient_name']) ?> <span class="se-mono fw-normal small text-muted">(<?= esc($order['recipient_phone']) ?>)</span></div>
                        <div class="small"><?= esc($order['shipping_address']) ?></div>
                        <div class="small text-muted"><?= esc($order['city']) ?>, <?= esc($order['province']) ?> <?= esc($order['postal_code']) ?></div>
                    </div>
                </div>

                <?php if (! empty($order['notes'])) : ?>
                    <div class="rounded-3 p-3 small mb-3" style="background-color: var(--se-subtle); border: 1px solid var(--se-border);">
                        <strong>Catatan Customer:</strong> <?= esc($order['notes']) ?>
                    </div>
                <?php endif ?>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                        <tr>
                            <th>Produk (Snapshot Transaksi)</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($order['items'] as $item) : ?>
                            <tr>
                                <td class="fw-medium"><?= esc($item['product_name']) ?></td>
                                <td class="text-end se-price"><?= format_rupiah($item['price']) ?></td>
                                <td class="text-center se-mono"><?= (int) $item['quantity'] ?></td>
                                <td class="text-end se-price"><?= format_rupiah($item['subtotal']) ?></td>
                            </tr>
                        <?php endforeach ?>
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="3" class="text-end text-muted">Subtotal Produk</td>
                            <td class="text-end se-price"><?= format_rupiah($order['subtotal']) ?></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end text-muted">Ongkos Kirim (<?= esc(ucfirst($order['shipping_service'] ?? 'reguler')) ?>)</td>
                            <td class="text-end se-price"><?= format_rupiah($order['shipping_cost']) ?></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Total Pesanan</td>
                            <td class="text-end se-price fs-6" style="color: var(--se-accent-ink);"><?= format_rupiah($order['total']) ?></td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="se-panel p-4">
            <h2 class="h6 fw-bold mb-3">Audit Log Perubahan Status</h2>
            <?php if (empty($order['logs'])) : ?>
                <p class="text-muted small mb-0">Belum ada catatan perubahan status.</p>
            <?php else : ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($order['logs'] as $log) : ?>
                        <div class="d-flex justify-content-between align-items-start gap-2 pb-2 border-bottom">
                            <div>
                                <span class="se-badge se-badge-neutral text-uppercase me-1"><?= esc($log['entity_type']) ?></span>
                                <span class="small fw-semibold se-mono">
                                    <?= $log['from_status'] ? esc($log['from_status']) . ' &rarr; ' : '' ?><?= esc($log['to_status']) ?>
                                </span>
                                <?php if (! empty($log['note'])) : ?>
                                    <div class="small text-muted mt-1"><?= esc($log['note']) ?></div>
                                <?php endif ?>
                            </div>
                            <div class="text-end small text-muted text-nowrap">
                                <div class="se-mono"><?= esc(date('d M Y H:i', strtotime($log['created_at']))) ?></div>
                                <div><?= esc($log['actor_name'] ?? 'Sistem') ?> <?= ! empty($log['actor_role']) ? '(' . esc($log['actor_role']) . ')' : '' ?></div>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="se-panel p-4 mb-4">
            <h2 class="h6 fw-bold mb-3">Verifikasi Pembayaran</h2>
            <div class="mb-2 d-flex justify-content-between align-items-center">
                <span class="text-muted small">Status</span>
                <?= payment_status_badge($payStatus) ?>
            </div>
            <div class="mb-2 d-flex justify-content-between small">
                <span class="text-muted">Metode</span>
                <span class="fw-medium"><?= esc($order['payment_method'] ?? '-') ?></span>
            </div>
            <div class="mb-3 d-flex justify-content-between small">
                <span class="text-muted">Nominal</span>
                <span class="se-price"><?= format_rupiah($order['payment_amount'] ?? $order['total']) ?></span>
            </div>

            <?php if (! empty($order['proof_file'])) : ?>
                <div class="mb-3">
                    <div class="small text-muted mb-1">Bukti Pembayaran:</div>
                    <a href="<?= base_url('/payments/proof/' . $order['id']) ?>" target="_blank" rel="noopener">
                        <img src="<?= base_url('/payments/proof/' . $order['id']) ?>" alt="Bukti Pembayaran" width="500" height="320"
                             class="img-fluid rounded border w-100" style="max-height: 240px; object-fit: contain; background: var(--se-subtle);">
                    </a>
                </div>
            <?php else : ?>
                <div class="rounded-3 p-3 small text-muted mb-3" style="background-color: var(--se-subtle); border: 1px solid var(--se-border);">
                    Customer belum mengunggah bukti pembayaran.
                </div>
            <?php endif ?>

            <?php if (! empty($order['verified_at'])) : ?>
                <div class="small text-muted mb-2">
                    Diproses oleh: <strong><?= esc($order['verifier_name'] ?? 'Admin') ?></strong><br>
                    Waktu: <span class="se-mono"><?= esc(date('d M Y H:i', strtotime($order['verified_at']))) ?> WIB</span>
                </div>
            <?php endif ?>

            <?php if (! empty($order['rejection_reason'])) : ?>
                <div class="se-alert se-alert-danger mb-3">
                    <strong>Alasan Penolakan:</strong> <?= esc($order['rejection_reason']) ?>
                </div>
            <?php endif ?>

            <?php if ($role === 'admin' && $payStatus === 'submitted' && ! in_array($ordStatus, ['completed', 'cancelled'], true)) : ?>
                <hr>
                <form action="<?= base_url('/admin/orders/' . $order['id'] . '/verify-payment') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label for="verify_note" class="form-label">Catatan Verifikasi</label>
                        <textarea id="verify_note" name="note" rows="2" class="form-control form-control-sm" placeholder="Opsional jika setuju, disarankan isi jika menolak..."></textarea>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" name="decision" value="verified" class="btn btn-se-primary btn-sm">
                            <i class="ti ti-circle-check"></i>
                            <span>Setujui Pembayaran</span>
                        </button>
                        <button type="submit" name="decision" value="rejected" class="btn btn-se-secondary btn-sm text-danger">
                            <i class="ti ti-circle-x"></i>
                            <span>Tolak Bukti Pembayaran</span>
                        </button>
                    </div>
                </form>
            <?php elseif ($role === 'operator' && $payStatus !== 'verified') : ?>
                <div class="se-alert se-alert-warning mb-0">
                    Verifikasi pembayaran hanya dapat dilakukan oleh Administrator.
                </div>
            <?php endif ?>
        </div>

        <div class="se-panel p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Pemrosesan &amp; Pengiriman</h2>
                <?= shipment_status_badge((string) ($order['shipment_status'] ?? 'pending')) ?>
            </div>

            <?php if (in_array($ordStatus, ['completed', 'cancelled'], true)) : ?>
                <div class="small text-muted mb-2">
                    Kurir: <strong><?= esc($order['courier'] ?? '-') ?></strong><br>
                    No. Resi: <strong class="se-mono"><?= esc($order['tracking_number'] ?? '-') ?></strong>
                </div>
                <div class="rounded-3 p-3 small text-muted" style="background-color: var(--se-subtle); border: 1px solid var(--se-border);">
                    Pesanan berstatus final (<?= esc(order_status_meta($ordStatus)['label']) ?>). Pesanan yang sudah dibayar tidak dapat dihapus secara fisik.
                </div>
            <?php else : ?>
                <form action="<?= base_url('/admin/orders/' . $order['id'] . '/fulfillment') ?>" method="post" data-se-loading>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="order_status" class="form-label">Status Pesanan</label>
                        <select id="order_status" name="order_status" class="form-select form-select-sm" required>
                            <option value="<?= esc($ordStatus, 'attr') ?>" selected>
                                <?= esc(order_status_meta($ordStatus)['label']) ?> (Saat Ini)
                            </option>
                            <?php foreach ($allowedNext as $nextSt) : ?>
                                <?php
                                if ($role === 'operator' && in_array($nextSt, ['cancelled', 'pending_payment', 'waiting_verification'], true)) {
                                    continue;
                                }
                                if (in_array($nextSt, ['processing', 'shipped', 'completed'], true) && $payStatus !== 'verified') {
                                    continue;
                                }
                                ?>
                                <option value="<?= esc($nextSt, 'attr') ?>"><?= esc(order_status_meta($nextSt)['label']) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="courier" class="form-label">Kurir Ekspedisi</label>
                        <select id="courier" name="courier" class="form-select form-select-sm">
                            <option value="">Pilih Kurir</option>
                            <?php $curCourier = old('courier', $order['courier'] ?? ''); ?>
                            <?php foreach ($couriers as $c) : ?>
                                <option value="<?= esc($c, 'attr') ?>" <?= $curCourier === $c ? 'selected' : '' ?>><?= esc($c) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tracking_number" class="form-label">Nomor Resi</label>
                        <input type="text" id="tracking_number" name="tracking_number" class="form-control form-control-sm se-mono"
                               value="<?= esc(old('tracking_number', $order['tracking_number'] ?? '')) ?>"
                               placeholder="Contoh: JNE20261105001">
                    </div>

                    <div class="mb-3">
                        <label for="shipment_status" class="form-label">Status Pengiriman</label>
                        <?php $curShip = old('shipment_status', $order['shipment_status'] ?? 'pending'); ?>
                        <select id="shipment_status" name="shipment_status" class="form-select form-select-sm">
                            <?php foreach (['pending', 'packed', 'shipped', 'delivered'] as $ss) : ?>
                                <option value="<?= $ss ?>" <?= $curShip === $ss ? 'selected' : '' ?>>
                                    <?= esc(shipment_status_meta($ss)['label']) ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="fulfill_note" class="form-label">Catatan Perubahan</label>
                        <input type="text" id="fulfill_note" name="note" class="form-control form-control-sm" placeholder="Contoh: Paket diserahkan ke kurir">
                    </div>

                    <button type="submit" class="btn btn-se-primary btn-sm w-100" data-loading-text="Menyimpan...">
                        <i class="ti ti-device-floppy"></i>
                        <span>Simpan Pembaruan</span>
                    </button>
                </form>
            <?php endif ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
