<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px;">
    <div>
        <h1 style="margin:0; font-size:1.45rem;">Kelola Transaksi Pemesanan</h1>
        <p style="margin:4px 0 0; color:var(--text-muted); font-size:0.88rem;">Verifikasi pembayaran manual, terbitkan E-Ticket, atau batalkan pesanan yang tidak valid.</p>
    </div>
    <form method="get" action="<?= base_url('/admin/transaksi') ?>" style="display:flex; gap:8px; flex-wrap:wrap;">
        <input type="text" name="q" value="<?= esc($q ?? '') ?>" class="form-control" style="width:220px;" placeholder="Cari kode / nama / konser...">
        <select name="status" class="form-control" style="width:190px;">
            <option value="">Semua Status</option>
            <option value="pending" <?= ($status ?? '') === 'pending' ? 'selected' : '' ?>>Menunggu Pembayaran</option>
            <option value="waiting_verification" <?= ($status ?? '') === 'waiting_verification' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
            <option value="paid" <?= ($status ?? '') === 'paid' ? 'selected' : '' ?>>Lunas</option>
            <option value="refunded" <?= ($status ?? '') === 'refunded' ? 'selected' : '' ?>>Refunded</option>
            <option value="cancelled" <?= ($status ?? '') === 'cancelled' ? 'selected' : '' ?>>Dibatalkan</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode &amp; Tanggal</th>
                    <th>Pemesan</th>
                    <th>Acara Konser</th>
                    <th>Qty &amp; Total</th>
                    <th>Metode Bayar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="7" style="text-align:center; padding:28px; color:var(--text-muted);">Belum ada data transaksi yang sesuai filter.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $ord): $st = order_status_meta($ord['status']); ?>
                        <tr>
                            <td>
                                <strong><?= esc($ord['order_code']) ?></strong>
                                <div style="font-size:0.78rem; color:var(--text-muted);"><?= esc(format_tanggal_id($ord['created_at'], true)) ?></div>
                            </td>
                            <td>
                                <strong><?= esc($ord['buyer_name']) ?></strong>
                                <div style="font-size:0.78rem; color:var(--text-muted);"><?= esc($ord['buyer_email']) ?></div>
                            </td>
                            <td>
                                <strong><?= esc($ord['event_title']) ?></strong>
                                <div style="font-size:0.78rem; color:var(--text-muted);"><?= esc(format_tanggal_id($ord['event_date'])) ?></div>
                            </td>
                            <td>
                                <strong><?= esc(format_rupiah($ord['total_amount'])) ?></strong>
                                <div style="font-size:0.78rem; color:var(--text-muted);"><?= (int) $ord['total_tickets'] ?> tiket</div>
                            </td>
                            <td><?= esc(payment_method_label($ord['payment_method'] ?? '')) ?></td>
                            <td><span class="badge <?= $st['class'] ?>"><?= esc($st['label']) ?></span></td>
                            <td>
                                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                    <a href="<?= base_url('/admin/transaksi/' . $ord['id']) ?>" class="btn btn-outline btn-sm">Detail</a>
                                    <?php if (in_array($ord['status'], ['pending', 'waiting_verification'], true)): ?>
                                        <form action="<?= base_url('/admin/transaksi/' . $ord['id'] . '/verifikasi') ?>" method="post" onsubmit="return confirm('Verifikasi pembayaran dan terbitkan E-Ticket?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-success btn-sm">Verifikasi</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
