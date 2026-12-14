<?php $pageHeading = $user ? 'Edit Pengguna' : 'Tambah Pengguna Baru'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="fo-surface p-4">
      <form action="<?= $action ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
          <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
          <input type="text" name="nama" id="nama" class="form-control" value="<?= old('nama', $user['nama'] ?? '') ?>" required>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" id="email" class="form-control" value="<?= old('email', $user['email'] ?? '') ?>" required>
          </div>
          <div class="col-md-6">
            <label for="role" class="form-label">Role / Hak Akses <span class="text-danger">*</span></label>
            <?php $selRole = old('role', $user['role'] ?? 'kasir'); ?>
            <select name="role" id="role" class="form-select" required>
              <option value="admin" <?= $selRole === 'admin' ? 'selected' : '' ?>>Admin</option>
              <option value="kasir" <?= $selRole === 'kasir' ? 'selected' : '' ?>>Kasir / Staff</option>
              <option value="customer" <?= $selRole === 'customer' ? 'selected' : '' ?>>Customer</option>
            </select>
          </div>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label for="no_hp" class="form-label">Nomor HP</label>
            <input type="text" name="no_hp" id="no_hp" class="form-control fo-mono" value="<?= old('no_hp', $user['no_hp'] ?? '') ?>">
          </div>
          <div class="col-md-6">
            <label for="password" class="form-label">
              Password <?= $user ? '(Kosongkan jika tetap)' : '<span class="text-danger">*</span>' ?>
            </label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 6 karakter" <?= $user ? '' : 'required' ?>>
          </div>
        </div>

        <div class="mb-3">
          <label for="alamat" class="form-label">Alamat</label>
          <textarea name="alamat" id="alamat" rows="2" class="form-control"><?= old('alamat', $user['alamat'] ?? '') ?></textarea>
        </div>

        <div class="form-check form-switch mb-4">
          <?php $activeVal = old('is_active', $user['is_active'] ?? 1); ?>
          <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" <?= (int) $activeVal === 1 ? 'checked' : '' ?>>
          <label class="form-check-label fw-semibold small" for="is_active">Akun Aktif</label>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-brand px-4"><i class="ti ti-device-floppy"></i><span>Simpan</span></button>
          <a href="<?= site_url('admin/users') ?>" class="btn btn-ghost px-4">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
