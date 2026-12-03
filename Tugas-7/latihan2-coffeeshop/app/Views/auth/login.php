<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-lg rounded-lg overflow-hidden">
                <div class="card-header bg-coffee-dark text-white text-center py-4">
                    <i class="fas fa-mug-hot fa-2x text-warning mb-2"></i>
                    <h4 class="font-weight-bold mb-0">Masuk ke Kopi Nusantara</h4>
                    <small class="text-light">Silakan masuk menggunakan akun Anda</small>
                </div>
                <div class="card-body p-4">
                    <form action="<?= site_url('login') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <label for="email" class="font-weight-bold small">Alamat Email</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                                </div>
                                <input type="email" id="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" placeholder="nama@kopinusantara.test" required autofocus>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password" class="font-weight-bold small">Kata Sandi</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                                </div>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-coffee btn-block py-2 font-weight-bold mt-4">
                            <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                        </button>
                    </form>

                    <hr class="my-4">

                    <div class="bg-light border rounded p-3 small">
                        <div class="font-weight-bold text-coffee mb-2">
                            <i class="fas fa-key mr-1"></i> Akun Demo (Seeder)
                        </div>
                        <div class="mb-1">
                            <strong>Admin / Barista:</strong><br>
                            <code>admin@kopinusantara.test</code> / <code>admin123</code>
                        </div>
                        <div>
                            <strong>Pelanggan:</strong><br>
                            <code>pelanggan@kopinusantara.test</code> / <code>pelanggan123</code>
                        </div>
                    </div>

                    <p class="text-center small mt-3 mb-0">
                        Belum punya akun pelanggan? <a href="<?= site_url('register') ?>" class="font-weight-bold text-coffee">Daftar di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
