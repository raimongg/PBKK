<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <?= $this->include('partials/alerts') ?>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h2 class="font-weight-bold text-dark mb-1">
                <i class="fas fa-book text-primary mr-2"></i>Katalog Buku Digital
            </h2>
            <p class="text-muted mb-0">Cari dan filter koleksi buku berdasarkan judul, penulis, kode, atau kategori.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="<?= base_url('/katalog') ?>" method="get" class="form-row align-items-end">
                <div class="col-md-5 mb-2 mb-md-0">
                    <label for="q" class="small font-weight-bold text-muted">Kata Kunci</label>
                    <input type="text" id="q" name="q" value="<?= esc($keyword) ?>" class="form-control" placeholder="Judul, penulis, penerbit, atau kode buku...">
                </div>
                <div class="col-md-4 mb-2 mb-md-0">
                    <label for="category" class="small font-weight-bold text-muted">Kategori Buku</label>
                    <select id="category" name="category" class="form-control">
                        <option value="0">-- Semua Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int) $cat['id'] ?>" <?= (int) $categoryId === (int) $cat['id'] ? 'selected' : '' ?>>
                                <?= esc($cat['name']) ?> (<?= (int) $cat['total_books'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 d-flex">
                    <button type="submit" class="btn btn-primary btn-block mr-2">
                        <i class="fas fa-search mr-1"></i> Cari
                    </button>
                    <a href="<?= base_url('/katalog') ?>" class="btn btn-outline-secondary" title="Reset Filter">
                        <i class="fas fa-redo"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <?php if (empty($books)): ?>
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                <h5 class="font-weight-bold">Buku tidak ditemukan</h5>
                <p class="text-muted mb-3">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                <a href="<?= base_url('/katalog') ?>" class="btn btn-primary btn-sm">Tampilkan Semua Buku</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($books as $book): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card book-card h-100 shadow-sm">
                        <img src="<?= base_url('uploads/books/' . ($book['cover'] ?: 'book-1.png')) ?>"
                             class="book-cover-thumb"
                             alt="<?= esc($book['title']) ?>">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge badge-info"><?= esc($book['category_name']) ?></span>
                                <?php if ((int) $book['stock'] > 0): ?>
                                    <span class="badge badge-success">Tersedia (<?= (int) $book['stock'] ?>)</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Stok Habis</span>
                                <?php endif; ?>
                            </div>
                            <small class="text-muted mb-1">Kode: <?= esc($book['code']) ?></small>
                            <h5 class="card-title font-weight-bold text-dark mb-1"><?= esc($book['title']) ?></h5>
                            <p class="small text-muted mb-2">
                                <i class="fas fa-user-edit mr-1"></i><?= esc($book['author']) ?> &bull; <?= esc($book['year']) ?>
                            </p>
                            <p class="card-text small text-secondary mb-3">
                                <?= esc(character_limiter((string) ($book['synopsis'] ?? ''), 105)) ?>
                            </p>
                            <div class="mt-auto">
                                <a href="<?= base_url('/buku/' . (int) $book['id']) ?>" class="btn btn-primary btn-sm btn-block">
                                    <i class="fas fa-eye mr-1"></i> Lihat Detail &amp; Pinjam
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-4">
            <?= $pager->links('books', 'bootstrap_full') ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
