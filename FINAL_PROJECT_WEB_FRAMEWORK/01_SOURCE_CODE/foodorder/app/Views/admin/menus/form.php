<?php $pageHeading = $menu ? 'Edit Menu' : 'Tambah Menu Baru'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="fo-surface p-4">
      <form action="<?= $action ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="row g-4">
          <div class="col-md-8">
            <div class="mb-3">
              <label for="nama_menu" class="form-label">Nama Menu <span class="text-danger">*</span></label>
              <input type="text" name="nama_menu" id="nama_menu" class="form-control" value="<?= old('nama_menu', $menu['nama_menu'] ?? '') ?>" placeholder="Contoh: Nasi Goreng Spesial" required>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                <select name="category_id" id="category_id" class="form-select" required>
                  <option value="">Pilih Kategori</option>
                  <?php $selectedCat = old('category_id', $menu['category_id'] ?? ''); ?>
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= (string) $selectedCat === (string) $cat['id'] ? 'selected' : '' ?>>
                      <?= esc($cat['nama_kategori']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-3">
                <label for="harga" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="harga" id="harga" class="form-control fo-mono" value="<?= old('harga', isset($menu['harga']) ? (int) $menu['harga'] : '') ?>" min="1000" step="500" required>
              </div>
              <div class="col-md-3">
                <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                <input type="number" name="stok" id="stok" class="form-control fo-mono" value="<?= old('stok', $menu['stok'] ?? 20) ?>" min="0" required>
              </div>
            </div>

            <div class="mb-3">
              <label for="deskripsi" class="form-label">Deskripsi Menu</label>
              <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control" placeholder="Jelaskan bahan, rasa, atau porsi menu..."><?= old('deskripsi', $menu['deskripsi'] ?? '') ?></textarea>
            </div>

            <div class="form-check form-switch mb-3">
              <?php $checked = old('is_tersedia', $menu['is_tersedia'] ?? 1); ?>
              <input class="form-check-input" type="checkbox" role="switch" id="is_tersedia" name="is_tersedia" value="1" <?= (int) $checked === 1 ? 'checked' : '' ?>>
              <label class="form-check-label fw-semibold small" for="is_tersedia">Tampilkan di Katalog (Tersedia untuk dipesan)</label>
            </div>
          </div>

          <div class="col-md-4">
            <label for="gambarInput" class="form-label">Foto Menu (Opsional, maks. 2MB)</label>
            <div class="border rounded overflow-hidden mb-2 bg-light">
              <img id="gambarPreview" src="<?= menu_image_url($menu['gambar'] ?? null) ?>" alt="Preview foto menu" class="img-fluid w-100" style="aspect-ratio:16/10;object-fit:cover;">
            </div>
            <input type="file" name="gambar" id="gambarInput" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
            <div class="form-text small text-muted">Format: JPG, PNG, atau WEBP.</div>
          </div>
        </div>

        <hr>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-brand px-4">
            <i class="ti ti-device-floppy"></i><span>Simpan Menu</span>
          </button>
          <a href="<?= site_url('admin/menus') ?>" class="btn btn-ghost px-4">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
