<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="section" style="padding-top:34px;">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Pesanan, E-Ticket &amp; Notifikasi Email Saya</h2>
                <p>Kelola riwayat pemesanan tiket konser, buka E-Ticket QR Code, dan pantau email notifikasi.</p>
            </div>
            <a href="<?= base_url('/konser') ?>" class="btn btn-primary btn-sm">+ Cari Event Konser Lain</a>
        </div>

        <!-- E-Ticket Aktif -->
        <div class="card" style="margin-bottom:24px;">
            <div class="card-body">
                <h3 style="margin:0 0 14px; font-size:1.15rem;">E-Ticket Saya (<?= count($etickets) ?>)</h3>
                <?php if (empty($etickets)): ?>
                    <p style="margin:0; color:var(--text-muted); font-size:0.9rem;">Belum ada E-Ticket. E-Ticket otomatis diterbitkan setelah pembayaran terverifikasi.</p>
                <?php else: ?>
                    <div class="grid-2" style="gap:16px;">
                        <?php foreach ($etickets as $tk): ?>
                            <div style="border:1.5px solid var(--border); border-radius:14px; padding:16px; display:flex; justify-content:space-between; align-items:center; gap:14px; background:var(--bg-ground);">
                                <div>
                                    <div style="display:flex; gap:8px; align-items:center; margin-bottom:6px;">
                                        <code style="font-weight:800; color:var(--accent); background:var(--accent-soft); padding:3px 8px; border-radius:6px;"><?= esc($tk['ticket_code']) ?></code>
                                        <?php if ($tk['status'] === 'valid'): ?>
                                            <span class="badge badge-success">VALID • SIAP DIGUNAKAN</span>
                                        <?php elseif ($tk['status'] === 'used'): ?>
                                            <span class="badge badge-neutral">USED (CHECKED-IN)</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">REVOKED</span>
                                        <?php endif; ?>
                                    </div>
                                    <strong style="display:block; font-size:1rem;"><?= esc($tk['event_title']) ?></strong>
                                    <div style="font-size:0.84rem; color:var(--text-muted);">
                                        <?= esc($tk['ticket_type_name']) ?> • <?= esc(format_tanggal_id($tk['event_date'])) ?> (<?= esc($tk['start_time']) ?> WIB)
                                    </div>
                                    <div style="font-size:0.82rem; color:var(--text-muted);"><?= esc($tk['venue_name']) ?> | <?= esc($tk['gate_info'] ?: 'Gate Utama') ?></div>
                                </div>
                                <a href="<?= base_url('/eticket/' . $tk['ticket_code']) ?>" class="btn btn-primary btn-sm">Buka QR</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Riwayat Transaksi -->
        <div class="card" style="margin-bottom:24px;">
            <div class="card-body">
                <h3 style="margin:0 0 14px; font-size:1.15rem;">Riwayat Pemesanan</h3>
                <?php if (empty($orders)): ?>
                    <div style="text-align:center; padding:34px 16px;">
                        <p style="color:var(--text-muted); margin:0 0 14px;">Anda belum memiliki transaksi pemesanan tiket.</p>
                        <a href="<?= base_url('/konser') ?>" class="btn btn-primary">Cari Event Sekarang</a>
                    </div>
                <?php else: ?>
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Kode Pesanan</th>
                                    <th>Acara Konser</th>
                                    <th>Tiket</th>
                                    <th>Total Bayar</th>
                                    <th>Metode</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $ord): $st = order_status_meta($ord['status']); ?>
                                    <tr>
                                        <td>
                                            <strong><?= esc($ord['order_code']) ?></strong>
                                            <div style="font-size:0.78rem; color:var(--text-muted);"><?= esc(format_tanggal_id($ord['created_at'], true)) ?></div>
                                        </td>
                                        <td>
                                            <strong><?= esc($ord['event_title']) ?></strong>
                                            <div style="font-size:0.8rem; color:var(--text-muted);"><?= esc(format_tanggal_id($ord['event_date'])) ?> • <?= esc($ord['city']) ?></div>
                                        </td>
                                        <td><strong><?= (int) $ord['total_tickets'] ?></strong> tiket</td>
                                        <td><strong><?= esc(format_rupiah($ord['total_amount'])) ?></strong></td>
                                        <td><?= esc(payment_method_label($ord['payment_method'] ?? '')) ?></td>
                                        <td><span class="badge <?= $st['class'] ?>"><?= esc($st['label']) ?></span></td>
                                        <td>
                                            <a href="<?= base_url('/pesanan/' . $ord['id']) ?>" class="btn btn-outline btn-sm">
                                                <?= $ord['status'] === 'pending' ? 'Bayar Sekarang' : 'Detail' ?>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Notifikasi Email Terkirim -->
        <?php if (! empty($emailLogs)): ?>
            <div class="card card-body">
                <h3 style="margin:0 0 12px; font-size:1.1rem;">Riwayat Email Notifikasi (E-Ticket &amp; Transaksi)</h3>
                <?php foreach ($emailLogs as $mail): ?>
                    <div style="padding:12px 14px; border:1px solid var(--border); border-radius:12px; background:#f8fafc; margin-bottom:10px;">
                        <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:8px;">
                            <strong><?= esc($mail['subject']) ?></strong>
                            <span style="font-size:0.78rem; color:var(--text-muted);"><?= esc(format_tanggal_id($mail['created_at'], true)) ?></span>
                        </div>
                        <div style="font-size:0.82rem; color:#475569; margin-top:4px; white-space:pre-line;"><?= esc($mail['body']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
