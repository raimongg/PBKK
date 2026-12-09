<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px;">
    <div>
        <h1 style="margin:0; font-size:1.45rem;">Laporan Penjualan Tiket Konser &amp; Pertunjukan</h1>
        <p style="margin:4px 0 0; color:var(--text-muted); font-size:0.88rem;">Rekapitulasi omzet transaksi lunas per acara dan per periode tanggal.</p>
    </div>
    <div class="no-print" style="display:flex; gap:8px;">
        <a href="<?= base_url('/admin/laporan/export-csv?start_date=' . urlencode($startDate) . '&end_date=' . urlencode($endDate) . '&event_id=' . urlencode((string) $eventId)) ?>" class="btn btn-success btn-sm">Export CSV (Excel)</a>
        <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">Cetak Laporan</button>
    </div>
</div>

<!-- Filter -->
<form method="get" action="<?= base_url('/admin/laporan') ?>" class="card card-body no-print" style="margin-bottom:20px;">
    <div style="display:grid; grid-template-columns: 1fr 1fr 1.5fr auto auto; gap:12px; align-items:end;">
        <div class="form-group" style="margin:0;">
            <label>Tanggal Mulai</label>
            <input type="date" name="start_date" value="<?= esc($startDate) ?>" class="form-control">
        </div>
        <div class="form-group" style="margin:0;">
            <label>Tanggal Akhir</label>
            <input type="date" name="end_date" value="<?= esc($endDate) ?>" class="form-control">
        </div>
        <div class="form-group" style="margin:0;">
            <label>Filter Acara Konser</label>
            <select name="event_id" class="form-control">
                <option value="">Semua Acara Konser &amp; Pertunjukan</option>
                <?php foreach ($events as $ev): ?>
                    <option value="<?= esc($ev['id']) ?>" <?= (int) $eventId === (int) $ev['id'] ? 'selected' : '' ?>><?= esc($ev['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Terapkan Filter</button>
        <a href="<?= base_url('/admin/laporan') ?>" class="btn btn-outline">Reset</a>
    </div>
</form>

<!-- Ringkasan KPI Laporan -->
<div class="grid-3" style="margin-bottom:22px;">
    <div class="kpi-card" style="border-left:4px solid var(--accent);">
        <div class="kpi-label">Total Pendapatan Bersih (Lunas)</div>
        <div class="kpi-value" style="color:var(--accent);"><?= esc(format_rupiah($grandRevenue)) ?></div>
    </div>
    <div class="kpi-card" style="border-left:4px solid var(--success);">
        <div class="kpi-label">Total Tiket Terjual</div>
        <div class="kpi-value"><?= number_format($grandTickets) ?> tiket</div>
    </div>
    <div class="kpi-card" style="border-left:4px solid var(--info);">
        <div class="kpi-label">Jumlah Transaksi Lunas</div>
        <div class="kpi-value"><?= number_format($grandOrders) ?> transaksi</div>
    </div>
</div>

<!-- Rekap Per Acara -->
<div class="card" style="margin-bottom:22px;">
    <div class="card-body">
        <h3 style="margin:0 0 12px; font-size:1.08rem;">Rekap Penjualan per Acara</h3>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Acara Konser / Pertunjukan</th>
                        <th>Jenis</th>
                        <th>Tanggal Acara</th>
                        <th>Transaksi Lunas</th>
                        <th>Tiket Terjual</th>
                        <th style="text-align:right;">Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($summaryByEvent)): ?>
                        <tr><td colspan="6" style="text-align:center; color:var(--text-muted);">Belum ada penjualan lunas pada periode ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($summaryByEvent as $sum): ?>
                            <tr>
                                <td><strong><?= esc($sum['event_title']) ?></strong> (<?= esc($sum['city']) ?>)</td>
                                <td><span class="badge badge-primary"><?= esc($sum['sub_type']) ?></span></td>
                                <td><?= esc(format_tanggal_id($sum['event_date'])) ?></td>
                                <td><?= (int) $sum['total_orders'] ?></td>
                                <td><strong><?= (int) $sum['tickets_sold'] ?></strong> tiket</td>
                                <td style="text-align:right;"><strong><?= esc(format_rupiah($sum['total_revenue'])) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Detail Transaksi Lunas -->
<div class="card">
    <div class="card-body">
        <h3 style="margin:0 0 12px; font-size:1.08rem;">Rincian Transaksi Lunas</h3>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Waktu Lunas</th>
                        <th>Acara</th>
                        <th>Pemesan</th>
                        <th>Qty</th>
                        <th style="text-align:right;">Total Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($paidOrders)): ?>
                        <tr><td colspan="6" style="text-align:center; color:var(--text-muted);">Tidak ada transaksi lunas pada filter yang dipilih.</td></tr>
                    <?php else: ?>
                        <?php foreach ($paidOrders as $po): ?>
                            <tr>
                                <td><strong><?= esc($po['order_code']) ?></strong></td>
                                <td><?= esc(format_tanggal_id($po['paid_at'] ?: $po['created_at'], true)) ?></td>
                                <td><?= esc($po['event_title']) ?></td>
                                <td><?= esc($po['buyer_name']) ?></td>
                                <td><?= (int) $po['total_tickets'] ?></td>
                                <td style="text-align:right;"><strong><?= esc(format_rupiah($po['total_amount'])) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
