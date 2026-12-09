<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div style="margin-bottom:20px;">
    <h1 style="margin:0; font-size:1.45rem;">Pengaturan Sistem &amp; Integrasi Eksternal</h1>
    <p style="margin:4px 0 0; color:var(--text-muted); font-size:0.88rem;">Konfigurasi biaya layanan, Payment Gateway Webhook, serta pemantauan log Email Notifikasi.</p>
</div>

<div class="grid-2" style="align-items:start;">
    <div class="card card-body">
        <h3 style="margin:0 0 14px; font-size:1.08rem;">Konfigurasi Platform &amp; Payment Gateway</h3>
        <form action="<?= base_url('/admin/pengaturan/simpan') ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Nama Platform</label>
                <input type="text" name="app_name" class="form-control" value="<?= esc($settings['app_name'] ?? 'TIKETIN') ?>">
            </div>
            <div class="grid-2" style="gap:12px;">
                <div class="form-group">
                    <label>Biaya Layanan per Tiket (Rp)</label>
                    <input type="number" name="service_fee_per_ticket" class="form-control" value="<?= esc($settings['service_fee_per_ticket'] ?? '10000') ?>">
                </div>
                <div class="form-group">
                    <label>Maksimal Biaya Layanan (Rp)</label>
                    <input type="number" name="service_fee_max" class="form-control" value="<?= esc($settings['service_fee_max'] ?? '25000') ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Mode Payment Gateway</label>
                <select name="payment_gateway_mode" class="form-control">
                    <option value="sandbox" <?= ($settings['payment_gateway_mode'] ?? 'sandbox') === 'sandbox' ? 'selected' : '' ?>>Sandbox (Simulasi / Development)</option>
                    <option value="production" <?= ($settings['payment_gateway_mode'] ?? '') === 'production' ? 'selected' : '' ?>>Production (Live)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Webhook Callback Secret Key (<code>POST /api/payment/webhook</code>)</label>
                <input type="text" name="webhook_secret" class="form-control" value="<?= esc($settings['webhook_secret'] ?? 'TIKETIN-WH-SECRET-2026') ?>">
            </div>
            <div class="form-group">
                <label>Email Pengirim Notifikasi (E-Ticket &amp; Transaksi)</label>
                <input type="email" name="email_sender" class="form-control" value="<?= esc($settings['email_sender'] ?? 'noreply@tiketin.id') ?>">
            </div>
            <button type="submit" class="btn btn-primary">Simpan Pengaturan Sistem</button>
        </form>
    </div>

    <div class="card card-body">
        <h3 style="margin:0 0 14px; font-size:1.08rem;">Log Email Notifikasi Terkirim (Terbaru)</h3>
        <?php if (empty($emailLogs)): ?>
            <p style="color:var(--text-muted); font-size:0.9rem;">Belum ada log notifikasi email.</p>
        <?php else: ?>
            <div style="display:flex; flex-direction:column; gap:10px; max-height:480px; overflow-y:auto;">
                <?php foreach ($emailLogs as $mail): ?>
                    <div style="padding:12px; border:1px solid var(--border); border-radius:10px; background:#f8fafc;">
                        <div style="display:flex; justify-content:space-between; gap:8px; margin-bottom:4px;">
                            <span class="badge badge-success"><?= esc(strtoupper($mail['type'])) ?></span>
                            <span style="font-size:0.75rem; color:var(--text-muted);"><?= esc(format_tanggal_id($mail['created_at'], true)) ?></span>
                        </div>
                        <strong style="display:block; font-size:0.86rem;"><?= esc($mail['subject']) ?></strong>
                        <div style="font-size:0.78rem; color:var(--accent); margin-bottom:4px;">Kepada: <?= esc($mail['recipient_email']) ?></div>
                        <div style="font-size:0.78rem; color:#475569; white-space:pre-line;"><?= esc($mail['body']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
