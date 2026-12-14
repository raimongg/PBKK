<?php $pageHeading = 'Kelola Pengguna & Role'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="fo-surface p-3 mb-3">
  <div class="row g-2 align-items-center">
    <div class="col-lg-9">
      <form action="<?= site_url('admin/users') ?>" method="get" class="row g-2">
        <div class="col-md-5">
          <input type="text" name="q" class="form-control form-control-sm" value="<?= esc((string) $keyword) ?>" placeholder="Cari nama, email, atau no. HP..." aria-label="Cari pengguna">
        </div>
        <div class="col-md-4">
          <select name="role" class="form-select form-select-sm" aria-label="Filter role">
            <option value="">Semua Role</option>
            <option value="admin" <?= $activeRole === 'admin' ? 'selected' : '' ?>>Admin</option>
            <option value="kasir" <?= $activeRole === 'kasir' ? 'selected' : '' ?>>Kasir / Staff</option>
            <option value="customer" <?= $activeRole === 'customer' ? 'selected' : '' ?>>Customer</option>
          </select>
        </div>
        <div class="col-md-3 d-flex gap-1">
          <button type="submit" class="btn btn-sm btn-outline-brand flex-grow-1">Filter</button>
          <a href="<?= site_url('admin/users') ?>" class="btn btn-sm btn-ghost">Reset</a>
        </div>
      </form>
    </div>
    <div class="col-lg-3 text-lg-end">
      <a href="<?= site_url('admin/users/create') ?>" class="btn btn-sm btn-brand">
        <i class="ti ti-user-plus"></i><span>Tambah User</span>
      </a>
    </div>
  </div>
</div>

<div class="fo-surface overflow-hidden">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0 small">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Email &amp; No. HP</th>
          <th class="text-center">Role</th>
          <th class="text-center">Status</th>
          <th class="text-end" style="width:160px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td class="fw-semibold"><?= esc($u['nama']) ?></td>
            <td>
              <div><?= esc($u['email']) ?></div>
              <div class="text-muted fo-mono" style="font-size:0.75rem;"><?= esc($u['no_hp'] ?: '-') ?></div>
            </td>
            <td class="text-center"><?= role_badge($u['role']) ?></td>
            <td class="text-center">
              <?php if ((int) $u['is_active'] === 1): ?>
                <span class="fo-badge fo-badge-success">Aktif</span>
              <?php else: ?>
                <span class="fo-badge fo-badge-neutral">Nonaktif</span>
              <?php endif; ?>
            </td>
            <td class="text-end text-nowrap">
              <a href="<?= site_url('admin/users/edit/' . $u['id']) ?>" class="btn btn-sm btn-outline-brand">Edit</a>
              <?php if ((int) $u['id'] !== (int) session()->get('user_id')): ?>
                <form action="<?= site_url('admin/users/delete/' . $u['id']) ?>" method="post" class="d-inline" data-confirm="Hapus pengguna '<?= esc($u['nama']) ?>'?">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus pengguna"><i class="ti ti-trash"></i></button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
