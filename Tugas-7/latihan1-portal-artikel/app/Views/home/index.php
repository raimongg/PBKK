<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Hero Banner -->
<section class="hero-banner p-4 p-md-5 mb-4 shadow-sm">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <span class="badge badge-light text-primary px-3 py-2 mb-3">
                <i class="fas fa-graduation-cap mr-1"></i>Portal Resmi Berita &amp; Artikel Kampus
            </span>
            <h1 class="display-5 font-weight-bold mb-3">Informasi Terkini Seputar Akademik, Teknologi &amp; Kemahasiswaan</h1>
            <p class="lead mb-4" style="opacity: 0.92;">
                Temukan berita kampus, panduan praktis pemrograman CodeIgniter 4, serta kontribusi artikel dari dosen dan mahasiswa.
            </p>
            <form action="<?= base_url('/') ?>" method="get" class="mt-2">
                <?php if (! empty($categoryId)): ?>
                    <input type="hidden" name="category" value="<?= esc((string) $categoryId, 'attr') ?>">
                <?php endif; ?>
                <div class="input-group input-group-lg shadow-sm">
                    <input type="text" name="q" class="form-control border-0" placeholder="Cari judul, topik, atau ringkasan artikel..." value="<?= esc($keyword ?? '', 'attr') ?>">
                    <div class="input-group-append">
                        <button class="btn btn-warning font-weight-bold px-4" type="submit">
                            <i class="fas fa-search mr-1"></i>Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-lg-4 d-none d-lg-block text-center">
            <i class="fas fa-book-reader fa-7x" style="opacity: 0.25;"></i>
        </div>
    </div>
</section>

<!-- Category Filter Pills -->
<div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
    <div class="d-flex flex-wrap align-items-center mb-2 mb-md-0">
        <a href="<?= base_url('/' . (! empty($keyword) ? '?q=' . urlencode($keyword) : '')) ?>"
           class="btn btn-sm category-pill mr-2 mb-2 <?= empty($categoryId) ? 'btn-primary shadow-sm' : 'btn-outline-primary bg-white' ?>">
            Semua Kategori
            <span class="badge badge-pill <?= empty($categoryId) ? 'badge-light text-primary' : 'badge-primary' ?> ml-1"><?= esc((string) $totalPublished) ?></span>
        </a>
        <?php foreach ($categories as $cat): ?>
            <?php
            $isActive = (int) ($categoryId ?? 0) === (int) $cat['id'];
            $query    = ['category' => $cat['id']];
            if (! empty($keyword)) {
                $query['q'] = $keyword;
            }
            ?>
            <a href="<?= base_url('/?' . http_build_query($query)) ?>"
               class="btn btn-sm category-pill mr-2 mb-2 <?= $isActive ? 'btn-primary shadow-sm' : 'btn-outline-primary bg-white' ?>">
                <?= esc($cat['name']) ?>
                <span class="badge badge-pill <?= $isActive ? 'badge-light text-primary' : 'badge-primary' ?> ml-1"><?= esc((string) $cat['article_count']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (! empty($keyword) || ! empty($categoryId)): ?>
        <a href="<?= base_url('/') ?>" class="btn btn-sm btn-outline-secondary mb-2">
            <i class="fas fa-times mr-1"></i>Reset Filter
        </a>
    <?php endif; ?>
</div>

<?php if (! empty($keyword) || ! empty($activeCategory)): ?>
    <div class="alert alert-light border shadow-sm mb-4 py-2 px-3 d-flex align-items-center justify-content-between">
        <div>
            <i class="fas fa-filter text-primary mr-2"></i>
            Menampilkan artikel
            <?php if (! empty($activeCategory)): ?>
                kategori <strong><?= esc($activeCategory['name']) ?></strong>
            <?php endif; ?>
            <?php if (! empty($keyword)): ?>
                dengan kata kunci <strong>&ldquo;<?= esc($keyword) ?>&rdquo;</strong>
            <?php endif; ?>
        </div>
        <span class="badge badge-primary"><?= count($articles) ?> ditampilkan</span>
    </div>
<?php endif; ?>

<!-- Articles Grid -->
<?php if (empty($articles)): ?>
    <div class="card border-0 shadow-sm text-center py-5">
        <div class="card-body">
            <i class="fas fa-search fa-3x text-muted mb-3"></i>
            <h5 class="font-weight-bold text-dark">Belum Ada Artikel Ditemukan</h5>
            <p class="text-muted mb-3">Coba ubah kata kunci pencarian atau pilih kategori lainnya.</p>
            <a href="<?= base_url('/') ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-sync-alt mr-1"></i>Tampilkan Semua Artikel
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($articles as $article): ?>
            <div class="col-md-6 col-lg-4 mb-4 d-flex">
                <div class="card article-card shadow-sm w-100 d-flex flex-column">
                    <a href="<?= base_url('artikel/' . $article['id']) ?>" class="text-decoration-none">
                        <?php if (! empty($article['thumbnail']) && is_file(FCPATH . 'uploads/articles/' . $article['thumbnail'])): ?>
                            <img src="<?= base_url('uploads/articles/' . rawurlencode($article['thumbnail'])) ?>"
                                 class="article-thumb" alt="<?= esc($article['title']) ?>">
                        <?php else: ?>
                            <div class="article-thumb d-flex align-items-center justify-content-center bg-light text-muted">
                                <i class="fas fa-image fa-3x"></i>
                            </div>
                        <?php endif; ?>
                    </a>

                    <div class="card-body d-flex flex-column">
                        <div class="mb-2 d-flex align-items-center justify-content-between">
                            <a href="<?= base_url('/?category=' . $article['category_id']) ?>" class="badge badge-primary px-2 py-1">
                                <i class="fas fa-tag mr-1"></i><?= esc($article['category_name']) ?>
                            </a>
                            <small class="text-muted">
                                <i class="far fa-calendar-alt mr-1"></i><?= esc(date('d M Y', strtotime($article['created_at']))) ?>
                            </small>
                        </div>

                        <h5 class="card-title font-weight-bold mb-2">
                            <a href="<?= base_url('artikel/' . $article['id']) ?>" class="text-dark text-decoration-none">
                                <?= esc($article['title']) ?>
                            </a>
                        </h5>

                        <p class="card-text text-muted small flex-grow-1">
                            <?= esc(character_limiter($article['summary'], 130)) ?>
                        </p>

                        <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-2">
                            <small class="text-muted">
                                <i class="fas fa-user-circle text-primary mr-1"></i><?= esc($article['author_name']) ?>
                            </small>
                            <a href="<?= base_url('artikel/' . $article['id']) ?>" class="btn btn-sm btn-outline-primary">
                                Baca <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        <?= $pager->links('articles', 'bootstrap_full') ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
