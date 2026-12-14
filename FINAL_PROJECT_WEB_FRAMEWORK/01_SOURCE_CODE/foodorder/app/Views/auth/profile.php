<?php $isBackoffice = in_array(session()->get('user_role'), ['admin', 'kasir'], true); ?>
<?= $this->extend($isBackoffice ? 'layouts/admin' : 'layouts/front') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="fo-surface p-4">
      <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
          <h2 class="h5 fw-bold mb-1">Profil Pengguna</h2>
          <p class="text-muted small mb-0">Perbarui informasi kontak atau password akun Anda.</p>
        </div>
        <?= role_badge((string) $user['role']) ?>
      </div>

      <form action="<?= site_url('profile') ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
          <label for="emailView" class="form-label">Email (Tidak dapat diubah)</label>
          <input type="email" id="emailView" class="form-control" value="<?= esc($user['email']) ?>" disabled>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" name="nama" id="nama" class="form-control" value="<?= old('nama', $user['nama']) ?>" required>
          </div>
          <div class="col-md-6">
            <label for="no_hp" class="form-label">Nomor HP</label>
            <input type="text" name="no_hp" id="no_hp" class="form-control fo-mono" value="<?= old('no_hp', $user['no_hp']) ?>">
          </div>
        </div>

        <div class="mb-4">
          <label for="alamat" class="form-label">Alamat</label>
          <textarea name="alamat" id="alamat" rows="2" class="form-control"><?= old('alamat', $user['alamat']) ?></textarea>
        </div>

        <hr class="my-3">
        <div class="small fw-bold text-muted mb-3">Ganti Password (Kosongkan jika tidak ingin mengubah)</div>

        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <label for="password" class="form-label">Password Baru</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 6 karakter">
          </div>
          <div class="col-md-6">
            <label for="password_confirm" class="form-label">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirm" id="password_confirm" class="form-control" placeholder="Ulangi password baru">
          </div>
        </div>

        <button type="submit" class="btn btn-brand px-4">
          <i class="ti ti-device-floppy"></i><span>Simpan Perubahan</span>
        </button>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
