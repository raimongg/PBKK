<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Edit Artikel</h1>
    <a href="<?= base_url('admin/articles') ?>" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm mr-1"></i>Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Perbarui Artikel</h6>
    </div>
    <div class="card-body">
        <form action="<?= base_url('admin/articles/update/' . $article['id']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="form-row">
                <div class="form-group col-md-8">
                    <label for="title" class="font-weight-bold">Judul Artikel <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title" class="form-control"
                           value="<?= esc(old('title', $article['title']), 'attr') ?>" required>
                </div>

                <div class="form-group col-md-4">
                    <label for="category_id" class="font-weight-bold">Kategori <span class="text-danger">*</span></label>
                    <select name="category_id" id="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= esc((string) $cat['id'], 'attr') ?>" <?= (int) old('category_id', $article['category_id']) === (int) $cat['id'] ? 'selected' : '' ?>>
                                <?= esc($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="summary" class="font-weight-bold">Ringkasan (Summary) <span class="text-danger">*</span></label>
                <textarea name="summary" id="summary" rows="3" class="form-control" required><?= esc(old('summary', $article['summary'])) ?></textarea>
            </div>

            <div class="form-group">
                <label for="content" class="font-weight-bold">Konten Lengkap <span class="text-danger">*</span></label>
                <textarea name="content" id="content" rows="9" class="form-control" required><?= esc(old('content', $article['content'])) ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="thumbnail" class="font-weight-bold">Ganti Thumbnail (Opsional)</label>
                    <div class="custom-file">
                        <input type="file" name="thumbnail" id="thumbnail" class="custom-file-input" accept="image/png,image/jpeg,image/webp">
                        <label class="custom-file-label" for="thumbnail">Pilih gambar baru...</label>
                    </div>
                    <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengganti thumbnail. Maks 2 MB (JPG, PNG, WebP).</small>

                    <?php if (! empty($article['thumbnail']) && is_file(FCPATH . 'uploads/articles/' . $article['thumbnail'])): ?>
                        <div class="mt-2">
                            <span class="small text-muted d-block mb-1">Thumbnail saat ini:</span>
                            <img src="<?= base_url('uploads/articles/' . rawurlencode($article['thumbnail'])) ?>"
                                 alt="Thumbnail saat ini" class="img-thumbnail" style="max-height: 120px;">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="form-group col-md-6">
                    <label for="status" class="font-weight-bold">Status Publikasi <span class="text-danger">*</span></label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="published" <?= old('status', $article['status']) === 'published' ? 'selected' : '' ?>>Published (Tayang di Portal)</option>
                        <option value="draft" <?= old('status', $article['status']) === 'draft' ? 'selected' : '' ?>>Draft (Simpan Sementara)</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i>Simpan Perubahan
                </button>
                <a href="<?= base_url('admin/articles') ?>" class="btn btn-light border ml-2">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
