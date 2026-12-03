<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Tambah Buku Baru</h1>
    <a href="<?= base_url('/admin/books') ?>" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= base_url('/admin/books/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="code" class="font-weight-bold">Kode Buku <span class="text-danger">*</span></label>
                    <input type="text" id="code" name="code" value="<?= esc((string) old('code')) ?>" class="form-control" placeholder="BK-PRG-003" required>
                </div>
                <div class="form-group col-md-8">
                    <label for="category_id" class="font-weight-bold">Kategori <span class="text-danger">*</span></label>
                    <select id="category_id" name="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int) $cat['id'] ?>" <?= (string) old('category_id') === (string) $cat['id'] ? 'selected' : '' ?>>
                                <?= esc($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="title" class="font-weight-bold">Judul Buku <span class="text-danger">*</span></label>
                <input type="text" id="title" name="title" value="<?= esc((string) old('title')) ?>" class="form-control" required>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="author" class="font-weight-bold">Penulis <span class="text-danger">*</span></label>
                    <input type="text" id="author" name="author" value="<?= esc((string) old('author')) ?>" class="form-control" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="publisher" class="font-weight-bold">Penerbit <span class="text-danger">*</span></label>
                    <input type="text" id="publisher" name="publisher" value="<?= esc((string) old('publisher')) ?>" class="form-control" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-3">
                    <label for="year" class="font-weight-bold">Tahun Terbit <span class="text-danger">*</span></label>
                    <input type="number" id="year" name="year" value="<?= esc((string) old('year', date('Y'))) ?>" min="1900" max="2100" class="form-control" required>
                </div>
                <div class="form-group col-md-3">
                    <label for="stock" class="font-weight-bold">Jumlah Stok <span class="text-danger">*</span></label>
                    <input type="number" id="stock" name="stock" value="<?= esc((string) old('stock', '3')) ?>" min="0" class="form-control" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="cover" class="font-weight-bold">Cover Buku (JPG/PNG/WEBP, maks. 2MB)</label>
                    <input type="file" id="cover" name="cover" class="form-control-file" accept=".jpg,.jpeg,.png,.webp">
                </div>
            </div>

            <div class="form-group">
                <label for="synopsis" class="font-weight-bold">Sinopsis</label>
                <textarea id="synopsis" name="synopsis" rows="4" class="form-control" placeholder="Ringkasan isi buku..."><?= esc((string) old('synopsis')) ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i> Simpan Buku
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
