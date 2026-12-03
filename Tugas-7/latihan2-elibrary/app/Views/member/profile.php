<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Profil Anggota</h1>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card shadow text-center">
            <div class="card-body py-4">
                <img src="<?= base_url('uploads/members/' . ($member['photo'] ?: 'avatar-member1.png')) ?>"
                     alt="<?= esc($member['name']) ?>"
                     class="rounded-circle shadow-sm mb-3"
                     style="width: 130px; height: 130px; object-fit: cover; border: 4px solid #e2e8f0;">
                <h5 class="font-weight-bold text-dark mb-1"><?= esc($member['name']) ?></h5>
                <p class="text-muted small mb-2"><?= esc($member['email']) ?></p>
                <span class="badge badge-primary px-3 py-2">
                    <i class="fas fa-id-badge mr-1"></i> <?= esc((string) ($member['member_code'] ?: 'ANGGOTA')) ?>
                </span>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Perbarui Informasi Profil</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('/member/profile/update') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="name" class="font-weight-bold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="<?= esc((string) old('name', $member['name'])) ?>" class="form-control" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-7">
                            <label for="email" class="font-weight-bold">Email <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" value="<?= esc((string) old('email', $member['email'])) ?>" class="form-control" required>
                        </div>
                        <div class="form-group col-md-5">
                            <label for="phone" class="font-weight-bold">No. Telepon</label>
                            <input type="text" id="phone" name="phone" value="<?= esc((string) old('phone', (string) ($member['phone'] ?? ''))) ?>" class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="photo" class="font-weight-bold">Foto Profil (JPG/PNG/WEBP, maks. 2MB)</label>
                        <input type="file" id="photo" name="photo" class="form-control-file" accept=".jpg,.jpeg,.png,.webp">
                    </div>

                    <div class="form-group">
                        <label for="password" class="font-weight-bold">Password Baru (Kosongkan jika tidak ingin mengubah)</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Min. 6 karakter">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
