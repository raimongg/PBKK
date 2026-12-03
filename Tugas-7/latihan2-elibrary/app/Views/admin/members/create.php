<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Tambah Anggota Baru</h1>
    <a href="<?= base_url('/admin/members') ?>" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4 col-lg-8 px-0">
    <div class="card-body">
        <form action="<?= base_url('/admin/members/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group col-md-5">
                    <label for="member_code" class="font-weight-bold">Kode Anggota <span class="text-danger">*</span></label>
                    <input type="text" id="member_code" name="member_code" value="<?= esc((string) old('member_code', $suggestedCode)) ?>" class="form-control" required>
                </div>
                <div class="form-group col-md-7">
                    <label for="name" class="font-weight-bold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" value="<?= esc((string) old('name')) ?>" class="form-control" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-7">
                    <label for="email" class="font-weight-bold">Email <span class="text-danger">*</span></label>
                    <input type="email" id="email" name="email" value="<?= esc((string) old('email')) ?>" class="form-control" required>
                </div>
                <div class="form-group col-md-5">
                    <label for="phone" class="font-weight-bold">No. Telepon</label>
                    <input type="text" id="phone" name="phone" value="<?= esc((string) old('phone')) ?>" class="form-control" placeholder="0812xxxxxxxx">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="password" class="font-weight-bold">Password <span class="text-danger">*</span></label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="photo" class="font-weight-bold">Foto Profil (JPG/PNG/WEBP, maks. 2MB)</label>
                    <input type="file" id="photo" name="photo" class="form-control-file" accept=".jpg,.jpeg,.png,.webp">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i> Simpan Anggota
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
