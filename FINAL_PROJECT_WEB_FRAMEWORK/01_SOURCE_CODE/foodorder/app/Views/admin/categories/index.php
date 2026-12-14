<?php $pageHeading = 'Kelola Kategori Menu'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <p class="text-muted small mb-0">Kelola kategori untuk mengelompokkan daftar menu di halaman katalog.</p>
  <a href="<?= site_url('admin/categories/create') ?>" class="btn btn-brand">
    <i class="ti ti-plus"></i><span>Tambah Kategori</span>
  </a>
</div>

<div class="fo-surface overflow-hidden">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th style="width:60px;">#</th>
          <th>Kategori</th>
          <th>Slug</th>
          <th>Deskripsi</th>
          <th class="text-center">Jumlah Menu</th>
          <th class="text-end" style="width:160px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($categories)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
        <?php else: ?>
          <?php $no = 1; foreach ($categories as $cat): ?>
            <tr>
              <td class="fo-mono"><?= $no++ ?></td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <span class="fo-badge fo-badge-accent p-2"><i class="ti <?= esc(category_icon_class($cat['ikon'] ?? null)) ?>"></i></span>
                  <span class="fw-semibold"><?= esc($cat['nama_kategori']) ?></span>
                </div>
              </td>
              <td><code class="fo-mono small"><?= esc($cat['slug']) ?></code></td>
              <td class="small text-muted"><?= esc($cat['deskripsi'] ?: '-') ?></td>
              <td class="text-center"><span class="fo-badge fo-badge-neutral fo-mono"><?= (int) $cat['total_menu'] ?> menu</span></td>
              <td class="text-end text-nowrap">
                <a href="<?= site_url('admin/categories/edit/' . $cat['id']) ?>" class="btn btn-sm btn-outline-brand">Edit</a>
                <form action="<?= site_url('admin/categories/delete/' . $cat['id']) ?>" method="post" class="d-inline" data-confirm="Hapus kategori '<?= esc($cat['nama_kategori']) ?>'?">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus kategori"><i class="ti ti-trash"></i></button>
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
