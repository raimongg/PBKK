<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Kelola Kategori</h1>
    <a href="<?= base_url('admin/categories/create') ?>" class="btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50 mr-1"></i>Tambah Kategori
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Kategori Artikel</h6>
    </div>
    <div class="card-body">
        <?php if (empty($categories)): ?>
            <p class="text-center text-muted my-4">Belum ada data kategori.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th width="60">#</th>
                            <th>Nama Kategori</th>
                            <th>Slug</th>
                            <th>Deskripsi</th>
                            <th width="130" class="text-center">Jumlah Artikel</th>
                            <th width="140" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $index => $cat): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td class="font-weight-bold text-dark"><?= esc($cat['name']) ?></td>
                                <td><code><?= esc($cat['slug']) ?></code></td>
                                <td class="small text-muted"><?= esc($cat['description'] ?: '-') ?></td>
                                <td class="text-center">
                                    <span class="badge badge-primary badge-pill px-3 py-1">
                                        <?= esc((string) $cat['article_count']) ?> artikel
                                    </span>
                                </td>
                                <td class="text-center text-nowrap">
                                    <a href="<?= base_url('admin/categories/edit/' . $cat['id']) ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?= base_url('admin/categories/delete/' . $cat['id']) ?>" method="post" class="d-inline"
                                          onsubmit="return confirm('Hapus kategori ini? Semua artikel di dalam kategori ini juga akan terhapus.');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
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
