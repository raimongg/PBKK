<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
        <h1 style="margin:0; font-size:1.45rem;">Kelola Pengguna &amp; Peran (4 Role TIKETIN)</h1>
        <p style="margin:4px 0 0; color:var(--text-muted); font-size:0.88rem;">Kelola seluruh akun Customer, Organizer, Ticket Officer, dan Admin beserta status aktifnya.</p>
    </div>
    <a href="<?= base_url('/admin/organizer') ?>" class="btn btn-primary btn-sm">Verifikasi Akun Organizer →</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama &amp; Kontak</th>
                    <th>Peran (Role)</th>
                    <th>Aktivitas / Info</th>
                    <th>Status Akun</th>
                    <th>Ubah Peran &amp; Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): $rm = role_meta($u['role']); ?>
                    <tr>
                        <td>
                            <strong><?= esc($u['name']) ?></strong>
                            <div style="font-size:0.8rem; color:var(--text-muted);"><?= esc($u['email']) ?> • <?= esc($u['phone'] ?: '-') ?></div>
                        </td>
                        <td>
                            <span class="badge <?= $rm['class'] ?>"><?= esc($rm['label']) ?></span>
                            <?php if ($u['role'] === 'organizer'): $os = organizer_status_meta($u['organizer_status'] ?? 'pending'); ?>
                                <div style="margin-top:4px;"><span class="badge <?= $os['class'] ?>"><?= esc($os['label']) ?></span></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($u['role'] === 'organizer'): ?>
                                <strong><?= esc($u['organizer_name'] ?: '-') ?></strong>
                                <div style="font-size:0.78rem; color:var(--text-muted);">Event Organizer</div>
                            <?php else: ?>
                                <strong><?= (int) $u['total_orders'] ?></strong> pesanan
                                <div style="font-size:0.8rem; color:var(--text-muted);">Lunas: <?= esc(format_rupiah($u['total_spent'])) ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?= (int) $u['is_active'] === 1 ? 'badge-success' : 'badge-danger' ?>">
                                <?= (int) $u['is_active'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                            </span>
                        </td>
                        <td>
                            <?php if ((int) $u['id'] === (int) session()->get('user_id')): ?>
                                <span style="font-size:0.8rem; color:var(--text-muted);">Akun Anda</span>
                            <?php else: ?>
                                <div style="display:flex; gap:6px; flex-wrap:wrap; align-items:center;">
                                    <form action="<?= base_url('/admin/pengguna/' . $u['id'] . '/role') ?>" method="post" style="display:inline-flex; gap:4px;">
                                        <?= csrf_field() ?>
                                        <select name="role" class="form-control" style="width:135px; padding:5px 8px; font-size:0.8rem;">
                                            <option value="customer" <?= $u['role'] === 'customer' ? 'selected' : '' ?>>Customer</option>
                                            <option value="organizer" <?= $u['role'] === 'organizer' ? 'selected' : '' ?>>Organizer</option>
                                            <option value="officer" <?= $u['role'] === 'officer' ? 'selected' : '' ?>>Ticket Officer</option>
                                            <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                        </select>
                                        <button type="submit" class="btn btn-soft btn-sm">Ubah</button>
                                    </form>
                                    <form action="<?= base_url('/admin/pengguna/' . $u['id'] . '/toggle') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline btn-sm">
                                            <?= (int) $u['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>
                                        </button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
