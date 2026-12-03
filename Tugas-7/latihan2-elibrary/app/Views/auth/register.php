<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <?= $this->include('partials/alerts') ?>

            <div class="card border-0 shadow-sm rounded-lg">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 58px; height: 58px;">
                            <i class="fas fa-user-plus fa-lg"></i>
                        </div>
                        <h4 class="font-weight-bold text-dark mb-1">Pendaftaran Anggota Baru</h4>
                        <p class="text-muted small mb-0">Daftar gratis untuk meminjam koleksi buku di E-Library Digital.</p>
                    </div>

                    <form action="<?= base_url('/register') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <label for="name" class="small font-weight-bold">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="<?= esc((string) old('name')) ?>" class="form-control" placeholder="Masukkan nama lengkap" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-7">
                                <label for="email" class="small font-weight-bold">Alamat Email</label>
                                <input type="email" id="email" name="email" value="<?= esc((string) old('email')) ?>" class="form-control" placeholder="email@contoh.com" required>
                            </div>
                            <div class="form-group col-md-5">
                                <label for="phone" class="small font-weight-bold">No. Telepon</label>
                                <input type="text" id="phone" name="phone" value="<?= esc((string) old('phone')) ?>" class="form-control" placeholder="0812xxxxxxxx">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="password" class="small font-weight-bold">Password</label>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="password_confirm" class="small font-weight-bold">Konfirmasi Password</label>
                                <input type="password" id="password_confirm" name="password_confirm" class="form-control" placeholder="Ulangi password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success btn-block font-weight-bold py-2 mt-3">
                            <i class="fas fa-check-circle mr-1"></i> Daftar Sebagai Anggota
                        </button>
                    </form>

                    <div class="text-center mt-4 small">
                        Sudah memiliki akun?
                        <a href="<?= base_url('/login') ?>" class="font-weight-bold">Login di sini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
