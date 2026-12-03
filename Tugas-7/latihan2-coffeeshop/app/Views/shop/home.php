<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-coffee py-5 mb-5 shadow-sm">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge badge-warning text-dark px-3 py-2 mb-3 font-weight-bold">
                    <i class="fas fa-seedling mr-1"></i> 100% Biji Kopi Nusantara Pilihan
                </span>
                <h1 class="display-4 font-weight-bold mb-3">Cita Rasa Kopi Terbaik dari Sabang hingga Merauke</h1>
                <p class="lead text-light mb-4">
                    Nikmati racikan espresso signature, seduhan manual single-origin Aceh Gayo &amp; Toraja, serta pastry hangat buatan kedai setiap hari.
                </p>
                <div class="d-flex flex-wrap">
                    <a href="<?= site_url('etalase') ?>" class="btn btn-warning btn-lg font-weight-bold text-dark mr-3 mb-2 shadow">
                        <i class="fas fa-coffee mr-2"></i>Lihat Etalase Menu
                    </a>
                    <a href="<?= site_url('keranjang') ?>" class="btn btn-outline-light btn-lg mb-2">
                        <i class="fas fa-shopping-cart mr-2"></i>Keranjang (<?= esc(cart_total_items()) ?>)
                    </a>
                </div>
            </div>
            <div class="col-lg-5 text-center mt-4 mt-lg-0">
                <div class="card bg-white text-dark border-0 shadow-lg rounded-lg overflow-hidden">
                    <img src="<?= esc(menu_image_url('menu-1.png')) ?>" alt="Kopi Nusantara Signature" class="img-fluid" style="height: 260px; object-fit: cover;">
                    <div class="card-body py-3">
                        <h5 class="font-weight-bold mb-1 text-coffee">Signature: Kopi Susu Gula Aren</h5>
                        <p class="small text-muted mb-0">Diseduh segar sesuai pesanan &bull; Dine-In, Takeaway &amp; Delivery</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Category Showcase -->
<section class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="font-weight-bold mb-1">Kategori Pilihan</h2>
            <p class="text-muted mb-0">Temukan minuman dan kudapan sesuai selera Anda</p>
        </div>
        <a href="<?= site_url('etalase') ?>" class="btn btn-outline-coffee btn-sm">Semua Menu &rarr;</a>
    </div>

    <div class="row">
        <?php
        $icons = [
            'espresso-based' => 'fa-mug-hot',
            'manual-brew'    => 'fa-flask',
            'non-coffee'     => 'fa-leaf',
            'pastry-bakery'  => 'fa-bread-slice',
        ];
        ?>
        <?php foreach ($categories as $cat): ?>
            <div class="col-md-6 col-lg-3 mb-4">
                <a href="<?= site_url('etalase?category=' . (int) $cat['id']) ?>" class="text-decoration-none text-dark">
                    <div class="card h-100 border-0 shadow-sm card-menu text-center p-3">
                        <div class="card-body">
                            <div class="mb-3">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-coffee-dark text-warning" style="width: 60px; height: 60px;">
                                    <i class="fas <?= esc($icons[$cat['slug']] ?? 'fa-coffee') ?> fa-lg"></i>
                                </span>
                            </div>
                            <h5 class="font-weight-bold mb-1"><?= esc($cat['name']) ?></h5>
                            <p class="small text-muted mb-2"><?= esc(character_limiter((string) ($cat['description'] ?? ''), 70)) ?></p>
                            <span class="badge badge-coffee px-2 py-1"><?= esc($cat['menu_count']) ?> Menu</span>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Featured Menu Cards -->
<section class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="font-weight-bold mb-1">Menu Unggulan Hari Ini</h2>
            <p class="text-muted mb-0">Favorit para penikmat Kopi Nusantara</p>
        </div>
        <a href="<?= site_url('etalase') ?>" class="btn btn-coffee btn-sm">Jelajahi Semua Menu</a>
    </div>

    <div class="row">
        <?php foreach ($featuredMenus as $menu): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm card-menu">
                    <img src="<?= esc(menu_image_url($menu['image'])) ?>" class="card-img-top" alt="<?= esc($menu['name']) ?>">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge badge-coffee"><?= esc($menu['category_name'] ?? 'Menu') ?></span>
                            <small class="text-muted">Stok: <?= esc($menu['stock']) ?></small>
                        </div>
                        <h5 class="card-title font-weight-bold mb-1">
                            <a href="<?= site_url('menu/' . (int) $menu['id']) ?>" class="text-dark text-decoration-none">
                                <?= esc($menu['name']) ?>
                            </a>
                        </h5>
                        <p class="card-text small text-muted flex-grow-1">
                            <?= esc(character_limiter((string) ($menu['description'] ?? ''), 95)) ?>
                        </p>
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                            <span class="h5 font-weight-bold text-coffee mb-0"><?= esc(format_rupiah($menu['price'])) ?></span>
                            <div>
                                <a href="<?= site_url('menu/' . (int) $menu['id']) ?>" class="btn btn-outline-coffee btn-sm mr-1">Detail</a>
                                <?php if ((int) $menu['stock'] > 0): ?>
                                    <form action="<?= site_url('keranjang/tambah/' . (int) $menu['id']) ?>" method="post" class="d-inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-coffee btn-sm" title="Tambah ke Keranjang">
                                            <i class="fas fa-cart-plus"></i>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Habis</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?= $this->endSection() ?>
