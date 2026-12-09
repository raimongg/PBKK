<?= $this->extend('layouts/organizer') ?>

<?= $this->section('content') ?>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px;">
    <div>
        <h1 style="margin:0; font-size:1.45rem;">Laporan Penjualan &amp; Kehadiran Event</h1>
        <p style="margin:4px 0 0; color:var(--text-muted); font-size:0.88rem;">Rekap omzet, tiket terjual, dan kehadiran peserta per acara.</p>
    </div>
    <div class="no-print" style="display:flex; gap:8px;">
        <a href="<?= base_url('/organizer/laporan/export-csv') ?>" class="btn btn-success btn-sm">Export CSV</a>
        <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">Cetak Laporan</button>
    </div>
</div>

<div class="grid-3" style="margin-bottom:20px;">
    <div class="kpi-card" style="border-left:4px solid var(--accent);">
        <div class="kpi-label">Total Pendapatan Event</div>
        <div class="kpi-value" style="color:var(--accent);"><?= esc(format_rupiah($grandRevenue)) ?></div>
    </div>
    <div class="kpi-card" style="border-left:4px solid var(--info);">
        <div class="kpi-label">Total Tiket Terjual</div>
        <div class="kpi-value"><?= number_format($grandTickets) ?> tiket</div>
    </div>
    <div class="kpi-card" style="border-left:4px solid var(--success);">
        <div class="kpi-label">Total Peserta Hadir</div>
        <div class="kpi-value"><?= number_format($grandCheckin) ?> orang</div>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Event Konser</th>
                    <th>Tanggal</th>
                    <th>Transaksi Lunas</th>
                    <th>Tiket Terjual</th>
                    <th>Hadir (Check-In)</th>
                    <th style="text-align:right;">Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($summary as $s): ?>
                    <tr>
                        <td><strong><?= esc($s['title']) ?></strong> <span class="badge badge-primary" style="margin-left:4px;"><?= esc($s['sub_type']) ?></span></td>
                        <td><?= esc(format_tanggal_id($s['event_date'])) ?></td>
                        <td><?= (int) $s['paid_orders'] ?></td>
                        <td><strong><?= (int) $s['tickets_sold'] ?></strong></td>
                        <td><span class="badge badge-success"><?= (int) $s['checked_in'] ?> hadir</span></td>
                        <td style="text-align:right;"><strong><?= esc(format_rupiah($s['revenue'])) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
