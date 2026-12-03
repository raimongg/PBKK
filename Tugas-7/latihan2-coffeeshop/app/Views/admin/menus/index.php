<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Daftar Menu Kopi &amp; Pastry</h1>
    <a href="<?= site_url('admin/menus/create') ?>" class="btn btn-sm btn-coffee shadow-sm">
        <i class="fas fa-plus mr-1"></i> Tambah Menu
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <form action="<?= site_url('admin/menus') ?>" method="get" class="form-inline">
            <input type="text" name="q" class="form-control form-control-sm mr-2 mb-2 mb-sm-0" placeholder="Cari nama menu..." value="<?= esc($keyword ?? '') ?>">
            <select name="category" class="form-control form-control-sm mr-2 mb-2 mb-sm-0">
                <option value="">Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= (int) ($selectedCategory ?? 0) === (int) $cat['id'] ? 'selected' : '' ?>>
                        <?= esc($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-sm btn-primary mr-2"><i class="fas fa-filter mr-1"></i> Filter</button>
            <?php if (! empty($keyword) || ! empty($selectedCategory)): ?>
                <a href="<?= site_url('admin/menus') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </form>
    </div>
    <div class="card-body p-0">
        <?php if (empty($menus)): ?>
            <p class="text-center text-muted py-4 mb-0">Belum ada data menu yang cocok.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="thead-light">
                        <tr>
                            <th>Gambar</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th class="text-right">Harga</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($menus as $menu): ?>
                            <tr>
                                <td>
                                    <img src="<?= esc(menu_image_url($menu['image'])) ?>" alt="<?= esc($menu['name']) ?>" class="rounded" style="width: 60px; height: 48px; object-fit: cover;">
                                </td>
                                <td class="align-middle">
                                    <div class="font-weight-bold"><?= esc($menu['name']) ?></div>
                                    <small class="text-muted"><?= esc(character_limiter((string) ($menu['description'] ?? ''), 55)) ?></small>
                                </td>
                                <td class="align-middle">
                                    <span class="badge badge-light border"><?= esc($menu['category_name'] ?? '-') ?></span>
                                </td>
                                <td class="align-middle text-right font-weight-bold"><?= esc(format_rupiah($menu['price'])) ?></td>
                                <td class="align-middle text-center">
                                    <span class="badge <?= (int) $menu['stock'] > 5 ? 'badge-info' : 'badge-danger' ?>"><?= esc($menu['stock']) ?></span>
                                </td>
                                <td class="align-middle text-center">
                                    <?php if ((int) $menu['is_available'] === 1): ?>
                                        <span class="badge badge-success">Tersedia</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="align-middle text-center">
                                    <a href="<?= site_url('admin/menus/edit/' . (int) $menu['id']) ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?= site_url('admin/menus/delete/' . (int) $menu['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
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
            <div class="p-3">
                <?= $pager->links('menus', 'bootstrap_full') ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
