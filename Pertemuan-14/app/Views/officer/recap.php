<?= $this->extend('layouts/officer') ?>

<?= $this->section('content') ?>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
        <h1 style="margin:0; font-size:1.45rem;">Rekap Kehadiran Peserta di Lokasi</h1>
        <p style="margin:4px 0 0; color:var(--text-muted); font-size:0.88rem;">Pantau jumlah peserta yang telah berhasil check-in di gerbang setiap konser &amp; pertunjukan.</p>
    </div>
    <a href="<?= base_url('/officer') ?>" class="btn btn-primary btn-sm">← Kembali ke Scan QR</a>
</div>

<div class="grid-3" style="margin-bottom:22px;">
    <div class="kpi-card" style="border-left:4px solid var(--accent);">
        <div class="kpi-label">Total E-Ticket Terbit</div>
        <div class="kpi-value"><?= number_format($totalIssued) ?> tiket</div>
    </div>
    <div class="kpi-card" style="border-left:4px solid var(--success);">
        <div class="kpi-label">Sudah Hadir (Check-In / Used)</div>
        <div class="kpi-value" style="color:var(--success);"><?= number_format($totalCheckedIn) ?> orang</div>
    </div>
    <div class="kpi-card" style="border-left:4px solid var(--info);">
        <div class="kpi-label">Tingkat Kehadiran</div>
        <div class="kpi-value"><?= $totalIssued > 0 ? round(($totalCheckedIn / $totalIssued) * 100) : 0 ?>%</div>
    </div>
</div>

<div class="card" style="margin-bottom:22px;">
    <div class="card-body">
        <h3 style="margin:0 0 12px; font-size:1.08rem;">Rekap Kehadiran per Event Konser</h3>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Acara Konser</th>
                        <th>Jadwal &amp; Lokasi</th>
                        <th>E-Ticket Terbit</th>
                        <th>Sudah Hadir</th>
                        <th>Belum Hadir</th>
                        <th>Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recap as $r): ?>
                        <?php
                        $issued  = (int) $r['total_issued'];
                        $in      = (int) $r['total_checked_in'];
                        $waiting = max(0, $issued - $in);
                        $pct     = $issued > 0 ? round(($in / $issued) * 100) : 0;
                        ?>
                        <tr>
                            <td><strong><?= esc($r['title']) ?></strong></td>
                            <td><?= esc(format_tanggal_id($r['event_date'])) ?> • <?= esc($r['venue_name']) ?></td>
                            <td><strong><?= $issued ?></strong></td>
                            <td><span class="badge badge-success"><?= $in ?> hadir</span></td>
                            <td><span class="badge badge-neutral"><?= $waiting ?> menunggu</span></td>
                            <td><strong><?= $pct ?>%</strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
