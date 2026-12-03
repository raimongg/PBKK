<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Tulis Artikel Baru</h1>
    <a href="<?= base_url('admin/articles') ?>" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm mr-1"></i>Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Artikel</h6>
    </div>
    <div class="card-body">
        <form action="<?= base_url('admin/articles/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="form-row">
                <div class="form-group col-md-8">
                    <label for="title" class="font-weight-bold">Judul Artikel <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title" class="form-control"
                           value="<?= esc(old('title'), 'attr') ?>" placeholder="Masukkan judul artikel yang informatif" required>
                </div>

                <div class="form-group col-md-4">
                    <label for="category_id" class="font-weight-bold">Kategori <span class="text-danger">*</span></label>
                    <select name="category_id" id="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= esc((string) $cat['id'], 'attr') ?>" <?= (int) old('category_id') === (int) $cat['id'] ? 'selected' : '' ?>>
                                <?= esc($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="summary" class="font-weight-bold">Ringkasan (Summary) <span class="text-danger">*</span></label>
                <textarea name="summary" id="summary" rows="3" class="form-control"
                          placeholder="Tuliskan ringkasan singkat artikel untuk ditampilkan di kartu beranda..." required><?= esc(old('summary')) ?></textarea>
            </div>

            <div class="form-group">
                <label for="content" class="font-weight-bold">Konten Lengkap <span class="text-danger">*</span></label>
                <textarea name="content" id="content" rows="9" class="form-control"
                          placeholder="Tuliskan isi berita atau artikel secara lengkap..." required><?= esc(old('content')) ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="thumbnail" class="font-weight-bold">Thumbnail Gambar (Opsional)</label>
                    <div class="custom-file">
                        <input type="file" name="thumbnail" id="thumbnail" class="custom-file-input" accept="image/png,image/jpeg,image/webp">
                        <label class="custom-file-label" for="thumbnail">Pilih file gambar...</label>
                    </div>
                    <small class="form-text text-muted">Format: JPG, PNG, WebP. Maksimal 2 MB.</small>
                </div>

                <div class="form-group col-md-6">
                    <label for="status" class="font-weight-bold">Status Publikasi <span class="text-danger">*</span></label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="published" <?= old('status', 'published') === 'published' ? 'selected' : '' ?>>Published (Tayang di Portal)</option>
                        <option value="draft" <?= old('status') === 'draft' ? 'selected' : '' ?>>Draft (Simpan Sementara)</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i>Simpan Artikel
                </button>
                <a href="<?= base_url('admin/articles') ?>" class="btn btn-light border ml-2">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
