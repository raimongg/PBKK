<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <?= $this->include('partials/alerts') ?>

    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb bg-white shadow-sm">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('/katalog') ?>">Katalog</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= esc($book['title']) ?></li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm overflow-hidden mb-5">
        <div class="row no-gutters">
            <div class="col-md-4 bg-light d-flex align-items-center justify-content-center p-4">
                <img src="<?= base_url('uploads/books/' . ($book['cover'] ?: 'book-1.png')) ?>"
                     alt="<?= esc($book['title']) ?>"
                     class="img-fluid rounded shadow"
                     style="max-height: 400px; object-fit: cover;">
            </div>
            <div class="col-md-8">
                <div class="card-body p-4 p-md-5">
                    <div class="mb-2">
                        <span class="badge badge-info px-3 py-2 mr-2"><?= esc($book['category_name']) ?></span>
                        <?php if ((int) $book['stock'] > 0): ?>
                            <span class="badge badge-success px-3 py-2">
                                <i class="fas fa-check-circle mr-1"></i>Tersedia (<?= (int) $book['stock'] ?> eksemplar)
                            </span>
                        <?php else: ?>
                            <span class="badge badge-danger px-3 py-2">
                                <i class="fas fa-times-circle mr-1"></i>Stok Habis
                            </span>
                        <?php endif; ?>
                    </div>

                    <h2 class="font-weight-bold text-dark mt-2 mb-3"><?= esc($book['title']) ?></h2>

                    <table class="table table-sm table-borderless mb-4">
                        <tr>
                            <th style="width: 150px;" class="text-muted">Kode Buku</th>
                            <td><span class="font-weight-bold"><?= esc($book['code']) ?></span></td>
                        </tr>
                        <tr>
                            <th class="text-muted">Penulis</th>
                            <td><?= esc($book['author']) ?></td>
                        </tr>
                        <tr>
                            <th class="text-muted">Penerbit</th>
                            <td><?= esc($book['publisher']) ?></td>
                        </tr>
                        <tr>
                            <th class="text-muted">Tahun Terbit</th>
                            <td><?= esc($book['year']) ?></td>
                        </tr>
                    </table>

                    <h6 class="font-weight-bold text-uppercase text-muted small">Sinopsis</h6>
                    <p class="text-secondary mb-4" style="line-height: 1.7;">
                        <?= nl2br(esc((string) ($book['synopsis'] ?: 'Belum ada sinopsis untuk buku ini.'))) ?>
                    </p>

                    <div class="border-top pt-4">
                        <?php if (session()->get('isLoggedIn') && session()->get('role') === 'member'): ?>
                            <?php if ($alreadyRequested): ?>
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Anda sudah mengajukan atau sedang meminjam buku ini.
                                    <a href="<?= base_url('/member/borrowings') ?>" class="font-weight-bold ml-1">Lihat Peminjaman Saya</a>
                                </div>
                            <?php elseif ((int) $book['stock'] > 0): ?>
                                <form action="<?= base_url('/member/borrowings/request/' . (int) $book['id']) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <div class="form-group">
                                        <label for="notes" class="small font-weight-bold text-muted">Catatan Peminjaman (Opsional)</label>
                                        <input type="text" id="notes" name="notes" class="form-control" placeholder="Contoh: Untuk referensi tugas mata kuliah PBKK...">
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-hand-holding mr-2"></i>Ajukan Peminjaman (Durasi 7 Hari)
                                    </button>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-lg" disabled>
                                    <i class="fas fa-ban mr-2"></i>Stok Buku Sedang Kosong
                                </button>
                            <?php endif; ?>
                        <?php elseif (session()->get('isLoggedIn') && session()->get('role') === 'admin'): ?>
                            <a href="<?= base_url('/admin/books/edit/' . (int) $book['id']) ?>" class="btn btn-warning font-weight-bold">
                                <i class="fas fa-edit mr-1"></i> Edit Data Buku (Pustakawan)
                            </a>
                        <?php else: ?>
                            <div class="d-flex flex-wrap align-items-center">
                                <a href="<?= base_url('/login') ?>" class="btn btn-primary btn-lg mr-3 mb-2">
                                    <i class="fas fa-sign-in-alt mr-2"></i>Login untuk Meminjam
                                </a>
                                <span class="text-muted small mb-2">
                                    Belum punya akun? <a href="<?= base_url('/register') ?>" class="font-weight-bold">Daftar Anggota Gratis</a>
                                </span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (! empty($relatedBooks)): ?>
        <h4 class="font-weight-bold mb-3">Buku Serupa di Kategori <?= esc($book['category_name']) ?></h4>
        <div class="row">
            <?php foreach ($relatedBooks as $rel): ?>
                <div class="col-md-4 mb-4">
                    <div class="card book-card h-100 shadow-sm">
                        <img src="<?= base_url('uploads/books/' . ($rel['cover'] ?: 'book-1.png')) ?>" class="book-cover-thumb" alt="<?= esc($rel['title']) ?>">
                        <div class="card-body d-flex flex-column">
                            <h6 class="font-weight-bold text-dark mb-1"><?= esc($rel['title']) ?></h6>
                            <p class="small text-muted mb-3"><?= esc($rel['author']) ?> &bull; <?= esc($rel['year']) ?></p>
                            <a href="<?= base_url('/buku/' . (int) $rel['id']) ?>" class="btn btn-sm btn-outline-primary mt-auto">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
