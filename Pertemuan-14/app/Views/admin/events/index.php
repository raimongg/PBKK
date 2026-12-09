<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
        <h1 style="margin:0; font-size:1.45rem;">Kelola Acara Konser &amp; Pertunjukan</h1>
        <p style="margin:4px 0 0; color:var(--text-muted); font-size:0.88rem;">Tambah, ubah, dan kelola jadwal serta ketersediaan konser di platform TIKETIN.</p>
    </div>
    <a href="<?= base_url('/admin/acara/tambah') ?>" class="btn btn-primary">+ Tambah Acara Baru</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Acara &amp; Penampil</th>
                    <th>Jenis</th>
                    <th>Jadwal &amp; Venue</th>
                    <th>Kuota / Terjual</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $ev): ?>
                    <tr>
                        <td>
                            <div style="display:flex; align-items:center; gap:12px;">
                                <img src="<?= base_url($ev['poster'] ?: 'assets/img/posters/concert-1.jpg') ?>"
                                     alt="" style="width:64px; height:42px; object-fit:cover; border-radius:8px; flex-shrink:0;">
                                <div>
                                    <strong><?= esc($ev['title']) ?></strong>
                                    <?php if ((int) $ev['is_featured'] === 1): ?>
                                        <span class="badge badge-warning" style="margin-left:6px;">Unggulan</span>
                                    <?php endif; ?>
                                    <div style="font-size:0.8rem; color:var(--text-muted);"><?= esc($ev['performers']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-primary"><?= esc($ev['sub_type']) ?></span>
                            <div style="font-size:0.76rem; color:var(--text-muted); margin-top:3px;"><?= esc($ev['category_name']) ?></div>
                        </td>
                        <td>
                            <strong><?= esc(format_tanggal_id($ev['event_date'])) ?></strong>
                            <div style="font-size:0.8rem; color:var(--text-muted);"><?= esc($ev['venue_name']) ?>, <?= esc($ev['city']) ?></div>
                        </td>
                        <td>
                            <strong><?= (int) $ev['total_sold'] ?> / <?= (int) $ev['total_quota'] ?></strong>
                            <div style="font-size:0.78rem; color:var(--text-muted);">Mulai <?= esc(format_rupiah($ev['min_price'])) ?></div>
                        </td>
                        <td>
                            <?php
                            $sClass = match ($ev['status']) {
                                'published' => 'badge-success',
                                'draft'     => 'badge-warning',
                                'ended'     => 'badge-neutral',
                                default     => 'badge-danger',
                            };
                            ?>
                            <span class="badge <?= $sClass ?>"><?= esc(strtoupper($ev['status'])) ?></span>
                        </td>
                        <td>
                            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                <a href="<?= base_url('/admin/tiket?event_id=' . $ev['id']) ?>" class="btn btn-soft btn-sm">Tiket</a>
                                <a href="<?= base_url('/admin/acara/edit/' . $ev['id']) ?>" class="btn btn-outline btn-sm">Edit</a>
                                <form action="<?= base_url('/admin/acara/hapus/' . $ev['id']) ?>" method="post" onsubmit="return confirm('Hapus acara ini beserta kategori tiketnya?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
