<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:22px;">
    <div>
        <h1 style="margin:0; font-size:1.55rem;">Ringkasan Operasional TIKETIN</h1>
        <p style="margin:4px 0 0; color:var(--text-muted); font-size:0.9rem;">Pantau penjualan tiket konser &amp; pertunjukan, verifikasi pembayaran, dan tingkat check-in secara real-time.</p>
    </div>
    <div style="display:flex; gap:10px;">
        <a href="<?= base_url('/admin/acara/tambah') ?>" class="btn btn-primary btn-sm">+ Tambah Konser Baru</a>
        <a href="<?= base_url('/admin/laporan') ?>" class="btn btn-outline btn-sm">Lihat Laporan Penjualan</a>
    </div>
</div>

<!-- KPI Cards -->
<div class="grid-4" style="margin-bottom:24px;">
    <div class="kpi-card" style="border-left:4px solid var(--accent);">
        <div class="kpi-label">Total Pendapatan (Lunas)</div>
        <div class="kpi-value" style="color:var(--accent);"><?= esc(format_rupiah($totalRevenue)) ?></div>
        <div class="kpi-sub"><?= $paidOrders ?> transaksi terverifikasi</div>
    </div>
    <div class="kpi-card" style="border-left:4px solid var(--success);">
        <div class="kpi-label">Tiket Terjual &amp; Check-In</div>
        <div class="kpi-value"><?= number_format($ticketsSold) ?> <span style="font-size:0.95rem; font-weight:600; color:var(--text-muted);">tiket</span></div>
        <div class="kpi-sub"><?= $eticketsCheckedIn ?> / <?= $eticketsTotal ?> E-Ticket sudah check-in</div>
    </div>
    <div class="kpi-card" style="border-left:4px solid var(--warning);">
        <div class="kpi-label">Perlu Verifikasi Bayar</div>
        <div class="kpi-value" style="color:var(--warning);"><?= $pendingVerif ?></div>
        <div class="kpi-sub"><a href="<?= base_url('/admin/transaksi?status=waiting_verification') ?>" style="color:var(--accent); font-weight:600;">Proses verifikasi →</a></div>
    </div>
    <div class="kpi-card" style="border-left:4px solid var(--info);">
        <div class="kpi-label">Konser Aktif &amp; Pengguna</div>
        <div class="kpi-value"><?= $totalEvents ?> <span style="font-size:0.95rem; font-weight:600; color:var(--text-muted);">acara</span></div>
        <div class="kpi-sub"><?= $totalUsers ?> akun pembeli terdaftar</div>
    </div>
</div>

<div class="grid-2" style="align-items:start;">
    <!-- Transaksi Terbaru -->
    <div class="card">
        <div class="card-body">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                <h3 style="margin:0; font-size:1.08rem;">Transaksi Terbaru</h3>
                <a href="<?= base_url('/admin/transaksi') ?>" style="font-size:0.84rem; color:var(--accent); font-weight:600;">Lihat Semua →</a>
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode &amp; Pemesan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentOrders)): ?>
                            <tr><td colspan="4" style="text-align:center; color:var(--text-muted);">Belum ada transaksi.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentOrders as $ord): $st = order_status_meta($ord['status']); ?>
                                <tr>
                                    <td>
                                        <strong><?= esc($ord['order_code']) ?></strong>
                                        <div style="font-size:0.8rem; color:var(--text-muted);"><?= esc($ord['buyer_name']) ?> • <?= esc($ord['event_title']) ?></div>
                                    </td>
                                    <td><strong><?= esc(format_rupiah($ord['total_amount'])) ?></strong></td>
                                    <td><span class="badge <?= $st['class'] ?>"><?= esc($st['label']) ?></span></td>
                                    <td><a href="<?= base_url('/admin/transaksi/' . $ord['id']) ?>" class="btn btn-outline btn-sm">Kelola</a></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Keterisian Kuota Konser -->
    <div class="card">
        <div class="card-body">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                <h3 style="margin:0; font-size:1.08rem;">Okupansi Tiket Konser &amp; Pertunjukan</h3>
                <a href="<?= base_url('/admin/tiket') ?>" style="font-size:0.84rem; color:var(--accent); font-weight:600;">Kelola Kuota →</a>
            </div>
            <div style="display:flex; flex-direction:column; gap:14px;">
                <?php foreach ($eventPerformance as $ep): ?>
                    <?php
                    $quota = max(1, (int) $ep['total_quota']);
                    $sold  = (int) $ep['total_sold'];
                    $pct   = min(100, round(($sold / $quota) * 100));
                    ?>
                    <div>
                        <div style="display:flex; justify-content:space-between; font-size:0.88rem; margin-bottom:5px;">
                            <strong><?= esc($ep['title']) ?></strong>
                            <span style="color:var(--text-muted); font-weight:600;"><?= $sold ?> / <?= (int) $ep['total_quota'] ?> (<?= $pct ?>%)</span>
                        </div>
                        <div style="height:9px; background:#e2e8f0; border-radius:999px; overflow:hidden;">
                            <div style="width:<?= $pct ?>%; height:100%; background:var(--accent); border-radius:999px;"></div>
                        </div>
                        <div style="font-size:0.78rem; color:var(--text-muted); margin-top:3px;">
                            <?= esc($ep['sub_type']) ?> • <?= esc(format_tanggal_id($ep['event_date'])) ?> • <?= esc($ep['city']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
