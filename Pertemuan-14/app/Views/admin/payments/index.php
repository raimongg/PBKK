<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px;">
    <div>
        <h1 style="margin:0; font-size:1.45rem;">Kelola Pembayaran</h1>
        <p style="margin:4px 0 0; color:var(--text-muted); font-size:0.88rem;">Daftar seluruh catatan pembayaran Virtual Account, QRIS, dan E-Wallet.</p>
    </div>
    <div style="display:flex; gap:8px;">
        <a href="<?= base_url('/admin/pembayaran') ?>" class="chip <?= empty($status) ? 'active' : '' ?>">Semua</a>
        <a href="<?= base_url('/admin/pembayaran?status=waiting_verification') ?>" class="chip <?= ($status ?? '') === 'waiting_verification' ? 'active' : '' ?>">Perlu Verifikasi</a>
        <a href="<?= base_url('/admin/pembayaran?status=verified') ?>" class="chip <?= ($status ?? '') === 'verified' ? 'active' : '' ?>">Terverifikasi</a>
        <a href="<?= base_url('/admin/pembayaran?status=unpaid') ?>" class="chip <?= ($status ?? '') === 'unpaid' ? 'active' : '' ?>">Belum Dibayar</a>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode Bayar &amp; Pesanan</th>
                    <th>Pemesan &amp; Acara</th>
                    <th>Metode &amp; No. VA</th>
                    <th>Nominal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($payments)): ?>
                    <tr><td colspan="6" style="text-align:center; padding:26px; color:var(--text-muted);">Belum ada data pembayaran.</td></tr>
                <?php else: ?>
                    <?php foreach ($payments as $p): $pst = payment_status_meta($p['status']); ?>
                        <tr>
                            <td>
                                <strong><?= esc($p['payment_code']) ?></strong>
                                <div style="font-size:0.78rem; color:var(--text-muted);">Order: <?= esc($p['order_code']) ?></div>
                            </td>
                            <td>
                                <strong><?= esc($p['buyer_name']) ?></strong>
                                <div style="font-size:0.78rem; color:var(--text-muted);"><?= esc($p['event_title']) ?></div>
                            </td>
                            <td>
                                <strong><?= esc(payment_method_label($p['method'])) ?></strong>
                                <div style="font-size:0.78rem; color:var(--text-muted);"><code><?= esc($p['account_number']) ?></code></div>
                            </td>
                            <td><strong><?= esc(format_rupiah($p['amount'])) ?></strong></td>
                            <td>
                                <span class="badge <?= $pst['class'] ?>"><?= esc($pst['label']) ?></span>
                                <?php if (! empty($p['proof_file'])): ?>
                                    <div style="margin-top:4px;"><a href="<?= base_url($p['proof_file']) ?>" target="_blank" style="font-size:0.78rem; color:var(--accent); font-weight:600;">Lihat Bukti ↗</a></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= base_url('/admin/transaksi/' . $p['order_id']) ?>" class="btn btn-outline btn-sm">Kelola Transaksi</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
