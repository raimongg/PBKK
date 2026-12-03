<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><?= $category ? 'Edit Kategori Menu' : 'Tambah Kategori Menu' ?></h1>
    <a href="<?= site_url('admin/categories') ?>" class="btn btn-sm btn-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= esc($action) ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="name" class="font-weight-bold">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control" value="<?= esc(old('name', $category['name'] ?? '')) ?>" placeholder="Contoh: Espresso Based" required>
            </div>

            <div class="form-group">
                <label for="description" class="font-weight-bold">Deskripsi Singkat</label>
                <textarea id="description" name="description" rows="3" class="form-control" placeholder="Penjelasan singkat tentang kategori menu ini..."><?= esc(old('description', $category['description'] ?? '')) ?></textarea>
            </div>

            <button type="submit" class="btn btn-coffee">
                <i class="fas fa-save mr-1"></i> <?= $category ? 'Simpan Perubahan' : 'Simpan Kategori' ?>
            </button>
            <a href="<?= site_url('admin/categories') ?>" class="btn btn-light border ml-2">Batal</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
