<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form class="d-flex flex-wrap gap-2 align-items-center" method="get" action="<?= base_url('/admin/categories') ?>">
        <label for="catSearch" class="visually-hidden">Cari kategori</label>
        <input id="catSearch" type="search" name="q" value="<?= esc($search) ?>" class="form-control form-control-sm" style="width: 220px;" placeholder="Cari kategori atau deskripsi...">
        <label for="catStatus" class="visually-hidden">Filter status kategori</label>
        <select id="catStatus" name="status" class="form-select form-select-sm" style="width: 150px;">
            <option value="">Semua Status</option>
            <option value="active" <?= ($status ?? '') === 'active' ? 'selected' : '' ?>>Aktif</option>
            <option value="inactive" <?= ($status ?? '') === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
        </select>
        <button class="btn btn-se-secondary btn-sm" type="submit">Terapkan</button>
        <?php if ($search !== '' || ($status ?? '') !== '') : ?>
            <a href="<?= base_url('/admin/categories') ?>" class="btn btn-se-ghost btn-sm">Reset</a>
        <?php endif ?>
    </form>
    <a href="<?= base_url('/admin/categories/create') ?>" class="btn btn-se-primary btn-sm">
        <i class="ti ti-plus" aria-hidden="true"></i>
        <span>Tambah Kategori</span>
    </a>
</div>

<div class="se-panel overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>Nama Kategori</th>
                <th>Slug</th>
                <th>Produk</th>
                <th>Total Stok</th>
                <th>Status</th>
                <th class="text-end">Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($categories === []) : ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada kategori ditemukan.</td></tr>
            <?php else : ?>
                <?php foreach ($categories as $cat) : ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= esc($cat['name']) ?></div>
                            <div class="small text-muted"><?= esc($cat['description'] ?? '-') ?></div>
                        </td>
                        <td><code class="se-mono small"><?= esc($cat['slug']) ?></code></td>
                        <td>
                            <a href="<?= base_url('/admin/products?category_id=' . (int) $cat['id']) ?>" class="text-decoration-none">
                                <span class="se-badge se-badge-neutral se-mono"><?= (int) $cat['product_count'] ?> produk</span>
                            </a>
                        </td>
                        <td class="se-mono small fw-semibold"><?= number_format((int) ($cat['total_stock'] ?? 0), 0, ',', '.') ?> unit</td>
                        <td>
                            <?php if ((int) $cat['is_active'] === 1) : ?>
                                <span class="se-badge se-badge-success">Aktif</span>
                            <?php else : ?>
                                <span class="se-badge se-badge-neutral">Nonaktif</span>
                            <?php endif ?>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="<?= base_url('/admin/categories/' . $cat['id'] . '/edit') ?>" class="btn btn-se-secondary btn-sm">Edit</a>
                                <form action="<?= base_url('/admin/categories/' . $cat['id'] . '/toggle') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-se-secondary btn-sm">
                                        <?= (int) $cat['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>
                                    </button>
                                </form>
                                <form action="<?= base_url('/admin/categories/' . $cat['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus kategori ini?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-se-ghost btn-sm text-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <?= $pager->links('categories', 'bootstrap_full') ?>
</div>

<?= $this->endSection() ?>
