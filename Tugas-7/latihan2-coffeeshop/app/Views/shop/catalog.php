<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<div class="container py-4">
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h1 class="h2 font-weight-bold mb-1"><i class="fas fa-coffee text-coffee mr-2"></i>Etalase Menu</h1>
            <p class="text-muted mb-0">Pilih racikan kopi dan pastry favorit Anda lalu tambahkan ke keranjang.</p>
        </div>
        <div class="col-md-6 mt-3 mt-md-0">
            <form action="<?= site_url('etalase') ?>" method="get" class="form-inline justify-content-md-end">
                <div class="input-group mr-2 mb-2 mb-sm-0">
                    <input type="text" name="q" class="form-control" placeholder="Cari kopi atau pastry..." value="<?= esc($keyword ?? '') ?>">
                </div>
                <select name="category" class="form-control mr-2 mb-2 mb-sm-0">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= (int) ($selectedCategory ?? 0) === (int) $cat['id'] ? 'selected' : '' ?>>
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-coffee"><i class="fas fa-search mr-1"></i> Cari</button>
                <?php if (! empty($keyword) || ! empty($selectedCategory)): ?>
                    <a href="<?= site_url('etalase') ?>" class="btn btn-outline-secondary ml-2">Reset</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Category Pills -->
    <div class="mb-4">
        <a href="<?= site_url('etalase') ?>" class="btn btn-sm <?= empty($selectedCategory) ? 'btn-coffee' : 'btn-outline-coffee' ?> mr-1 mb-1">
            Semua
        </a>
        <?php foreach ($categories as $cat): ?>
            <a href="<?= site_url('etalase?category=' . (int) $cat['id'] . (! empty($keyword) ? '&q=' . urlencode($keyword) : '')) ?>"
               class="btn btn-sm <?= (int) ($selectedCategory ?? 0) === (int) $cat['id'] ? 'btn-coffee' : 'btn-outline-coffee' ?> mr-1 mb-1">
                <?= esc($cat['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($menus)): ?>
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h5 class="font-weight-bold">Menu tidak ditemukan</h5>
                <p class="text-muted">Coba ubah kata kunci pencarian atau pilih kategori lainnya.</p>
                <a href="<?= site_url('etalase') ?>" class="btn btn-coffee">Tampilkan Semua Menu</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($menus as $menu): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm card-menu">
                        <a href="<?= site_url('menu/' . (int) $menu['id']) ?>">
                            <img src="<?= esc(menu_image_url($menu['image'])) ?>" class="card-img-top" alt="<?= esc($menu['name']) ?>">
                        </a>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge badge-coffee"><?= esc($menu['category_name'] ?? 'Umum') ?></span>
                                <?php if ((int) $menu['stock'] > 0): ?>
                                    <span class="badge badge-light border text-success">Stok: <?= esc($menu['stock']) ?></span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Stok Habis</span>
                                <?php endif; ?>
                            </div>
                            <h5 class="card-title font-weight-bold mb-1">
                                <a href="<?= site_url('menu/' . (int) $menu['id']) ?>" class="text-dark text-decoration-none">
                                    <?= esc($menu['name']) ?>
                                </a>
                            </h5>
                            <p class="card-text small text-muted flex-grow-1">
                                <?= esc(character_limiter((string) ($menu['description'] ?? ''), 100)) ?>
                            </p>
                            <div class="mt-3 pt-2 border-top">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="h5 font-weight-bold text-coffee mb-0"><?= esc(format_rupiah($menu['price'])) ?></span>
                                    <a href="<?= site_url('menu/' . (int) $menu['id']) ?>" class="small text-coffee font-weight-bold">Lihat Detail &rarr;</a>
                                </div>
                                <?php if ((int) $menu['stock'] > 0): ?>
                                    <form action="<?= site_url('keranjang/tambah/' . (int) $menu['id']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-coffee btn-block btn-sm">
                                            <i class="fas fa-cart-plus mr-1"></i> Tambah ke Keranjang
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <button type="button" class="btn btn-secondary btn-block btn-sm" disabled>Sedang Habis</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-4">
            <?= $pager->links('menus', 'bootstrap_full') ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
