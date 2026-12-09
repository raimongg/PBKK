<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div style="margin-bottom:20px;">
    <h1 style="margin:0; font-size:1.45rem;">Verifikasi Event Organizer</h1>
    <p style="margin:4px 0 0; color:var(--text-muted); font-size:0.88rem;">Tinjau dan setujui akun Event Organizer agar dapat mempublikasikan konser &amp; pertunjukan di katalog TIKETIN.</p>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Brand / Nama Organizer</th>
                    <th>Penanggung Jawab &amp; Kontak</th>
                    <th>Total Event</th>
                    <th>Status Verifikasi</th>
                    <th>Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($organizers)): ?>
                    <tr><td colspan="5" style="text-align:center; padding:26px; color:var(--text-muted);">Belum ada akun Organizer terdaftar.</td></tr>
                <?php else: ?>
                    <?php foreach ($organizers as $org): $st = organizer_status_meta($org['organizer_status'] ?? 'pending'); ?>
                        <tr>
                            <td><strong><?= esc($org['organizer_name'] ?: $org['name']) ?></strong></td>
                            <td>
                                <strong><?= esc($org['name']) ?></strong>
                                <div style="font-size:0.8rem; color:var(--text-muted);"><?= esc($org['email']) ?> • <?= esc($org['phone'] ?: '-') ?></div>
                            </td>
                            <td><strong><?= (int) $org['total_events'] ?></strong> event</td>
                            <td><span class="badge <?= $st['class'] ?>"><?= esc($st['label']) ?></span></td>
                            <td>
                                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                    <?php if (($org['organizer_status'] ?? '') !== 'verified'): ?>
                                        <form action="<?= base_url('/admin/organizer/' . $org['id'] . '/status') ?>" method="post">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="organizer_status" value="verified">
                                            <button type="submit" class="btn btn-success btn-sm">✓ Verifikasi / Setujui</button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if (($org['organizer_status'] ?? '') !== 'rejected'): ?>
                                        <form action="<?= base_url('/admin/organizer/' . $org['id'] . '/status') ?>" method="post">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="organizer_status" value="rejected">
                                            <button type="submit" class="btn btn-danger btn-sm">✕ Tolak</button>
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
