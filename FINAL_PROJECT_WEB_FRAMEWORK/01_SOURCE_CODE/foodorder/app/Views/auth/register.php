<?= $this->extend('layouts/front') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center py-3">
  <div class="col-md-7 col-lg-6">
    <div class="fo-surface p-4 p-md-5">
      <div class="mb-4">
        <span class="fo-brand-mark mb-3" style="width:44px;height:44px;font-size:1.35rem;" aria-hidden="true">
          <i class="ti ti-user-plus"></i>
        </span>
        <h1 class="h3 fw-bold mb-1">Buat Akun Customer</h1>
        <p class="text-muted small mb-0">Lengkapi data di bawah ini untuk mulai memesan makanan secara online.</p>
      </div>

      <form action="<?= site_url('register') ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <div class="mb-3">
          <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
          <input type="text" name="nama" id="nama" class="form-control" value="<?= old('nama') ?>" placeholder="Contoh: Budi Santoso" required>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label for="email" class="form-label">Alamat Email <span class="text-danger">*</span></label>
            <input type="email" name="email" id="email" class="form-control" value="<?= old('email') ?>" placeholder="nama@email.com" required>
          </div>
          <div class="col-md-6">
            <label for="no_hp" class="form-label">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
            <input type="text" name="no_hp" id="no_hp" class="form-control fo-mono" value="<?= old('no_hp') ?>" placeholder="0812xxxxxxxx" required>
          </div>
        </div>

        <div class="mb-3">
          <label for="alamat" class="form-label">Alamat Pengiriman (Opsional)</label>
          <textarea name="alamat" id="alamat" rows="2" class="form-control" placeholder="Jl. Contoh No. 123, Kota"><?= old('alamat') ?></textarea>
        </div>

        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 6 karakter" required>
          </div>
          <div class="col-md-6">
            <label for="password_confirm" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
            <input type="password" name="password_confirm" id="password_confirm" class="form-control" placeholder="Ulangi password" required>
          </div>
        </div>

        <button type="submit" class="btn btn-brand w-100">
          <i class="ti ti-check"></i><span>Daftar Akun</span>
        </button>
      </form>

      <div class="text-center mt-4 small text-muted">
        Sudah punya akun? <a href="<?= site_url('login') ?>" class="text-brand fw-semibold text-decoration-none">Masuk</a>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
