<?= $this->extend('layouts/organizer') ?>

<?= $this->section('content') ?>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px;">
    <div>
        <h1 style="margin:0; font-size:1.45rem;">Buat &amp; Kelola Event Saya</h1>
        <p style="margin:4px 0 0; color:var(--text-muted); font-size:0.88rem;">Daftar konser &amp; pertunjukan yang Anda selenggarakan di TIKETIN.</p>
    </div>
    <a href="<?= base_url('/organizer/acara/tambah') ?>" class="btn btn-primary">+ Buat Event Baru</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Acara &amp; Penampil</th>
                    <th>Jadwal &amp; Lokasi</th>
                    <th>Kuota / Terjual</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($events)): ?>
                    <tr><td colspan="5" style="text-align:center; padding:28px; color:var(--text-muted);">Belum ada event. Klik "+ Buat Event Baru" untuk memulai.</td></tr>
                <?php else: ?>
                    <?php foreach ($events as $ev): ?>
                        <tr>
                            <td>
                                <strong><?= esc($ev['title']) ?></strong>
                                <div style="font-size:0.8rem; color:var(--text-muted);"><?= esc($ev['sub_type']) ?> • <?= esc($ev['performers']) ?></div>
                            </td>
                            <td>
                                <strong><?= esc(format_tanggal_id($ev['event_date'])) ?></strong>
                                <div style="font-size:0.8rem; color:var(--text-muted);"><?= esc($ev['venue_name']) ?>, <?= esc($ev['city']) ?></div>
                            </td>
                            <td><strong><?= (int) $ev['total_sold'] ?> / <?= (int) $ev['total_quota'] ?></strong></td>
                            <td><span class="badge <?= $ev['status'] === 'published' ? 'badge-success' : 'badge-warning' ?>"><?= esc(strtoupper($ev['status'])) ?></span></td>
                            <td>
                                <div style="display:flex; gap:6px;">
                                    <a href="<?= base_url('/organizer/tiket?event_id=' . $ev['id']) ?>" class="btn btn-soft btn-sm">Atur Tiket</a>
                                    <a href="<?= base_url('/organizer/peserta?event_id=' . $ev['id']) ?>" class="btn btn-outline btn-sm">Peserta</a>
                                    <a href="<?= base_url('/organizer/acara/edit/' . $ev['id']) ?>" class="btn btn-outline btn-sm">Edit</a>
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
