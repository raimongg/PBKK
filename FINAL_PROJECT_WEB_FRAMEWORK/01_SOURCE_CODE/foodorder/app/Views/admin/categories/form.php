<?php $pageHeading = $category ? 'Edit Kategori' : 'Tambah Kategori Baru'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="fo-surface p-4">
      <form action="<?= $action ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
          <label for="nama_kategori" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
          <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" value="<?= old('nama_kategori', $category['nama_kategori'] ?? '') ?>" placeholder="Contoh: Makanan Utama" required>
        </div>

        <div class="mb-3">
          <label for="ikon" class="form-label">Ikon Kategori (Tabler Icons)</label>
          <select name="ikon" id="ikon" class="form-select">
            <?php
              $icons = [
                  'ti-flame'           => 'Makanan Utama (ti-flame)',
                  'ti-meat'            => 'Makanan Western & Steak (ti-meat)',
                  'ti-cup'             => 'Minuman (ti-cup)',
                  'ti-cookie'          => 'Camilan (ti-cookie)',
                  'ti-cake'            => 'Dessert (ti-cake)',
                  'ti-package'         => 'Paket Hemat (ti-package)',
                  'ti-tools-kitchen-2' => 'Masakan (ti-tools-kitchen-2)',
                  'ti-mug'             => 'Kopi & Teh (ti-mug)',
              ];
              $currentIcon = category_icon_class(old('ikon', $category['ikon'] ?? 'ti-tools-kitchen-2'));
            ?>
            <?php foreach ($icons as $val => $label): ?>
              <option value="<?= $val ?>" <?= $currentIcon === $val ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-4">
          <label for="deskripsi" class="form-label">Deskripsi</label>
          <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control" placeholder="Deskripsi singkat kategori..."><?= old('deskripsi', $category['deskripsi'] ?? '') ?></textarea>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-brand px-4">
            <i class="ti ti-device-floppy"></i><span>Simpan</span>
          </button>
          <a href="<?= site_url('admin/categories') ?>" class="btn btn-ghost px-4">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
