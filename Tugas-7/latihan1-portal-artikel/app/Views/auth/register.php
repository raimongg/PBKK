<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center my-4">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow-lg rounded-lg overflow-hidden">
            <div class="card-header bg-primary text-white text-center py-4">
                <i class="fas fa-user-plus fa-2x mb-2"></i>
                <h4 class="font-weight-bold mb-0">Registrasi Akun Penulis</h4>
                <small style="opacity: 0.9;">Bergabung dan tulis berita kampus Anda sendiri</small>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('register') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label for="name" class="font-weight-bold small text-uppercase text-muted">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control"
                               value="<?= esc(old('name'), 'attr') ?>"
                               placeholder="Contoh: Siti Rahmawati" required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="email" class="font-weight-bold small text-uppercase text-muted">Alamat Email</label>
                        <input type="email" name="email" id="email" class="form-control"
                               value="<?= esc(old('email'), 'attr') ?>"
                               placeholder="mahasiswa@kampus.ac.id" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="password" class="font-weight-bold small text-uppercase text-muted">Password</label>
                            <input type="password" name="password" id="password" class="form-control"
                                   placeholder="Minimal 6 karakter" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="password_confirm" class="font-weight-bold small text-uppercase text-muted">Konfirmasi Password</label>
                            <input type="password" name="password_confirm" id="password_confirm" class="form-control"
                                   placeholder="Ulangi password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block font-weight-bold py-2 mt-3">
                        <i class="fas fa-check-circle mr-1"></i>Daftar Akun
                    </button>
                </form>

                <hr class="my-4">

                <div class="text-center small">
                    Sudah punya akun?
                    <a href="<?= base_url('login') ?>" class="font-weight-bold">Masuk ke Portal</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
