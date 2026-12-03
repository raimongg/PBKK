<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Dashboard Penulis</h1>
        <p class="text-muted small mb-0">Halo, <?= esc(session()->get('name')) ?>! Kelola artikel dan profil Anda di sini.</p>
    </div>
    <a href="<?= base_url('user/articles/create') ?>" class="btn btn-sm btn-primary shadow-sm mt-2 mt-sm-0">
        <i class="fas fa-pen-nib fa-sm text-white-50 mr-1"></i>Tulis Artikel Baru
    </a>
</div>

<!-- Stats Cards -->
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Artikel Saya</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800"><?= esc((string) $myTotalArticles) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Sudah Terbit</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800"><?= esc((string) $myPublishedArticles) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Masih Draft</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800"><?= esc((string) $myDraftArticles) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-edit fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Kategori Tersedia</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800"><?= esc((string) $totalCategories) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-tags fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent User Articles -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-newspaper mr-1"></i>Artikel Terbaru Anda
        </h6>
        <a href="<?= base_url('user/articles') ?>" class="btn btn-sm btn-outline-primary">
            Kelola Semua <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    <div class="card-body">
        <?php if (empty($recentArticles)): ?>
            <div class="text-center py-4">
                <p class="text-muted mb-3">Anda belum menulis artikel apa pun.</p>
                <a href="<?= base_url('user/articles/create') ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i>Mulai Menulis Artikel Pertama
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentArticles as $article): ?>
                            <tr>
                                <td class="font-weight-bold text-dark"><?= esc(character_limiter($article['title'], 65)) ?></td>
                                <td><span class="badge badge-info"><?= esc($article['category_name']) ?></span></td>
                                <td>
                                    <?php if ($article['status'] === 'published'): ?>
                                        <span class="badge badge-success">Published</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Draft</span>
                                    <?php endif; ?>
                                </td>
                                <td class="small text-muted"><?= esc(date('d M Y', strtotime($article['created_at']))) ?></td>
                                <td class="text-right text-nowrap">
                                    <a href="<?= base_url('artikel/' . $article['id']) ?>" target="_blank" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= base_url('user/articles/edit/' . $article['id']) ?>" class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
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
