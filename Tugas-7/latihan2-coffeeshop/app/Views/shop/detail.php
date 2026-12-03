<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb bg-white shadow-sm">
            <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-coffee">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?= site_url('etalase') ?>" class="text-coffee">Etalase</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= esc($menu['name']) ?></li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm overflow-hidden mb-5">
        <div class="row no-gutters">
            <div class="col-md-5 bg-light">
                <img src="<?= esc(menu_image_url($menu['image'])) ?>" alt="<?= esc($menu['name']) ?>" class="img-fluid w-100 h-100" style="min-height: 320px; object-fit: cover;">
            </div>
            <div class="col-md-7">
                <div class="card-body p-4 p-lg-5">
                    <div class="mb-2">
                        <span class="badge badge-coffee px-2 py-1 mr-2"><?= esc($menu['category_name'] ?? 'Umum') ?></span>
                        <?php if ((int) $menu['is_available'] === 1 && (int) $menu['stock'] > 0): ?>
                            <span class="badge badge-success px-2 py-1">Tersedia (Stok: <?= esc($menu['stock']) ?>)</span>
                        <?php else: ?>
                            <span class="badge badge-danger px-2 py-1">Tidak Tersedia</span>
                        <?php endif; ?>
                    </div>

                    <h1 class="h2 font-weight-bold mb-3"><?= esc($menu['name']) ?></h1>
                    <h3 class="font-weight-bold text-coffee mb-4"><?= esc(format_rupiah($menu['price'])) ?></h3>

                    <h6 class="font-weight-bold text-uppercase text-muted small">Deskripsi Sajian</h6>
                    <p class="text-secondary mb-4" style="line-height: 1.7;">
                        <?= nl2br(esc($menu['description'] ?? 'Racikan spesial dari Kopi Nusantara.')) ?>
                    </p>

                    <?php if ((int) $menu['is_available'] === 1 && (int) $menu['stock'] > 0): ?>
                        <form action="<?= site_url('keranjang/tambah/' . (int) $menu['id']) ?>" method="post" class="mt-4">
                            <?= csrf_field() ?>
                            <div class="form-row align-items-end">
                                <div class="col-sm-4 mb-3 mb-sm-0">
                                    <label for="quantity" class="small font-weight-bold text-muted">Jumlah Pesanan</label>
                                    <input type="number" id="quantity" name="quantity" class="form-control" value="1" min="1" max="<?= (int) $menu['stock'] ?>" required>
                                </div>
                                <div class="col-sm-8">
                                    <button type="submit" class="btn btn-coffee btn-block py-2 font-weight-bold">
                                        <i class="fas fa-cart-plus mr-2"></i>Tambah ke Keranjang
                                    </button>
                                </div>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-warning mb-0">
                            <i class="fas fa-info-circle mr-1"></i> Menu ini sedang tidak tersedia atau stok habis.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if (! empty($relatedMenus)): ?>
        <h4 class="font-weight-bold mb-3">Menu Serupa Lainnya</h4>
        <div class="row">
            <?php foreach ($relatedMenus as $item): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm card-menu">
                        <img src="<?= esc(menu_image_url($item['image'])) ?>" class="card-img-top" alt="<?= esc($item['name']) ?>">
                        <div class="card-body">
                            <h6 class="font-weight-bold mb-1"><?= esc($item['name']) ?></h6>
                            <p class="text-coffee font-weight-bold mb-2"><?= esc(format_rupiah($item['price'])) ?></p>
                            <a href="<?= site_url('menu/' . (int) $item['id']) ?>" class="btn btn-outline-coffee btn-sm btn-block">Lihat Menu</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
