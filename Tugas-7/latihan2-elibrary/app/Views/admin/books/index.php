<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Kelola Data Buku</h1>
    <a href="<?= base_url('/admin/books/create') ?>" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm mr-1"></i> Tambah Buku
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <form action="<?= base_url('/admin/books') ?>" method="get" class="form-row align-items-center">
            <div class="col-md-5 mb-2 mb-md-0">
                <input type="text" name="q" value="<?= esc($keyword) ?>" class="form-control form-control-sm" placeholder="Cari judul, penulis, kode buku...">
            </div>
            <div class="col-md-4 mb-2 mb-md-0">
                <select name="category" class="form-control form-control-sm">
                    <option value="0">-- Semua Kategori --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= (int) $categoryId === (int) $cat['id'] ? 'selected' : '' ?>>
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-sm btn-primary mr-1"><i class="fas fa-search"></i> Filter</button>
                <a href="<?= base_url('/admin/books') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 65px;">Cover</th>
                        <th>Kode &amp; Judul</th>
                        <th>Kategori</th>
                        <th>Penulis / Penerbit</th>
                        <th class="text-center">Tahun</th>
                        <th class="text-center">Stok</th>
                        <th style="width: 140px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($books)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data buku.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($books as $book): ?>
                            <tr>
                                <td class="text-center">
                                    <img src="<?= base_url('uploads/books/' . ($book['cover'] ?: 'book-1.png')) ?>" alt="<?= esc($book['title']) ?>" class="book-mini-thumb">
                                </td>
                                <td>
                                    <span class="badge badge-secondary mb-1"><?= esc($book['code']) ?></span><br>
                                    <strong><?= esc($book['title']) ?></strong>
                                </td>
                                <td><span class="badge badge-info"><?= esc($book['category_name']) ?></span></td>
                                <td class="small">
                                    <strong><?= esc($book['author']) ?></strong><br>
                                    <span class="text-muted"><?= esc($book['publisher']) ?></span>
                                </td>
                                <td class="text-center"><?= esc($book['year']) ?></td>
                                <td class="text-center">
                                    <span class="badge badge-<?= (int) $book['stock'] > 0 ? 'success' : 'danger' ?> px-2 py-1">
                                        <?= (int) $book['stock'] ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('/admin/books/edit/' . (int) $book['id']) ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?= base_url('/admin/books/delete/' . (int) $book['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?');">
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
            <?= $pager->links('books', 'bootstrap_full') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
