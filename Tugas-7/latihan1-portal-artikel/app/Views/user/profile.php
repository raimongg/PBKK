<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Profil &amp; Avatar Saya</h1>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card shadow text-center py-4 px-3">
            <div class="card-body">
                <?php if (! empty($user['avatar']) && is_file(FCPATH . 'uploads/avatars/' . $user['avatar'])): ?>
                    <img src="<?= base_url('uploads/avatars/' . rawurlencode($user['avatar'])) ?>"
                         alt="<?= esc($user['name']) ?>"
                         class="rounded-circle img-thumbnail mb-3"
                         style="width: 130px; height: 130px; object-fit: cover;">
                <?php else: ?>
                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center font-weight-bold mb-3 shadow-sm"
                         style="width: 120px; height: 120px; font-size: 3rem;">
                        <?= esc(strtoupper(substr($user['name'], 0, 1))) ?>
                    </div>
                <?php endif; ?>

                <h5 class="font-weight-bold text-dark mb-1"><?= esc($user['name']) ?></h5>
                <p class="text-muted small mb-2"><?= esc($user['email']) ?></p>
                <span class="badge badge-info text-uppercase px-3 py-1"><?= esc($user['role']) ?></span>

                <hr class="my-3">
                <div class="small text-muted">
                    Bergabung sejak <?= esc(date('d M Y', strtotime($user['created_at']))) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Perbarui Informasi Profil</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('user/profile/update') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label for="name" class="font-weight-bold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control"
                               value="<?= esc(old('name', $user['name']), 'attr') ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email" class="font-weight-bold">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" class="form-control"
                               value="<?= esc(old('email', $user['email']), 'attr') ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="avatar" class="font-weight-bold">Foto Profil / Avatar (Opsional)</label>
                        <div class="custom-file">
                            <input type="file" name="avatar" id="avatar" class="custom-file-input" accept="image/png,image/jpeg,image/webp">
                            <label class="custom-file-label" for="avatar">Pilih foto avatar...</label>
                        </div>
                        <small class="form-text text-muted">Format: JPG, PNG, WebP. Maksimal 2 MB.</small>
                    </div>

                    <hr class="my-4">
                    <h6 class="font-weight-bold text-secondary mb-3">Ubah Password (Opsional)</h6>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="password" class="font-weight-bold">Password Baru</label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="password_confirm" class="font-weight-bold">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirm" id="password_confirm" class="form-control" placeholder="Ulangi password baru">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary mt-2">
                        <i class="fas fa-save mr-1"></i>Simpan Perubahan Profil
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
