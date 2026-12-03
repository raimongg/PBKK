<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card border-0 shadow-lg rounded-lg overflow-hidden">
                <div class="card-header bg-coffee-dark text-white text-center py-4">
                    <i class="fas fa-user-plus fa-2x text-warning mb-2"></i>
                    <h4 class="font-weight-bold mb-0">Daftar Akun Pelanggan</h4>
                    <small class="text-light">Pesan kopi lebih cepat dan pantau riwayat pesanan Anda</small>
                </div>
                <div class="card-body p-4">
                    <form action="<?= site_url('register') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <label for="name" class="font-weight-bold small">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control" value="<?= esc(old('name')) ?>" placeholder="Contoh: Budi Santoso" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="email" class="font-weight-bold small">Email <span class="text-danger">*</span></label>
                                <input type="email" id="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" placeholder="budi@email.com" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="phone" class="font-weight-bold small">No. HP / WhatsApp</label>
                                <input type="text" id="phone" name="phone" class="form-control" value="<?= esc(old('phone')) ?>" placeholder="0812xxxxxxxx">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="address" class="font-weight-bold small">Alamat (Untuk Delivery)</label>
                            <textarea id="address" name="address" rows="2" class="form-control" placeholder="Alamat lengkap pengiriman..."><?= esc(old('address')) ?></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="password" class="font-weight-bold small">Kata Sandi <span class="text-danger">*</span></label>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="password_confirm" class="font-weight-bold small">Konfirmasi Sandi <span class="text-danger">*</span></label>
                                <input type="password" id="password_confirm" name="password_confirm" class="form-control" placeholder="Ulangi kata sandi" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-coffee btn-block py-2 font-weight-bold mt-2">
                            <i class="fas fa-user-check mr-2"></i>Daftar Sekarang
                        </button>
                    </form>

                    <p class="text-center small mt-4 mb-0">
                        Sudah memiliki akun? <a href="<?= site_url('login') ?>" class="font-weight-bold text-coffee">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
