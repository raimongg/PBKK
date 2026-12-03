<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Edit Kategori Buku</h1>
    <a href="<?= base_url('/admin/categories') ?>" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4 col-lg-8 px-0">
    <div class="card-body">
        <form action="<?= base_url('/admin/categories/update/' . (int) $category['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="name" class="font-weight-bold">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" value="<?= esc((string) old('name', $category['name'])) ?>" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="description" class="font-weight-bold">Deskripsi</label>
                <textarea id="description" name="description" rows="4" class="form-control"><?= esc((string) old('description', (string) ($category['description'] ?? ''))) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i> Perbarui Kategori
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
