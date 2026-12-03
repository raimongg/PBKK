<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<section class="hero-section">
    <div class="container">
        <?= $this->include('partials/alerts') ?>
        <div class="row align-items-center">
            <div class="col-lg-7 mb-4 mb-lg-0">
                <span class="badge badge-light text-primary px-3 py-2 mb-3 font-weight-bold">
                    <i class="fas fa-book-open mr-1"></i> Perpustakaan Digital Kampus
                </span>
                <h1 class="display-4 font-weight-bold mb-3">Jelajahi Koleksi Buku &amp; Literasi Digital</h1>
                <p class="lead mb-4" style="opacity: 0.92;">
                    Temukan buku pemrograman, basis data, jaringan komputer, hingga karya sastra pilihan.
                    Ajukan peminjaman secara daring dengan cepat dan pantau riwayat bacaan Anda kapan saja.
                </p>
                <form action="<?= base_url('/katalog') ?>" method="get" class="mb-3">
                    <div class="input-group input-group-lg shadow-sm">
                        <input type="text" name="q" class="form-control border-0" placeholder="Cari judul buku, penulis, penerbit, atau kode buku...">
                        <div class="input-group-append">
                            <button class="btn btn-warning font-weight-bold px-4" type="submit">
                                <i class="fas fa-search mr-1"></i> Cari Buku
                            </button>
                        </div>
                    </div>
                </form>
                <div class="d-flex flex-wrap">
                    <a href="<?= base_url('/katalog') ?>" class="btn btn-light text-primary font-weight-bold mr-2 mb-2">
                        <i class="fas fa-th-large mr-1"></i> Lihat Semua Katalog
                    </a>
                    <?php if (! session()->get('isLoggedIn')): ?>
                        <a href="<?= base_url('/register') ?>" class="btn btn-outline-light font-weight-bold mb-2">
                            <i class="fas fa-user-plus mr-1"></i> Daftar Jadi Anggota
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="card bg-white text-dark border-0 shadow-sm p-3 rounded-lg">
                            <i class="fas fa-book fa-2x text-primary mb-2"></i>
                            <h3 class="font-weight-bold mb-0"><?= (int) $totalBooks ?></h3>
                            <small class="text-muted">Judul Buku</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="card bg-white text-dark border-0 shadow-sm p-3 rounded-lg">
                            <i class="fas fa-tags fa-2x text-success mb-2"></i>
                            <h3 class="font-weight-bold mb-0"><?= (int) $totalCategories ?></h3>
                            <small class="text-muted">Kategori</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card bg-white text-dark border-0 shadow-sm p-3 rounded-lg">
                            <i class="fas fa-users fa-2x text-info mb-2"></i>
                            <h3 class="font-weight-bold mb-0"><?= (int) $totalMembers ?></h3>
                            <small class="text-muted">Anggota Aktif</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card bg-white text-dark border-0 shadow-sm p-3 rounded-lg">
                            <i class="fas fa-exchange-alt fa-2x text-warning mb-2"></i>
                            <h3 class="font-weight-bold mb-0"><?= (int) $activeBorrowings ?></h3>
                            <small class="text-muted">Sedang Dipinjam</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="font-weight-bold text-dark mb-1">Kategori Populer</h3>
                <p class="text-muted mb-0">Telusuri koleksi buku berdasarkan bidang minat Anda.</p>
            </div>
            <a href="<?= base_url('/katalog') ?>" class="btn btn-sm btn-outline-primary">
                Semua Kategori <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>

        <div class="row">
            <?php foreach ($categories as $cat): ?>
                <div class="col-md-6 col-lg-3 mb-4">
                    <a href="<?= base_url('/katalog?category=' . (int) $cat['id']) ?>" class="category-pill-card d-block p-4 h-100 shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge badge-primary badge-pill px-3 py-1">
                                <?= (int) $cat['total_books'] ?> Buku
                            </span>
                            <i class="fas fa-folder-open text-primary"></i>
                        </div>
                        <h5 class="font-weight-bold mb-2"><?= esc($cat['name']) ?></h5>
                        <p class="text-muted small mb-0"><?= esc(character_limiter((string) ($cat['description'] ?? ''), 85)) ?></p>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="font-weight-bold text-dark mb-1">Koleksi Buku Pilihan</h3>
                <p class="text-muted mb-0">Buku terbaru dan paling banyak dicari di E-Library.</p>
            </div>
            <a href="<?= base_url('/katalog') ?>" class="btn btn-primary btn-sm">
                Lihat Katalog Lengkap <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>

        <div class="row">
            <?php foreach ($featuredBooks as $book): ?>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card book-card h-100 shadow-sm">
                        <img src="<?= base_url('uploads/books/' . ($book['cover'] ?: 'book-1.png')) ?>"
                             class="book-cover-thumb"
                             alt="<?= esc($book['title']) ?>">
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2 d-flex justify-content-between align-items-center">
                                <span class="badge badge-info"><?= esc($book['category_name']) ?></span>
                                <?php if ((int) $book['stock'] > 0): ?>
                                    <span class="badge badge-success">Stok: <?= (int) $book['stock'] ?></span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Habis</span>
                                <?php endif; ?>
                            </div>
                            <h6 class="card-title font-weight-bold text-dark mb-1">
                                <?= esc($book['title']) ?>
                            </h6>
                            <p class="small text-muted mb-2">
                                <i class="fas fa-user-edit mr-1"></i><?= esc($book['author']) ?>
                            </p>
                            <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                                <small class="text-muted"><?= esc($book['year']) ?></small>
                                <a href="<?= base_url('/buku/' . (int) $book['id']) ?>" class="btn btn-sm btn-outline-primary">
                                    Detail <i class="fas fa-chevron-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
