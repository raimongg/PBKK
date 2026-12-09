<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$st      = order_status_meta($order['status']);
$payment = $order['payment'] ?? null;
?>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
        <a href="<?= base_url('/admin/transaksi') ?>" style="font-size:0.86rem; color:var(--accent); font-weight:600;">← Kembali ke Daftar Transaksi</a>
        <h1 style="margin:6px 0 0; font-size:1.5rem;">Transaksi <?= esc($order['order_code']) ?></h1>
    </div>
    <span class="badge <?= $st['class'] ?>" style="font-size:0.9rem; padding:7px 14px;"><?= esc($st['label']) ?></span>
</div>

<div class="detail-layout">
    <div>
        <div class="card card-body" style="margin-bottom:20px;">
            <h3 style="margin:0 0 12px; font-size:1.08rem;">Data Pemesan &amp; Konser</h3>
            <div class="grid-2" style="gap:12px; font-size:0.9rem;">
                <div>
                    <div style="font-size:0.78rem; color:var(--text-muted);">Pemesan</div>
                    <strong><?= esc($order['buyer_name']) ?></strong>
                    <div style="font-size:0.82rem; color:var(--text-muted);"><?= esc($order['buyer_email']) ?> • <?= esc($order['buyer_phone']) ?></div>
                </div>
                <div>
                    <div style="font-size:0.78rem; color:var(--text-muted);">Acara Konser</div>
                    <strong><?= esc($order['event_title']) ?></strong>
                    <div style="font-size:0.82rem; color:var(--text-muted);"><?= esc(format_tanggal_id($order['event_date'])) ?> • <?= esc($order['venue_name']) ?></div>
                </div>
            </div>
        </div>

        <div class="card card-body" style="margin-bottom:20px;">
            <h3 style="margin:0 0 12px; font-size:1.08rem;">Item Tiket</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Kategori Tiket</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th style="text-align:right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order['items'] as $it): ?>
                        <tr>
                            <td><strong><?= esc($it['ticket_name']) ?></strong></td>
                            <td><?= esc(format_rupiah($it['unit_price'])) ?></td>
                            <td><?= (int) $it['quantity'] ?></td>
                            <td style="text-align:right;"><?= esc(format_rupiah($it['subtotal'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align:right; color:var(--text-muted);">Biaya Layanan</td>
                        <td style="text-align:right;"><?= esc(format_rupiah($order['service_fee'])) ?></td>
                    </tr>
                    <tr>
                        <td colspan="3" style="text-align:right; font-weight:800;">Total Transaksi</td>
                        <td style="text-align:right; font-weight:800; color:var(--accent);"><?= esc(format_rupiah($order['total_amount'])) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <?php if (! empty($order['etickets'])): ?>
            <div class="card card-body">
                <h3 style="margin:0 0 12px; font-size:1.08rem;">E-Ticket Diterbitkan (<?= count($order['etickets']) ?>)</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode E-Ticket</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Check-In</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['etickets'] as $et): ?>
                            <tr>
                                <td><code><strong><?= esc($et['ticket_code']) ?></strong></code></td>
                                <td><?= esc($et['ticket_type_name']) ?></td>
                                <td>
                                    <span class="badge <?= $et['status'] === 'valid' ? 'badge-success' : ($et['status'] === 'used' ? 'badge-neutral' : 'badge-danger') ?>">
                                        <?= esc(strtoupper($et['status'])) ?>
                                    </span>
                                </td>
                                <td><?= $et['checked_in_at'] ? esc(format_tanggal_id($et['checked_in_at'], true)) : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div>
        <div class="card card-body">
            <h3 style="margin:0 0 12px; font-size:1.08rem;">Verifikasi Pembayaran &amp; Refund</h3>
            <?php if ($payment): ?>
                <?php $pst = payment_status_meta($payment['status']); ?>
                <div style="font-size:0.88rem; background:#f8fafc; padding:14px; border-radius:12px; border:1px solid var(--border); margin-bottom:16px;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                        <span style="color:var(--text-muted);">Kode Pembayaran</span>
                        <strong><?= esc($payment['payment_code']) ?></strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                        <span style="color:var(--text-muted);">Metode</span>
                        <strong><?= esc(payment_method_label($payment['method'])) ?></strong>
                    </div>
                    <?php if (! empty($payment['gateway_ref'])): ?>
                        <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                            <span style="color:var(--text-muted);">Ref. Gateway</span>
                            <code><?= esc($payment['gateway_ref']) ?></code>
                        </div>
                    <?php endif; ?>
                    <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                        <span style="color:var(--text-muted);">Status</span>
                        <span class="badge <?= $pst['class'] ?>"><?= esc($pst['label']) ?></span>
                    </div>
                    <?php if (! empty($payment['proof_file'])): ?>
                        <div style="margin-top:10px; padding-top:10px; border-top:1px dashed var(--border);">
                            <a href="<?= base_url($payment['proof_file']) ?>" target="_blank" class="btn btn-soft btn-sm btn-block">Lihat Bukti Transfer ↗</a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if (in_array($order['status'], ['pending', 'waiting_verification'], true)): ?>
                <form action="<?= base_url('/admin/transaksi/' . $order['id'] . '/verifikasi') ?>" method="post" style="margin-bottom:14px;">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label>Catatan Verifikasi</label>
                        <input type="text" name="admin_note" class="form-control" value="Pembayaran terverifikasi oleh Admin">
                    </div>
                    <button type="submit" class="btn btn-success btn-block">✓ Verifikasi Lunas &amp; Terbitkan E-Ticket</button>
                </form>

                <form action="<?= base_url('/admin/transaksi/' . $order['id'] . '/tolak') ?>" method="post" onsubmit="return confirm('Tolak pembayaran dan kembalikan kuota tiket?');">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label>Alasan Penolakan / Pembatalan</label>
                        <input type="text" name="reason" class="form-control" placeholder="Contoh: Nominal transfer tidak sesuai">
                    </div>
                    <button type="submit" class="btn btn-danger btn-block">✕ Tolak &amp; Kembalikan Kuota</button>
                </form>

            <?php elseif ($order['status'] === 'paid'): ?>
                <div class="alert alert-success" style="font-size:0.86rem;">
                    Transaksi lunas pada <strong><?= esc(format_tanggal_id($order['paid_at'], true)) ?></strong>.
                </div>

                <!-- Modul Kelola Refund (Sesuai Diagram Admin) -->
                <div style="border:1.5px solid #fde68a; background:#fffbeb; border-radius:12px; padding:14px;">
                    <strong style="display:block; font-size:0.92rem; color:#92400e; margin-bottom:6px;">Kelola Refund Transaksi</strong>
                    <p style="margin:0 0 12px; font-size:0.8rem; color:#78350f;">Memproses refund akan mengembalikan kuota tiket, menonaktifkan (revoke) semua E-Ticket pesanan ini, dan mengirim email notifikasi refund. Hanya berlaku jika belum ada tiket yang Check-In.</p>
                    <form action="<?= base_url('/admin/transaksi/' . $order['id'] . '/refund') ?>" method="post" onsubmit="return confirm('Proses REFUND untuk transaksi ini? E-Ticket akan dinonaktifkan.');">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <label>Alasan Refund</label>
                            <input type="text" name="refund_reason" class="form-control" placeholder="Contoh: Permintaan pembatalan H-7 / jadwal berubah" required>
                        </div>
                        <button type="submit" class="btn btn-warning btn-block">Proses Refund Dana (<?= esc(format_rupiah($order['total_amount'])) ?>)</button>
                    </form>
                </div>

            <?php elseif ($order['status'] === 'refunded'): ?>
                <div class="alert alert-warning" style="margin-bottom:0; font-size:0.86rem;">
                    <strong>Transaksi Sudah Di-Refund</strong> pada <?= esc(format_tanggal_id($order['refunded_at'], true)) ?>.<br>
                    Alasan: <?= esc($order['refund_reason'] ?: '-') ?>
                </div>
            <?php else: ?>
                <div class="alert alert-danger" style="margin-bottom:0; font-size:0.86rem;">
                    Transaksi berstatus <strong><?= esc($st['label']) ?></strong>.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
