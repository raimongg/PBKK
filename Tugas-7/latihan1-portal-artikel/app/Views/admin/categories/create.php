<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Tambah Kategori Baru</h1>
    <a href="<?= base_url('admin/categories') ?>" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm mr-1"></i>Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Kategori</h6>
    </div>
    <div class="card-body">
        <form action="<?= base_url('admin/categories/store') ?>" method="post">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="name" class="font-weight-bold">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" class="form-control"
                       value="<?= esc(old('name'), 'attr') ?>" placeholder="Contoh: Riset & Inovasi" required>
                <small class="form-text text-muted">Slug URL akan dibuat secara otomatis dari nama kategori.</small>
            </div>

            <div class="form-group">
                <label for="description" class="font-weight-bold">Deskripsi</label>
                <textarea name="description" id="description" rows="4" class="form-control"
                          placeholder="Tuliskan deskripsi singkat mengenai kategori ini..."><?= esc(old('description')) ?></textarea>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i>Simpan Kategori
                </button>
                <a href="<?= base_url('admin/categories') ?>" class="btn btn-light border ml-2">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
