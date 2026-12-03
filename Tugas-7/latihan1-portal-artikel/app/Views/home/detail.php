<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb bg-white shadow-sm rounded px-3 py-2">
        <li class="breadcrumb-item"><a href="<?= base_url('/') ?>"><i class="fas fa-home mr-1"></i>Beranda</a></li>
        <li class="breadcrumb-item">
            <a href="<?= base_url('/?category=' . $article['category_id']) ?>"><?= esc($article['category_name']) ?></a>
        </li>
        <li class="breadcrumb-item active text-truncate" style="max-width: 340px;" aria-current="page">
            <?= esc($article['title']) ?>
        </li>
    </ol>
</nav>

<div class="row">
    <div class="col-lg-8 mb-4">
        <article class="card border-0 shadow-sm rounded overflow-hidden">
            <?php if (! empty($article['thumbnail']) && is_file(FCPATH . 'uploads/articles/' . $article['thumbnail'])): ?>
                <img src="<?= base_url('uploads/articles/' . rawurlencode($article['thumbnail'])) ?>"
                     class="w-100" style="max-height: 400px; object-fit: cover;"
                     alt="<?= esc($article['title']) ?>">
            <?php endif; ?>

            <div class="card-body p-4 p-md-5">
                <div class="d-flex flex-wrap align-items-center mb-3">
                    <a href="<?= base_url('/?category=' . $article['category_id']) ?>" class="badge badge-primary px-3 py-2 mr-2 mb-1">
                        <i class="fas fa-tag mr-1"></i><?= esc($article['category_name']) ?>
                    </a>
                    <?php if ($article['status'] === 'draft'): ?>
                        <span class="badge badge-warning px-3 py-2 mr-2 mb-1">
                            <i class="fas fa-eye-slash mr-1"></i>Draft (Pratinjau)
                        </span>
                    <?php endif; ?>
                    <span class="text-muted small mr-3 mb-1">
                        <i class="fas fa-user-circle text-primary mr-1"></i><?= esc($article['author_name']) ?>
                    </span>
                    <span class="text-muted small mb-1">
                        <i class="far fa-calendar-alt mr-1"></i><?= esc(date('d F Y, H:i', strtotime($article['created_at']))) ?> WIB
                    </span>
                </div>

                <h1 class="h2 font-weight-bold text-dark mb-3"><?= esc($article['title']) ?></h1>

                <div class="alert alert-light border-left border-primary py-3 px-4 mb-4" style="border-left-width: 4px !important;">
                    <strong class="text-primary d-block small text-uppercase mb-1">Ringkasan</strong>
                    <p class="mb-0 text-secondary"><?= esc($article['summary']) ?></p>
                </div>

                <div class="article-content">
                    <?= nl2br(esc($article['content'])) ?>
                </div>

                <hr class="my-4">

                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <a href="<?= base_url('/') ?>" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left mr-1"></i>Kembali ke Beranda
                    </a>
                    <small class="text-muted mt-2 mt-sm-0">
                        Diperbarui: <?= esc(date('d M Y, H:i', strtotime($article['updated_at'] ?? $article['created_at']))) ?> WIB
                    </small>
                </div>
            </div>
        </article>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white font-weight-bold text-primary">
                <i class="fas fa-tags mr-1"></i>Kategori Artikel
            </div>
            <div class="list-group list-group-flush">
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= base_url('/?category=' . $cat['id']) ?>"
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= (int) $cat['id'] === (int) $article['category_id'] ? 'active' : '' ?>">
                        <span><?= esc($cat['name']) ?></span>
                        <span class="badge badge-pill <?= (int) $cat['id'] === (int) $article['category_id'] ? 'badge-light text-primary' : 'badge-primary' ?>">
                            <?= esc((string) $cat['article_count']) ?>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white font-weight-bold text-primary">
                <i class="fas fa-newspaper mr-1"></i>Artikel Terkait
            </div>
            <div class="card-body">
                <?php if (empty($relatedArticles)): ?>
                    <p class="text-muted small mb-0">Belum ada artikel terkait pada kategori ini.</p>
                <?php else: ?>
                    <?php foreach ($relatedArticles as $idx => $rel): ?>
                        <div class="media <?= $idx > 0 ? 'mt-3 pt-3 border-top' : '' ?>">
                            <?php if (! empty($rel['thumbnail']) && is_file(FCPATH . 'uploads/articles/' . $rel['thumbnail'])): ?>
                                <img src="<?= base_url('uploads/articles/' . rawurlencode($rel['thumbnail'])) ?>"
                                     class="mr-3 rounded" style="width: 72px; height: 54px; object-fit: cover;"
                                     alt="<?= esc($rel['title']) ?>">
                            <?php endif; ?>
                            <div class="media-body">
                                <h6 class="mt-0 mb-1 small font-weight-bold">
                                    <a href="<?= base_url('artikel/' . $rel['id']) ?>" class="text-dark">
                                        <?= esc(character_limiter($rel['title'], 65)) ?>
                                    </a>
                                </h6>
                                <small class="text-muted">
                                    <i class="far fa-calendar-alt mr-1"></i><?= esc(date('d M Y', strtotime($rel['created_at']))) ?>
                                </small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
