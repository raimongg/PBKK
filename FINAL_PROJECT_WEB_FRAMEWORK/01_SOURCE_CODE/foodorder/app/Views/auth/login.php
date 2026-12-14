<?= $this->extend('layouts/front') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center py-3">
  <div class="col-md-6 col-lg-5">
    <div class="fo-surface p-4 p-md-5">
      <div class="mb-4">
        <span class="fo-brand-mark mb-3" style="width:44px;height:44px;font-size:1.35rem;" aria-hidden="true">
          <i class="ti ti-tools-kitchen-2"></i>
        </span>
        <h1 class="h3 fw-bold mb-1">Masuk ke ManganRek</h1>
        <p class="text-muted small mb-0">Sugeng rawuh! Akses pesanan Delivery Order, Online Order, Dine In, booking tempat, atau panel operasional.</p>
      </div>

      <form action="<?= site_url('login') ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <div class="mb-3">
          <label for="email" class="form-label">Alamat Email</label>
          <div class="input-group">
            <span class="input-group-text"><i class="ti ti-mail"></i></span>
            <input type="email" name="email" id="email" class="form-control" value="<?= old('email') ?>" placeholder="nama@email.com" required autofocus>
          </div>
        </div>

        <div class="mb-4">
          <label for="password" class="form-label">Password</label>
          <div class="input-group">
            <span class="input-group-text"><i class="ti ti-lock"></i></span>
            <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 6 karakter" required>
          </div>
        </div>

        <button type="submit" class="btn btn-brand w-100">
          <i class="ti ti-login"></i><span>Masuk</span>
        </button>
      </form>

      <div class="text-center mt-4 small text-muted">
        Belum memiliki akun? <a href="<?= site_url('register') ?>" class="text-brand fw-semibold text-decoration-none">Daftar Akun</a>
      </div>

      <hr class="my-4">
      <div class="bg-light rounded p-3 small border">
        <div class="fw-bold text-dark mb-2 d-flex align-items-center gap-1">
          <i class="ti ti-key text-brand"></i><span>Akun Demo Multi-Role</span>
        </div>
        <div class="d-flex justify-content-between mb-1">
          <span><strong>Admin:</strong> admin@foodorder.id</span>
          <code class="fo-mono">admin123</code>
        </div>
        <div class="d-flex justify-content-between mb-1">
          <span><strong>Kasir:</strong> kasir@foodorder.id</span>
          <code class="fo-mono">kasir123</code>
        </div>
        <div class="d-flex justify-content-between">
          <span><strong>Customer:</strong> budi@foodorder.id</span>
          <code class="fo-mono">customer123</code>
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
