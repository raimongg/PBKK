<?= $this->extend('layouts/organizer') ?>

<?= $this->section('content') ?>
<?php $orgSt = organizer_status_meta($orgUser['organizer_status'] ?? 'pending'); ?>
<?php if (($orgUser['organizer_status'] ?? '') !== 'verified'): ?>
    <div class="alert alert-warning">
        <strong>Status Organizer: <?= esc($orgSt['label']) ?>.</strong>
        Anda tetap dapat membuat draft event, namun publikasi event ke katalog publik memerlukan verifikasi oleh <strong>Admin TIKETIN</strong>.
    </div>
<?php endif; ?>

<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:22px;">
    <div>
        <h1 style="margin:0; font-size:1.5rem;">Dashboard Event Organizer</h1>
        <p style="margin:4px 0 0; color:var(--text-muted); font-size:0.9rem;">
            Promotor: <strong><?= esc($orgUser['organizer_name'] ?: $orgUser['name']) ?></strong>
            <span class="badge <?= $orgSt['class'] ?>" style="margin-left:6px;"><?= esc($orgSt['label']) ?></span>
        </p>
    </div>
    <a href="<?= base_url('/organizer/acara/tambah') ?>" class="btn btn-primary btn-sm">+ Buat Event Konser Baru</a>
</div>

<div class="grid-4" style="margin-bottom:24px;">
    <div class="kpi-card" style="border-left:4px solid var(--accent);">
        <div class="kpi-label">Total Event Saya</div>
        <div class="kpi-value"><?= count($events) ?> <span style="font-size:0.9rem; color:var(--text-muted);">acara</span></div>
    </div>
    <div class="kpi-card" style="border-left:4px solid var(--success);">
        <div class="kpi-label">Pendapatan Lunas</div>
        <div class="kpi-value" style="color:var(--accent);"><?= esc(format_rupiah($totalRevenue)) ?></div>
    </div>
    <div class="kpi-card" style="border-left:4px solid var(--info);">
        <div class="kpi-label">Tiket Terjual</div>
        <div class="kpi-value"><?= number_format($ticketsSold) ?> <span style="font-size:0.9rem; color:var(--text-muted);">tiket</span></div>
    </div>
    <div class="kpi-card" style="border-left:4px solid var(--warning);">
        <div class="kpi-label">Peserta Hadir (Check-In)</div>
        <div class="kpi-value"><?= number_format($checkedIn) ?> <span style="font-size:0.9rem; color:var(--text-muted);">peserta</span></div>
    </div>
</div>

<div class="card card-body">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
        <h3 style="margin:0; font-size:1.08rem;">Transaksi Terbaru Event Anda</h3>
        <a href="<?= base_url('/organizer/peserta') ?>" style="font-size:0.84rem; color:var(--accent); font-weight:600;">Kelola Peserta →</a>
    </div>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Pembeli</th>
                    <th>Event</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentOrders)): ?>
                    <tr><td colspan="5" style="text-align:center; color:var(--text-muted);">Belum ada transaksi untuk event Anda.</td></tr>
                <?php else: ?>
                    <?php foreach ($recentOrders as $ord): $st = order_status_meta($ord['status']); ?>
                        <tr>
                            <td><strong><?= esc($ord['order_code']) ?></strong></td>
                            <td><?= esc($ord['buyer_name']) ?> <div style="font-size:0.78rem; color:var(--text-muted);"><?= esc($ord['buyer_email']) ?></div></td>
                            <td><?= esc($ord['event_title']) ?></td>
                            <td><strong><?= esc(format_rupiah($ord['total_amount'])) ?></strong></td>
                            <td><span class="badge <?= $st['class'] ?>"><?= esc($st['label']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
