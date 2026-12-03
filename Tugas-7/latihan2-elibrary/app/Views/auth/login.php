<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <?= $this->include('partials/alerts') ?>

            <div class="card border-0 shadow-sm rounded-lg">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 58px; height: 58px;">
                            <i class="fas fa-book-reader fa-lg"></i>
                        </div>
                        <h4 class="font-weight-bold text-dark mb-1">Masuk ke E-Library</h4>
                        <p class="text-muted small mb-0">Gunakan akun pustakawan atau anggota perpustakaan Anda.</p>
                    </div>

                    <form action="<?= base_url('/login') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <label for="email" class="small font-weight-bold">Alamat Email</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                                </div>
                                <input type="email" id="email" name="email" value="<?= esc((string) old('email')) ?>" class="form-control" placeholder="nama@elibrary.test" required autofocus>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password" class="small font-weight-bold">Password</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                                </div>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block font-weight-bold py-2 mt-4">
                            <i class="fas fa-sign-in-alt mr-1"></i> Masuk Sekarang
                        </button>
                    </form>

                    <div class="text-center mt-4 small">
                        Belum terdaftar sebagai anggota?
                        <a href="<?= base_url('/register') ?>" class="font-weight-bold">Daftar di sini</a>
                    </div>
                </div>
            </div>

            <div class="card border-info shadow-sm mt-4">
                <div class="card-header bg-info text-white py-2 small font-weight-bold">
                    <i class="fas fa-key mr-1"></i> Akun Demo (Seeded Credentials)
                </div>
                <div class="card-body py-3 small">
                    <div class="mb-2">
                        <span class="badge badge-primary mr-1">Admin / Pustakawan</span><br>
                        Email: <code>admin@elibrary.test</code> &bull; Password: <code>admin123</code>
                    </div>
                    <div class="mb-2">
                        <span class="badge badge-success mr-1">Anggota 1</span><br>
                        Email: <code>anggota@elibrary.test</code> &bull; Password: <code>anggota123</code>
                    </div>
                    <div>
                        <span class="badge badge-secondary mr-1">Anggota 2</span><br>
                        Email: <code>andi@elibrary.test</code> &bull; Password: <code>anggota123</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
