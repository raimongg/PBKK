<?php $pageHeading = 'Kelola Daftar Menu'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="fo-surface p-3 mb-3">
  <div class="row g-2 align-items-center">
    <div class="col-lg-9">
      <form action="<?= site_url('admin/menus') ?>" method="get" class="row g-2">
        <div class="col-md-5">
          <input type="text" name="q" class="form-control form-control-sm" value="<?= esc((string) $keyword) ?>" placeholder="Cari nama menu..." aria-label="Cari nama menu">
        </div>
        <div class="col-md-4">
          <select name="category" class="form-select form-select-sm" aria-label="Filter kategori">
            <option value="">Semua Kategori</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= (int) $cat['id'] ?>" <?= (int) $activeCategory === (int) $cat['id'] ? 'selected' : '' ?>>
                <?= esc($cat['nama_kategori']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3 d-flex gap-1">
          <button type="submit" class="btn btn-sm btn-outline-brand flex-grow-1">Filter</button>
          <a href="<?= site_url('admin/menus') ?>" class="btn btn-sm btn-ghost">Reset</a>
        </div>
      </form>
    </div>
    <div class="col-lg-3 text-lg-end">
      <a href="<?= site_url('admin/menus/create') ?>" class="btn btn-sm btn-brand">
        <i class="ti ti-plus"></i><span>Tambah Menu</span>
      </a>
    </div>
  </div>
</div>

<div class="fo-surface overflow-hidden">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th style="width:76px;">Gambar</th>
          <th>Nama Menu</th>
          <th>Kategori</th>
          <th class="text-end">Harga</th>
          <th class="text-center">Stok</th>
          <th class="text-center">Status</th>
          <th class="text-end" style="width:160px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($menus)): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data menu.</td></tr>
        <?php else: ?>
          <?php foreach ($menus as $menu): ?>
            <tr>
              <td>
                <img src="<?= menu_image_url($menu['gambar']) ?>" alt="<?= esc($menu['nama_menu']) ?>" class="rounded border" style="width:62px;height:42px;object-fit:cover;">
              </td>
              <td>
                <div class="fw-semibold"><?= esc($menu['nama_menu']) ?></div>
                <div class="small text-muted text-truncate" style="max-width:260px;"><?= esc($menu['deskripsi'] ?: '-') ?></div>
              </td>
              <td class="small"><?= esc($menu['nama_kategori']) ?></td>
              <td class="text-end fo-mono fw-semibold"><?= format_rupiah($menu['harga']) ?></td>
              <td class="text-center">
                <span class="fo-badge <?= (int) $menu['stok'] <= 10 ? 'fo-badge-warning' : 'fo-badge-neutral' ?> fo-mono">
                  <?= (int) $menu['stok'] ?>
                </span>
              </td>
              <td class="text-center">
                <?php if ((int) $menu['is_tersedia'] === 1): ?>
                  <span class="fo-badge fo-badge-success">Tersedia</span>
                <?php else: ?>
                  <span class="fo-badge fo-badge-neutral">Nonaktif</span>
                <?php endif; ?>
              </td>
              <td class="text-end text-nowrap">
                <a href="<?= site_url('admin/menus/edit/' . $menu['id']) ?>" class="btn btn-sm btn-outline-brand">Edit</a>
                <form action="<?= site_url('admin/menus/delete/' . $menu['id']) ?>" method="post" class="d-inline" data-confirm="Hapus menu '<?= esc($menu['nama_menu']) ?>'?">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus menu"><i class="ti ti-trash"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
