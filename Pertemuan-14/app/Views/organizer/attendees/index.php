<?= $this->extend('layouts/organizer') ?>

<?= $this->section('content') ?>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px;">
    <div>
        <h1 style="margin:0; font-size:1.45rem;">Kelola Peserta Event</h1>
        <p style="margin:4px 0 0; color:var(--text-muted); font-size:0.88rem;">Daftar pemegang E-Ticket dan status kehadiran (check-in) pada event konser Anda.</p>
    </div>
    <form method="get" action="<?= base_url('/organizer/peserta') ?>" style="display:flex; gap:8px; flex-wrap:wrap;">
        <input type="text" name="q" value="<?= esc($q) ?>" class="form-control" style="width:200px;" placeholder="Cari nama / email / kode...">
        <select name="event_id" class="form-control" style="width:220px;">
            <option value="">Semua Event Saya</option>
            <?php foreach ($events as $ev): ?>
                <option value="<?= esc($ev['id']) ?>" <?= (int) $eventFilter === (int) $ev['id'] ? 'selected' : '' ?>><?= esc($ev['title']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="status" class="form-control" style="width:150px;">
            <option value="">Semua Status</option>
            <option value="valid" <?= $statusFilter === 'valid' ? 'selected' : '' ?>>Belum Check-In</option>
            <option value="used" <?= $statusFilter === 'used' ? 'selected' : '' ?>>Sudah Hadir</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode E-Ticket</th>
                    <th>Nama &amp; Email Peserta</th>
                    <th>Event &amp; Kategori</th>
                    <th>Gate</th>
                    <th>Status Kehadiran</th>
                    <th>Waktu Check-In</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($attendees)): ?>
                    <tr><td colspan="6" style="text-align:center; padding:26px; color:var(--text-muted);">Belum ada peserta terdaftar.</td></tr>
                <?php else: ?>
                    <?php foreach ($attendees as $at): ?>
                        <tr>
                            <td><code><strong><?= esc($at['ticket_code']) ?></strong></code></td>
                            <td>
                                <strong><?= esc($at['holder_name']) ?></strong>
                                <div style="font-size:0.78rem; color:var(--text-muted);"><?= esc($at['holder_email']) ?></div>
                            </td>
                            <td>
                                <strong><?= esc($at['event_title']) ?></strong>
                                <div style="font-size:0.78rem; color:var(--text-muted);"><?= esc($at['ticket_type_name']) ?></div>
                            </td>
                            <td><?= esc($at['gate_info'] ?: 'Gate Utama') ?></td>
                            <td>
                                <?php if ($at['status'] === 'used'): ?>
                                    <span class="badge badge-success">✓ HADIR (USED)</span>
                                <?php elseif ($at['status'] === 'valid'): ?>
                                    <span class="badge badge-info">VALID • BELUM CHECK-IN</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">REVOKED</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $at['checked_in_at'] ? esc(format_tanggal_id($at['checked_in_at'], true)) : '-' ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
