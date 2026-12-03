<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Kelola Kategori Buku</h1>
    <a href="<?= base_url('/admin/categories/create') ?>" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm mr-1"></i> Tambah Kategori
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <form action="<?= base_url('/admin/categories') ?>" method="get" class="form-inline">
            <input type="text" name="q" value="<?= esc($keyword) ?>" class="form-control form-control-sm mr-2" placeholder="Cari kategori...">
            <button type="submit" class="btn btn-sm btn-primary mr-1"><i class="fas fa-search"></i> Cari</button>
            <?php if ($keyword !== ''): ?>
                <a href="<?= base_url('/admin/categories') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 55px;">#</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th class="text-center">Jumlah Buku</th>
                        <th style="width: 150px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($categories)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada kategori buku.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($categories as $idx => $cat): ?>
                            <tr>
                                <td><?= $idx + 1 ?></td>
                                <td class="font-weight-bold"><?= esc($cat['name']) ?></td>
                                <td><code><?= esc($cat['slug']) ?></code></td>
                                <td class="small text-muted"><?= esc((string) ($cat['description'] ?: '-')) ?></td>
                                <td class="text-center">
                                    <span class="badge badge-info px-2 py-1"><?= (int) $cat['total_books'] ?> Buku</span>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('/admin/categories/edit/' . (int) $cat['id']) ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?= base_url('/admin/categories/delete/' . (int) $cat['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus kategori ini? Semua buku di dalam kategori ini juga akan terhapus.');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            <?= $pager->links('categories', 'bootstrap_full') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
