<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Edit Data Anggota</h1>
    <a href="<?= base_url('/admin/members') ?>" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4 col-lg-8 px-0">
    <div class="card-body">
        <form action="<?= base_url('/admin/members/update/' . (int) $member['id']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group col-md-5">
                    <label for="member_code" class="font-weight-bold">Kode Anggota <span class="text-danger">*</span></label>
                    <input type="text" id="member_code" name="member_code" value="<?= esc((string) old('member_code', (string) ($member['member_code'] ?? ''))) ?>" class="form-control" required>
                </div>
                <div class="form-group col-md-7">
                    <label for="name" class="font-weight-bold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" value="<?= esc((string) old('name', $member['name'])) ?>" class="form-control" required>
                </div>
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

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="password" class="font-weight-bold">Password Baru (Kosongkan jika tidak diubah)</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Min. 6 karakter">
                </div>
                <div class="form-group col-md-6">
                    <label for="photo" class="font-weight-bold">Ganti Foto Profil (Opsional)</label>
                    <div class="d-flex align-items-center">
                        <img src="<?= base_url('uploads/members/' . ($member['photo'] ?: 'avatar-member1.png')) ?>" alt="Foto saat ini" class="avatar-mini mr-3">
                        <input type="file" id="photo" name="photo" class="form-control-file" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i> Perbarui Anggota
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
