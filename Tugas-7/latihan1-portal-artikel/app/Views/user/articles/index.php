<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Artikel Saya</h1>
    <a href="<?= base_url('user/articles/create') ?>" class="btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50 mr-1"></i>Tulis Artikel Baru
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body py-3">
        <form action="<?= base_url('user/articles') ?>" method="get" class="form-row align-items-center">
            <div class="col-md-4 mb-2 mb-md-0">
                <input type="text" name="q" class="form-control form-control-sm"
                       placeholder="Cari artikel Anda..." value="<?= esc($keyword ?? '', 'attr') ?>">
            </div>
            <div class="col-md-3 mb-2 mb-md-0">
                <select name="category" class="form-control form-control-sm">
                    <option value="">-- Semua Kategori --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= esc((string) $cat['id'], 'attr') ?>" <?= (int) ($categoryId ?? 0) === (int) $cat['id'] ? 'selected' : '' ?>>
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <select name="status" class="form-control form-control-sm">
                    <option value="">-- Semua Status --</option>
                    <option value="published" <?= ($status ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= ($status ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                </select>
            </div>
            <div class="col-md-3 text-md-right">
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="fas fa-search mr-1"></i>Filter
                </button>
                <a href="<?= base_url('user/articles') ?>" class="btn btn-sm btn-outline-secondary ml-1">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Artikel Kontribusi Anda</h6>
    </div>
    <div class="card-body">
        <?php if (empty($articles)): ?>
            <div class="text-center py-4">
                <p class="text-muted mb-3">Belum ada artikel yang cocok dengan filter atau Anda belum menulis artikel.</p>
                <a href="<?= base_url('user/articles/create') ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i>Tulis Artikel Baru
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="thead-light">
                        <tr>
                            <th width="85">Thumbnail</th>
                            <th>Judul Artikel</th>
                            <th width="140">Kategori</th>
                            <th width="100" class="text-center">Status</th>
                            <th width="115">Tanggal</th>
                            <th width="145" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($articles as $article): ?>
                            <tr>
                                <td class="text-center">
                                    <?php if (! empty($article['thumbnail']) && is_file(FCPATH . 'uploads/articles/' . $article['thumbnail'])): ?>
                                        <img src="<?= base_url('uploads/articles/' . rawurlencode($article['thumbnail'])) ?>"
                                             alt="<?= esc($article['title']) ?>" class="thumb-preview">
                                    <?php else: ?>
                                        <span class="badge badge-light border text-muted">No Img</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="font-weight-bold text-dark"><?= esc($article['title']) ?></div>
                                    <div class="small text-muted"><?= esc(character_limiter($article['summary'], 90)) ?></div>
                                </td>
                                <td><span class="badge badge-info"><?= esc($article['category_name']) ?></span></td>
                                <td class="text-center">
                                    <?php if ($article['status'] === 'published'): ?>
                                        <span class="badge badge-success">Published</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Draft</span>
                                    <?php endif; ?>
                                </td>
                                <td class="small text-muted"><?= esc(date('d M Y', strtotime($article['created_at']))) ?></td>
                                <td class="text-center text-nowrap">
                                    <a href="<?= base_url('artikel/' . $article['id']) ?>" target="_blank" class="btn btn-sm btn-info" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= base_url('user/articles/edit/' . $article['id']) ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?= base_url('user/articles/delete/' . $article['id']) ?>" method="post" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus artikel ini?');">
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

            <div class="mt-3">
                <?= $pager->links('articles', 'bootstrap_full') ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
