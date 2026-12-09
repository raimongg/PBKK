<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$st      = order_status_meta($order['status']);
$payment = $order['payment'] ?? null;
$stepNum = match ($order['status']) {
    'paid'                 => 6,
    'waiting_verification' => 5,
    default                => 4,
};
?>
<section class="section" style="padding-top:26px;">
    <div class="container">
        <?= view('partials/customer_stepper', ['step' => $stepNum]) ?>

        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
            <div>
                <a href="<?= base_url('/pesanan') ?>" style="font-size:0.86rem; color:var(--accent); font-weight:600;">← Kembali ke Daftar Pesanan</a>
                <h1 style="margin:6px 0 0; font-size:1.65rem;">Pesanan <?= esc($order['order_code']) ?></h1>
            </div>
            <span class="badge <?= $st['class'] ?>" style="font-size:0.88rem; padding:7px 14px;"><?= esc($st['label']) ?></span>
        </div>

        <div class="detail-layout">
            <!-- Kiri: Rincian Konser, Item, E-Ticket, & Email Notifikasi -->
            <div>
                <div class="card card-body" style="margin-bottom:20px;">
                    <h3 style="margin:0 0 12px; font-size:1.1rem;">Informasi Konser &amp; Pemesan</h3>
                    <div class="grid-2" style="gap:14px; font-size:0.9rem;">
                        <div>
                            <div style="font-size:0.78rem; color:var(--text-muted);">Acara</div>
                            <strong><?= esc($order['event_title']) ?></strong>
                            <div style="font-size:0.82rem; color:var(--text-muted);"><?= esc($order['performers']) ?></div>
                        </div>
                        <div>
                            <div style="font-size:0.78rem; color:var(--text-muted);">Jadwal &amp; Lokasi</div>
                            <strong><?= esc(format_tanggal_id($order['event_date'])) ?> (<?= esc($order['start_time']) ?> WIB)</strong>
                            <div style="font-size:0.82rem; color:var(--text-muted);"><?= esc($order['venue_name']) ?>, <?= esc($order['city']) ?></div>
                        </div>
                        <div>
                            <div style="font-size:0.78rem; color:var(--text-muted);">Pemesan</div>
                            <strong><?= esc($order['buyer_name']) ?></strong>
                        </div>
                        <div>
                            <div style="font-size:0.78rem; color:var(--text-muted);">Kontak &amp; Email E-Ticket</div>
                            <strong><?= esc($order['buyer_email']) ?></strong> • <?= esc($order['buyer_phone']) ?>
                        </div>
                    </div>
                </div>

                <div class="card card-body" style="margin-bottom:20px;">
                    <h3 style="margin:0 0 12px; font-size:1.1rem;">Rincian Tiket Dipesan</h3>
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Kategori Tiket</th>
                                    <th>Harga Satuan</th>
                                    <th>Jumlah</th>
                                    <th style="text-align:right;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order['items'] as $item): ?>
                                    <tr>
                                        <td>
                                            <strong><?= esc($item['ticket_name']) ?></strong>
                                            <?php if (! empty($item['gate_info'])): ?>
                                                <div style="font-size:0.78rem; color:var(--text-muted);"><?= esc($item['gate_info']) ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= esc(format_rupiah($item['unit_price'])) ?></td>
                                        <td><?= (int) $item['quantity'] ?>x</td>
                                        <td style="text-align:right;"><strong><?= esc(format_rupiah($item['subtotal'])) ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" style="text-align:right; color:var(--text-muted);">Subtotal Tiket</td>
                                    <td style="text-align:right;"><?= esc(format_rupiah($order['subtotal'])) ?></td>
                                </tr>
                                <tr>
                                    <td colspan="3" style="text-align:right; color:var(--text-muted);">Biaya Layanan</td>
                                    <td style="text-align:right;"><?= esc(format_rupiah($order['service_fee'])) ?></td>
                                </tr>
                                <tr>
                                    <td colspan="3" style="text-align:right; font-weight:800; font-size:1.05rem;">Total Pembayaran</td>
                                    <td style="text-align:right; font-weight:800; font-size:1.1rem; color:var(--accent);"><?= esc(format_rupiah($order['total_amount'])) ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Step 6: E-Ticket Terbit -->
                <?php if (! empty($order['etickets'])): ?>
                    <div class="card card-body" style="border:2px solid var(--success); margin-bottom:20px;">
                        <h3 style="margin:0 0 8px; font-size:1.15rem; color:var(--success);">✓ Langkah 6 | E-Ticket Anda Siap Digunakan (<?= count($order['etickets']) ?>)</h3>
                        <p style="margin:0 0 14px; font-size:0.88rem; color:var(--text-muted);">Tunjukkan E-Ticket (QR Code) kepada <strong>Ticket Officer</strong> di gerbang venue saat check-in.</p>
                        <div style="display:flex; flex-direction:column; gap:10px;">
                            <?php foreach ($order['etickets'] as $idx => $et): ?>
                                <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; padding:12px 14px; border:1px solid var(--border); border-radius:12px; background:#f8fafc;">
                                    <div>
                                        <span class="badge badge-primary">Tiket #<?= $idx + 1 ?></span>
                                        <strong style="margin-left:8px;"><?= esc($et['ticket_code']) ?></strong>
                                        <div style="font-size:0.83rem; color:var(--text-muted); margin-top:4px;">
                                            <?= esc($et['ticket_type_name']) ?> • <?= esc($et['gate_info'] ?: 'Gate Utama') ?> • Pemegang: <?= esc($et['holder_name']) ?>
                                        </div>
                                    </div>
                                    <a href="<?= base_url('/eticket/' . $et['ticket_code']) ?>" class="btn btn-success btn-sm">Buka QR E-Ticket</a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Pratinjau Notifikasi Email (Integrasi Email E-Ticket & Transaksi) -->
                <?php if (! empty($emailLogs)): ?>
                    <div class="card card-body">
                        <h3 style="margin:0 0 12px; font-size:1.08rem;">Notifikasi Email Terkirim (<?= count($emailLogs) ?>)</h3>
                        <?php foreach ($emailLogs as $mail): ?>
                            <div style="background:#f8fafc; border:1px solid var(--border); border-radius:12px; padding:14px; margin-bottom:10px;">
                                <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:6px;">
                                    <strong style="font-size:0.9rem;"><?= esc($mail['subject']) ?></strong>
                                    <span class="badge badge-success">Terkirim ke <?= esc($mail['recipient_email']) ?></span>
                                </div>
                                <pre style="margin:0; white-space:pre-wrap; font-family:inherit; font-size:0.82rem; color:#475569;"><?= esc($mail['body']) ?></pre>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Kanan: Step 4 & 5 Payment Gateway + Webhook Callback -->
            <div>
                <div class="card card-body">
                    <h3 style="margin:0 0 12px; font-size:1.15rem;">Modul Pembayaran &amp; Verifikasi</h3>

                    <?php if ($payment): ?>
                        <?php $pst = payment_status_meta($payment['status']); ?>
                        <div style="background:#f8fafc; border:1px solid var(--border); border-radius:12px; padding:14px; margin-bottom:16px; font-size:0.88rem;">
                            <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                                <span style="color:var(--text-muted);">Kode Bayar</span>
                                <strong><?= esc($payment['payment_code']) ?></strong>
                            </div>
                            <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                                <span style="color:var(--text-muted);">Kanal Pembayaran</span>
                                <strong><?= esc(payment_method_label($payment['method'])) ?></strong>
                            </div>
                            <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                                <span style="color:var(--text-muted);">No. VA / Rekening</span>
                                <code style="font-weight:700; color:var(--accent);"><?= esc($payment['account_number']) ?></code>
                            </div>
                            <?php if (! empty($payment['gateway_ref'])): ?>
                                <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                                    <span style="color:var(--text-muted);">Ref. Payment Gateway</span>
                                    <code><?= esc($payment['gateway_ref']) ?></code>
                                </div>
                            <?php endif; ?>
                            <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                                <span style="color:var(--text-muted);">Nominal</span>
                                <strong style="font-size:1rem;"><?= esc(format_rupiah($payment['amount'])) ?></strong>
                            </div>
                            <div style="display:flex; justify-content:space-between;">
                                <span style="color:var(--text-muted);">Status Verifikasi</span>
                                <span class="badge <?= $pst['class'] ?>"><?= esc($pst['label']) ?></span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($order['status'] === 'pending'): ?>
                        <div class="alert alert-info" style="font-size:0.84rem;">
                            <strong>Langkah 4 → 5 (Integrasi Payment Gateway):</strong> Selesaikan pembayaran sebelum <strong><?= esc(format_tanggal_id($order['expires_at'], true)) ?></strong>.
                        </div>

                        <!-- Opsi A: Simulasi Payment Gateway Webhook Callback Nyata (/api/payment/webhook) -->
                        <div style="border:1.5px solid var(--accent); background:var(--accent-soft); border-radius:12px; padding:14px; margin-bottom:16px;">
                            <strong style="display:block; font-size:0.9rem; color:var(--accent); margin-bottom:6px;">Simulasi Payment Gateway (Webhook / Callback)</strong>
                            <p style="margin:0 0 12px; font-size:0.8rem; color:var(--text-muted);">Mengirim notifikasi callback JSON ke endpoint <code>POST /api/payment/webhook</code> untuk memverifikasi pembayaran &amp; menerbitkan E-Ticket otomatis.</p>
                            <button type="button" id="btnWebhookPay" onclick="triggerGatewayWebhook()" class="btn btn-accent btn-block">
                                Bayar via Payment Gateway &amp; Kirim Webhook →
                            </button>
                            <div id="webhookStatus" style="margin-top:8px; font-size:0.82rem;"></div>

                            <form action="<?= base_url('/pesanan/' . $order['id'] . '/bayar') ?>" method="post" style="margin-top:8px;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="payment_mode" value="instant">
                                <button type="submit" class="btn btn-soft btn-sm btn-block">Atau Konfirmasi Instan (Mode Form)</button>
                            </form>
                        </div>

                        <div style="text-align:center; font-size:0.8rem; color:var(--text-muted); margin:14px 0;">- atau Transfer Bank Manual (Verifikasi Admin) -</div>

                        <form action="<?= base_url('/pesanan/' . $order['id'] . '/bayar') ?>" method="post" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <input type="hidden" name="payment_mode" value="manual">
                            <div class="form-group">
                                <label>Ganti Metode Pembayaran (Opsional)</label>
                                <select name="method" class="form-control">
                                    <?php $curMethod = $payment['method'] ?? 'va_bca'; ?>
                                    <option value="va_bca" <?= $curMethod === 'va_bca' ? 'selected' : '' ?>>Virtual Account (BCA)</option>
                                    <option value="va_mandiri" <?= $curMethod === 'va_mandiri' ? 'selected' : '' ?>>Virtual Account (Mandiri)</option>
                                    <option value="qris" <?= $curMethod === 'qris' ? 'selected' : '' ?>>QRIS</option>
                                    <option value="ewallet_gopay" <?= $curMethod === 'ewallet_gopay' ? 'selected' : '' ?>>E-Wallet (GoPay)</option>
                                    <option value="ewallet_ovo" <?= $curMethod === 'ewallet_ovo' ? 'selected' : '' ?>>E-Wallet (OVO)</option>
                                    <option value="bank_transfer" <?= $curMethod === 'bank_transfer' ? 'selected' : '' ?>>Transfer Bank (Manual)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Upload Bukti Transfer (JPG/PNG/PDF)</label>
                                <input type="file" name="proof_file" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf">
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Kirim Bukti Transfer Bank</button>
                        </form>

                        <hr style="border:none; border-top:1px solid var(--border); margin:16px 0;">

                        <form action="<?= base_url('/pesanan/' . $order['id'] . '/batal') ?>" method="post" onsubmit="return confirm('Batalkan pesanan ini dan kembalikan kuota tiket?');">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline btn-block" style="color:var(--danger); border-color:#fecaca;">Batalkan Pesanan</button>
                        </form>

                    <?php elseif ($order['status'] === 'waiting_verification'): ?>
                        <div class="alert alert-warning" style="margin-bottom:0;">
                            Bukti pembayaran telah dikirim. Menunggu verifikasi Admin untuk penerbitan E-Ticket &amp; Email Notifikasi.
                        </div>
                    <?php elseif ($order['status'] === 'paid'): ?>
                        <div class="alert alert-success" style="margin-bottom:12px;">
                            ✓ <strong>Pembayaran Terverifikasi</strong> pada <?= esc(format_tanggal_id($order['paid_at'], true)) ?>.
                        </div>
                        <?php if (! empty($payment['webhook_payload'])): ?>
                            <div style="font-size:0.78rem; color:var(--text-muted);">
                                <strong>Log Callback Webhook:</strong>
                                <pre style="margin:6px 0 0; padding:10px; background:#0f172a; color:#a7f3d0; border-radius:10px; overflow:auto; font-size:0.74rem;"><?= esc($payment['webhook_payload']) ?></pre>
                            </div>
                        <?php endif; ?>
                    <?php elseif ($order['status'] === 'refunded'): ?>
                        <div class="alert alert-warning" style="margin-bottom:0;">
                            <strong>Dana Telah Di-Refund</strong> pada <?= esc(format_tanggal_id($order['refunded_at'], true)) ?>.<br>
                            Alasan: <?= esc($order['refund_reason'] ?: '-') ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-danger" style="margin-bottom:0;">
                            Pesanan telah dibatalkan dan kuota tiket telah dikembalikan.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if ($order['status'] === 'pending'): ?>
