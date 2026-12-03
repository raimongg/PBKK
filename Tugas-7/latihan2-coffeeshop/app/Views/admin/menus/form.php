<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><?= $menu ? 'Edit Menu' : 'Tambah Menu Baru' ?></h1>
    <a href="<?= site_url('admin/menus') ?>" class="btn btn-sm btn-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= esc($action) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="name" class="font-weight-bold">Nama Menu <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="form-control" value="<?= esc(old('name', $menu['name'] ?? '')) ?>" placeholder="Contoh: Kopi Susu Gula Aren" required>
                </div>

                <div class="form-group col-md-6">
                    <label for="category_id" class="font-weight-bold">Kategori <span class="text-danger">*</span></label>
                    <select id="category_id" name="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int) $cat['id'] ?>" <?= (int) old('category_id', $menu['category_id'] ?? 0) === (int) $cat['id'] ? 'selected' : '' ?>>
                                <?= esc($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="price" class="font-weight-bold">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" id="price" name="price" class="form-control" min="1000" step="500" value="<?= esc(old('price', $menu['price'] ?? 25000)) ?>" required>
                </div>

                <div class="form-group col-md-4">
                    <label for="stock" class="font-weight-bold">Stok <span class="text-danger">*</span></label>
                    <input type="number" id="stock" name="stock" class="form-control" min="0" value="<?= esc(old('stock', $menu['stock'] ?? 20)) ?>" required>
                </div>

                <div class="form-group col-md-4">
                    <label for="is_available" class="font-weight-bold">Status Ketersediaan <span class="text-danger">*</span></label>
                    <select id="is_available" name="is_available" class="form-control" required>
                        <option value="1" <?= (string) old('is_available', $menu['is_available'] ?? '1') === '1' ? 'selected' : '' ?>>Tersedia di Etalase</option>
                        <option value="0" <?= (string) old('is_available', $menu['is_available'] ?? '1') === '0' ? 'selected' : '' ?>>Nonaktif / Disembunyikan</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="description" class="font-weight-bold">Deskripsi Menu</label>
                <textarea id="description" name="description" rows="3" class="form-control" placeholder="Ceritakan cita rasa, komposisi, atau asal biji kopi..."><?= esc(old('description', $menu['description'] ?? '')) ?></textarea>
            </div>

            <div class="form-group">
                <label for="image" class="font-weight-bold">Foto Menu (JPG/PNG/WEBP, maks. 2MB)</label>
                <input type="file" id="image" name="image" class="form-control-file" accept="image/jpeg,image/png,image/webp">
                <?php if (! empty($menu['image'])): ?>
                    <div class="mt-3">
                        <small class="text-muted d-block mb-1">Gambar saat ini:</small>
                        <img src="<?= esc(menu_image_url($menu['image'])) ?>" alt="<?= esc($menu['name']) ?>" class="img-thumbnail" style="max-height: 150px;">
                    </div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-coffee">
                <i class="fas fa-save mr-1"></i> <?= $menu ? 'Simpan Perubahan' : 'Simpan Menu' ?>
            </button>
            <a href="<?= site_url('admin/menus') ?>" class="btn btn-light border ml-2">Batal</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
