<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Kategori Menu</h1>
    <a href="<?= site_url('admin/categories/create') ?>" class="btn btn-sm btn-coffee shadow-sm">
        <i class="fas fa-plus mr-1"></i> Tambah Kategori
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Kategori Kopi &amp; Pastry</h6>
    </div>
    <div class="card-body p-0">
        <?php if (empty($categories)): ?>
            <p class="text-center text-muted py-4 mb-0">Belum ada kategori menu.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Nama Kategori</th>
                            <th>Slug</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Jumlah Menu</th>
                            <th class="text-center" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $i => $cat): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td class="font-weight-bold"><?= esc($cat['name']) ?></td>
                                <td><code><?= esc($cat['slug']) ?></code></td>
                                <td class="small text-muted"><?= esc($cat['description'] ?? '-') ?></td>
                                <td class="text-center">
                                    <span class="badge badge-info px-2 py-1"><?= esc($cat['menu_count']) ?></span>
                                </td>
                                <td class="text-center">
                                    <a href="<?= site_url('admin/categories/edit/' . (int) $cat['id']) ?>" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?= site_url('admin/categories/delete/' . (int) $cat['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus kategori ini? Semua menu di dalam kategori ini juga akan terhapus.');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
