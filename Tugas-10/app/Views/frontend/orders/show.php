<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<?php
$payStatus = (string) ($order['payment_status'] ?? 'unpaid');
$ordStatus = (string) $order['order_status'];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('/orders') ?>" class="btn btn-se-secondary btn-sm">Kembali ke Riwayat</a>
        <a href="<?= base_url('/orders/' . $order['id'] . '/invoice') ?>" class="btn btn-se-secondary btn-sm">
            <i class="ti ti-printer" aria-hidden="true"></i>
            <span>Cetak Invoice</span>
        </a>
    </div>
    <div class="d-flex gap-2">
        <?= payment_status_badge($payStatus) ?>
        <?= order_status_badge($ordStatus) ?>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="se-panel overflow-hidden mb-4">
            <div class="p-4 border-bottom">
                <h1 class="h5 fw-bold mb-1 se-mono"><?= esc($order['order_number']) ?></h1>
                <div class="small text-muted">Tanggal Pesan: <?= esc(date('d M Y, H:i', strtotime($order['order_date']))) ?> WIB</div>
            </div>
            <div class="p-4">
                <div class="table-responsive mb-3">
                    <table class="table align-middle mb-0">
                        <thead>
                        <tr>
                            <th>Produk (Harga Saat Transaksi)</th>
                            <th class="text-end">Harga</th>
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
                            <td colspan="3" class="text-end fw-bold">Total Pembayaran</td>
                            <td class="text-end se-price fs-5" style="color: var(--se-accent-ink);"><?= format_rupiah($order['total']) ?></td>
                        </tr>
                        </tfoot>
                    </table>
                </div>

                <?php if (! empty($order['notes'])) : ?>
                    <div class="se-subtle-box p-3 small">
                        <strong>Catatan Anda:</strong> <?= esc($order['notes']) ?>
                    </div>
                <?php endif ?>
            </div>
        </div>

        <div class="se-panel p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Informasi Pengiriman</h2>
                <?= shipment_status_badge((string) ($order['shipment_status'] ?? 'pending')) ?>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="small text-muted fw-semibold mb-1">Alamat Tujuan</div>
                    <div class="fw-semibold"><?= esc($order['recipient_name']) ?> <span class="se-mono fw-normal small text-muted">(<?= esc($order['recipient_phone']) ?>)</span></div>
                    <div class="small"><?= esc($order['shipping_address']) ?></div>
                    <div class="small text-muted"><?= esc($order['city']) ?>, <?= esc($order['province']) ?> <?= esc($order['postal_code']) ?></div>
                </div>
                <div class="col-md-6">
                    <div class="small text-muted fw-semibold mb-1">Ekspedisi &amp; Resi</div>
                    <div class="small">Kurir: <strong><?= esc($order['courier'] ?? 'Belum ditentukan') ?></strong></div>
                    <div class="small">No. Resi: <strong class="se-mono"><?= esc($order['tracking_number'] ?? '-') ?></strong></div>
                    <?php if (! empty($order['shipped_at'])) : ?>
                        <div class="small text-muted">Dikirim: <?= esc(date('d M Y H:i', strtotime($order['shipped_at']))) ?> WIB</div>
                    <?php endif ?>
                    <?php if (! empty($order['delivered_at'])) : ?>
                        <div class="small" style="color: var(--se-success);">Diterima: <?= esc(date('d M Y H:i', strtotime($order['delivered_at']))) ?> WIB</div>
                    <?php endif ?>
                </div>
            </div>

            <?php if ($ordStatus === 'shipped') : ?>
                <hr>
                <form action="<?= base_url('/orders/' . $order['id'] . '/complete') ?>" method="post" onsubmit="return confirm('Konfirmasi bahwa pesanan sudah Anda terima dengan baik?');">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-se-primary btn-sm">Konfirmasi Pesanan Diterima</button>
                </form>
            <?php endif ?>
        </div>

        <div class="se-panel p-4">
            <h2 class="h6 fw-bold mb-3">Riwayat Status Pesanan</h2>
            <?php if (empty($order['logs'])) : ?>
                <p class="small text-muted mb-0">Belum ada riwayat status.</p>
            <?php else : ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($order['logs'] as $log) : ?>
                        <div class="d-flex justify-content-between align-items-start gap-2 pb-2 border-bottom">
                            <div>
                                <span class="se-badge se-badge-neutral text-uppercase me-1"><?= esc($log['entity_type']) ?></span>
                                <span class="small fw-semibold se-mono"><?= esc($log['to_status']) ?></span>
                                <?php if (! empty($log['note'])) : ?>
                                    <div class="small text-muted mt-1"><?= esc($log['note']) ?></div>
                                <?php endif ?>
                            </div>
                            <span class="small se-mono text-muted text-nowrap"><?= esc(date('d M Y H:i', strtotime($log['created_at']))) ?></span>
                        </div>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="se-panel p-4">
            <h2 class="h6 fw-bold mb-3">Pembayaran Manual</h2>
            <div class="mb-3">
                <div class="small text-muted mb-1">Status Pembayaran</div>
                <?= payment_status_badge($payStatus) ?>
            </div>

            <?php if ($payStatus === 'rejected' && ! empty($order['rejection_reason'])) : ?>
                <div class="se-alert se-alert-danger mb-3" role="alert">
                    <strong>Bukti Pembayaran Ditolak:</strong><br>
                    <?= esc($order['rejection_reason']) ?><br>
                    Silakan unggah ulang bukti transfer yang benar.
                </div>
            <?php endif ?>

            <?php if (in_array($ordStatus, ['pending_payment', 'waiting_verification'], true) && $payStatus !== 'verified') : ?>
                <div class="se-subtle-box p-3 mb-3 small">
                    <div class="fw-semibold mb-2">Instruksi Transfer</div>
                    <div class="mb-2">Transfer tepat sebesar <strong class="se-price" style="color: var(--se-accent-ink);"><?= format_rupiah($order['total']) ?></strong> ke salah satu rekening berikut:</div>
                    <?php foreach ($bankAccounts as $bank) : ?>
                        <div class="border-top pt-2 mt-2">
                            <div class="fw-semibold"><?= esc($bank['bank']) ?></div>
                            <div class="se-mono"><?= esc($bank['account_number']) ?></div>
                            <div class="text-muted">a.n. <?= esc($bank['account_name']) ?></div>
                        </div>
                    <?php endforeach ?>
                </div>

                <form action="<?= base_url('/orders/' . $order['id'] . '/payment') ?>" method="post" enctype="multipart/form-data" data-se-loading>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="method" class="form-label">Metode Transfer</label>
                        <select id="method" name="method" class="form-select form-select-sm">
                            <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                            <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                            <option value="Transfer Bank Lainnya">Transfer Bank Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="proof_file" class="form-label">Bukti Transfer (JPG/PNG/WEBP, maks. 2 MB)</label>
                        <input type="file" id="proof_file" name="proof_file" class="form-control form-control-sm" required accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    </div>
                    <button type="submit" class="btn btn-se-primary btn-sm w-100" data-loading-text="Mengunggah...">
                        <?= ! empty($order['proof_file']) ? 'Unggah Ulang Bukti' : 'Kirim Bukti Pembayaran' ?>
                    </button>
                </form>
            <?php endif ?>

            <?php if (! empty($order['proof_file'])) : ?>
                <hr>
                <div class="small text-muted mb-2">Bukti Pembayaran Terunggah:</div>
                <a href="<?= base_url('/payments/proof/' . $order['id']) ?>" target="_blank" rel="noopener">
                    <img src="<?= base_url('/payments/proof/' . $order['id']) ?>" alt="Bukti Pembayaran" width="500" height="320"
                         class="img-fluid rounded border w-100" style="max-height: 220px; object-fit: contain; background: var(--se-subtle);">
                </a>
            <?php endif ?>

            <?php if ($ordStatus === 'pending_payment' && $payStatus !== 'verified') : ?>
                <hr>
                <form action="<?= base_url('/orders/' . $order['id'] . '/cancel') ?>" method="post" onsubmit="return confirm('Batalkan pesanan ini? Stok produk akan dikembalikan.');">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-se-secondary btn-sm w-100 text-danger">Batalkan Pesanan</button>
                </form>
            <?php endif ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