<script>
async function triggerGatewayWebhook() {
    const btn = document.getElementById('btnWebhookPay');
    const out = document.getElementById('webhookStatus');
    btn.disabled = true;
    btn.textContent = 'Memproses Callback Payment Gateway...';
    try {
        const res = await fetch(<?= json_encode(base_url('/api/payment/webhook')) ?>, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Webhook-Secret': <?= json_encode($webhookSecret ?? 'TIKETIN-WH-SECRET-2026') ?>
            },
            body: JSON.stringify({
                order_code: <?= json_encode($order['order_code']) ?>,
                channel: <?= json_encode(strtoupper($payment['method'] ?? 'QRIS')) ?>,
                status: 'PAID'
            })
        });
        const data = await res.json();
        if (data.ok) {
            out.innerHTML = '<span style="color:#059669; font-weight:700;">✓ ' + data.message + ' Memuat E-Ticket...</span>';
            setTimeout(() => window.location.reload(), 700);
        } else {
            out.innerHTML = '<span style="color:#dc2626;">Gagal: ' + (data.message || 'Error') + '</span>';
            btn.disabled = false;
            btn.textContent = 'Bayar via Payment Gateway & Kirim Webhook →';
        }
    } catch (err) {
        out.innerHTML = '<span style="color:#dc2626;">Gagal menghubungi endpoint webhook.</span>';
        btn.disabled = false;
        btn.textContent = 'Bayar via Payment Gateway & Kirim Webhook →';
    }
}
</script>
<?php endif; ?>
<?= $this->endSection() ?>
