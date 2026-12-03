<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center my-4">
    <div class="col-md-7 col-lg-5">
        <div class="card border-0 shadow-lg rounded-lg overflow-hidden">
            <div class="card-header bg-primary text-white text-center py-4">
                <i class="fas fa-user-lock fa-2x mb-2"></i>
                <h4 class="font-weight-bold mb-0">Masuk ke Portal Kampus</h4>
                <small style="opacity: 0.9;">Kelola artikel, kategori, dan profil Anda</small>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('login') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label for="email" class="font-weight-bold small text-uppercase text-muted">Alamat Email</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light"><i class="fas fa-envelope text-primary"></i></span>
                            </div>
                            <input type="email" name="email" id="email" class="form-control"
                                   value="<?= esc(old('email'), 'attr') ?>"
                                   placeholder="nama@portal.test" required autofocus>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password" class="font-weight-bold small text-uppercase text-muted">Password</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light"><i class="fas fa-lock text-primary"></i></span>
                            </div>
                            <input type="password" name="password" id="password" class="form-control"
                                   placeholder="Masukkan password Anda" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block font-weight-bold py-2 mt-4">
                        <i class="fas fa-sign-in-alt mr-1"></i>Login Sekarang
                    </button>
                </form>

                <hr class="my-4">

                <div class="alert alert-info small mb-3">
                    <div class="font-weight-bold mb-1">
                        <i class="fas fa-info-circle mr-1"></i>Akun Demo (Hasil Seeder):
                    </div>
                    <div><strong>Admin:</strong> <code>admin@portal.test</code> / <code>admin123</code></div>
                    <div><strong>User:</strong> <code>user@portal.test</code> / <code>user123</code></div>
                </div>

                <div class="text-center small">
                    Belum memiliki akun?
                    <a href="<?= base_url('register') ?>" class="font-weight-bold">Daftar di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
