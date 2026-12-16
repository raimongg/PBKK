<?= $this->extend('layouts/front') ?>

<?= $this->section('content') ?>
<!-- Asymmetric Split Hero (Unified Page Theme, Real Editorial Photography, Max 3 Text Elements) -->
<section class="fo-hero-split">
  <div class="row align-items-center gy-4 gx-lg-5">
    <div class="col-lg-6">
      <h1 class="fo-hero-title">Satu restoran, banyak cita rasa dunia.</h1>
      <p class="fo-hero-sub">
        Sugeng rawuh di ManganRek. Pesan hidangan lintas negara lewat Delivery Order, Online Order, atau Dine In lebih cepat.
      </p>
      <div class="d-flex flex-wrap gap-2">
        <a href="#katalog-menu" class="btn btn-brand px-4">
          <i class="ti ti-tools-kitchen-2"></i><span>Lihat Menu</span>
        </a>
        <?php if (! session()->get('isLoggedIn')): ?>
          <a href="<?= site_url('register') ?>" class="btn btn-ghost px-4">
            <span>Daftar Akun</span>
          </a>
        <?php elseif (session()->get('user_role') === 'customer'): ?>
          <a href="<?= site_url('orders') ?>" class="btn btn-ghost px-4">
            <i class="ti ti-receipt"></i><span>Pesanan Saya</span>
          </a>
        <?php endif; ?>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="fo-hero-media">
        <img src="<?= base_url('uploads/menus/hero-feast.jpg') ?>" alt="Sajian hidangan Nusantara dan mancanegara ManganRek" fetchpriority="high">
      </div>
    </div>
  </div>
</section>

<!-- Bar Tipe Layanan + Promo Voucher Aktif (Compact Functional Bar Below Hero) -->
<section class="mb-5">
  <div class="fo-surface p-3 p-md-4">
    <div class="row g-3 align-items-center">
      <div class="col-lg-6">
        <div class="small fw-bold text-dark mb-2">Pilih Tipe Pemesanan</div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
          <button type="button" class="fo-ordertype-btn active" data-store-ordertype="dine_in">
            <i class="ti ti-building-store text-brand"></i><span>Dine In</span>
          </button>
          <button type="button" class="fo-ordertype-btn" data-store-ordertype="take_away">
            <i class="ti ti-shopping-bag text-brand"></i><span>Online Order</span>
          </button>
          <button type="button" class="fo-ordertype-btn" data-store-ordertype="delivery">
            <i class="ti ti-motorbike text-brand"></i><span>Delivery Order</span>
          </button>
          <button type="button" class="btn btn-sm btn-outline-brand" data-bs-toggle="modal" data-bs-target="#qrTableModal">
            <i class="ti ti-qrcode"></i><span>Scan QR Meja</span>
          </button>
          <a href="<?= site_url('booking') ?>" class="btn btn-sm btn-brand">
            <i class="ti ti-calendar-event"></i><span>Booking Tempat</span>
          </a>
        </div>
        <div id="storeOrderTypeInfo" class="small text-muted mt-2">
          Dine In - makan di tempat tanpa antre, dukung scan QR meja dan booking tempat ber-DP.
        </div>
      </div>

      <?php if (! empty($vouchers)): ?>
        <div class="col-lg-6 border-lg-start">
          <div class="small fw-bold text-dark mb-2">Promo &amp; Voucher Aktif (Klik untuk salin)</div>
          <div class="d-flex flex-wrap gap-2">
            <?php foreach ($vouchers as $v): ?>
              <button type="button" class="fo-promo-chip" data-copy-voucher="<?= esc($v['kode']) ?>" title="Salin kode <?= esc($v['kode']) ?>">
                <i class="ti ti-ticket text-brand"></i>
                <strong class="fo-mono"><?= esc($v['kode']) ?></strong>
                <span class="text-muted small"><?= esc($v['nama_promo']) ?></span>
              </button>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Section: Paling Sering Dipesan (Distinct Horizontal Scroll-Snap Layout Family) -->
<?php if (! empty($bestSellers) && empty($activeCategory) && empty($keyword) && empty($priceRange) && ! $onlyFavorites): ?>
  <section class="mb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
      <div>
        <h2 class="h4 fw-bold mb-1">Paling Sering Dipesan</h2>
        <p class="text-muted small mb-0">Menu terlaris pilihan pelanggan dengan rating terbaik minggu ini.</p>
      </div>
    </div>

    <div class="fo-bestseller-track">
      <?php foreach ($bestSellers as $bs): ?>
        <?php $bsSoldOut = (int) $bs['stok'] <= 0; ?>
        <div class="fo-bestseller-card">
          <img src="<?= esc($bs['image_url']) ?>" alt="<?= esc($bs['nama_menu']) ?>" class="fo-bestseller-thumb" loading="lazy">
          <div class="flex-grow-1 min-w-0">
            <div class="d-flex align-items-center gap-1 mb-1">
              <span class="fo-badge fo-badge-accent"><i class="ti ti-flame"></i>Terlaris</span>
              <?php if ($bs['rating_count'] > 0): ?>
                <span class="small fo-mono text-dark fw-semibold ms-1"><i class="ti ti-star-filled fo-star"></i> <?= $bs['rating_avg'] ?></span>
              <?php endif; ?>
            </div>
            <a href="<?= esc($bs['detail_url']) ?>" data-quickview="<?= (int) $bs['id'] ?>" class="fw-bold text-dark text-decoration-none d-block text-truncate small" title="<?= esc($bs['nama_menu']) ?>">
              <?= esc($bs['nama_menu']) ?>
            </a>
            <div class="d-flex align-items-center justify-content-between gap-2 mt-2">
              <span class="fo-mono fw-bold text-brand small text-nowrap"><?= format_rupiah($bs['harga']) ?></span>
              <div class="flex-shrink-0" data-card-action="<?= (int) $bs['id'] ?>" data-stok="<?= (int) $bs['stok'] ?>">
                <?php if ($bsSoldOut): ?>
                  <button type="button" class="btn btn-sm btn-ghost" disabled>Habis</button>
                <?php elseif (session()->get('isLoggedIn') && session()->get('user_role') === 'customer'): ?>
                  <?php if ((int) $bs['cart_qty'] > 0): ?>
                    <div class="fo-qty-stepper" data-stepper-menu="<?= (int) $bs['id'] ?>" data-max-stok="<?= (int) $bs['stok'] ?>">
                      <button type="button" data-step-delta="-1" aria-label="Kurangi"><i class="ti ti-minus"></i></button>
                      <span class="fo-qty-val"><?= (int) $bs['cart_qty'] ?></span>
                      <button type="button" data-step-delta="1" aria-label="Tambah"><i class="ti ti-plus"></i></button>
                    </div>
                  <?php else: ?>
                    <button type="button" class="btn btn-sm btn-brand" data-quick-add="<?= (int) $bs['id'] ?>" data-max-stok="<?= (int) $bs['stok'] ?>">
                      <i class="ti ti-plus"></i><span>Tambah</span>
                    </button>
                  <?php endif; ?>
                <?php elseif (! session()->get('isLoggedIn')): ?>
                  <a href="<?= site_url('login') ?>" class="btn btn-sm btn-outline-brand">Pesan</a>
                <?php else: ?>
                  <button type="button" class="btn btn-sm btn-ghost" data-quickview="<?= (int) $bs['id'] ?>">Detail</button>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
<?php endif; ?>

<!-- Katalog Menu Utama: Live Search + Filter Kategori + Rentang Harga + Favorit -->
<section id="katalog-menu">
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
      <h2 class="h3 fw-bold mb-1">Katalog Menu Hari Ini</h2>
      <p class="text-muted small mb-0">Cari berdasarkan nama, kategori, atau rentang harga secara langsung.</p>
    </div>
    <div id="catalogResultCount" class="small text-muted fo-mono"><?= count($menus) ?> menu ditemukan</div>
  </div>

  <div class="fo-surface p-3 p-md-4 mb-4">
    <form id="catalogFilterForm" action="<?= site_url('/') ?>" method="get" class="row g-3 align-items-end">
      <?php if ($activeCategory): ?>
        <input type="hidden" name="category" value="<?= (int) $activeCategory ?>">
      <?php endif; ?>

      <div class="col-md-5">
        <label for="searchMenu" class="form-label">Pencarian Langsung</label>
        <div class="input-group">
          <span class="input-group-text"><i class="ti ti-search"></i></span>
          <input type="text" id="searchMenu" name="q" class="form-control" placeholder="Ketik nasi goreng, kopi susu, dimsum..." value="<?= esc((string) $keyword) ?>" autocomplete="off">
        </div>
      </div>

      <div class="col-6 col-md-2">
        <label for="minPriceInput" class="form-label">Harga Min (Rp)</label>
        <input type="number" id="minPriceInput" name="min_price" class="form-control fo-mono" placeholder="0" min="0" step="5000" value="<?= esc($minPrice !== null ? (string) (int) $minPrice : '') ?>">
      </div>

      <div class="col-6 col-md-2">
        <label for="maxPriceInput" class="form-label">Harga Maks (Rp)</label>
        <input type="number" id="maxPriceInput" name="max_price" class="form-control fo-mono" placeholder="100000" min="0" step="5000" value="<?= esc($maxPrice !== null ? (string) (int) $maxPrice : '') ?>">
      </div>

      <div class="col-md-3">
        <label for="sortMenu" class="form-label">Urutkan</label>
        <select id="sortMenu" name="sort" class="form-select">
          <option value="">Terbaru</option>
          <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Harga: Termurah</option>
          <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Harga: Termahal</option>
          <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Nama: A - Z</option>
        </select>
      </div>
    </form>

    <!-- Preset Rentang Harga -->
    <div class="d-flex flex-wrap align-items-center gap-2 pt-3 mt-3 border-top">
      <span class="small fw-semibold text-muted me-1">Rentang Harga:</span>
      <button type="button" class="fo-cat-tab <?= empty($priceRange) ? 'active' : '' ?>" data-price-preset="">Semua Harga</button>
      <button type="button" class="fo-cat-tab <?= $priceRange === 'under20' ? 'active' : '' ?>" data-price-preset="under20">&lt; Rp 20rb</button>
      <button type="button" class="fo-cat-tab <?= $priceRange === '20to50' ? 'active' : '' ?>" data-price-preset="20to50">Rp 20rb - 50rb</button>
      <button type="button" class="fo-cat-tab <?= $priceRange === 'over50' ? 'active' : '' ?>" data-price-preset="over50">&gt; Rp 50rb</button>
    </div>

    <!-- Category Tabs + Favorit Saya -->
    <div class="d-flex gap-2 overflow-auto pt-3 mt-3 border-top">
      <a href="<?= site_url('/') ?>"
         data-cat-filter=""
         class="fo-cat-tab <?= empty($activeCategory) && ! $onlyFavorites ? 'active' : '' ?>">
        <i class="ti ti-layout-grid"></i><span>Semua Menu</span>
      </a>
      <?php if (session()->get('isLoggedIn') && session()->get('user_role') === 'customer'): ?>
        <a href="<?= site_url('/?favorites=1') ?>"
           id="btnFavFilter"
           class="fo-cat-tab <?= $onlyFavorites ? 'active' : '' ?>">
          <i class="ti ti-heart"></i><span>Favorit Saya</span>
        </a>
      <?php endif; ?>
      <?php foreach ($categories as $cat): ?>
        <a href="<?= site_url('/?category=' . $cat['id']) ?>"
           data-cat-filter="<?= (int) $cat['id'] ?>"
           class="fo-cat-tab <?= (int) $activeCategory === (int) $cat['id'] ? 'active' : '' ?>">
          <i class="ti <?= esc(category_icon_class($cat['ikon'] ?? null)) ?>"></i>
          <span><?= esc($cat['nama_kategori']) ?></span>
          <span class="fo-mono opacity-75">(<?= (int) $cat['total_menu'] ?>)</span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Grid Menu (Unobstructed Photography, Zero Overlay Pills, Inline Stepper, Sold-Out State) -->
  <div id="catalogGrid"
       class="row g-4"
       data-active-category="<?= esc((string) ($activeCategory ?? '')) ?>"
       data-active-price="<?= esc((string) $priceRange) ?>"
       data-active-fav="<?= $onlyFavorites ? '1' : '0' ?>">
    <?php if (empty($menus)): ?>
      <div class="col-12">
        <div class="fo-surface p-5 text-center">
          <i class="ti ti-search-off fs-1 text-muted d-block mb-2"></i>
          <h3 class="h5 fw-bold mb-1">Menu tidak ditemukan</h3>
          <p class="text-muted small mb-3">Gunakan kata kunci lain atau ubah filter kategori dan rentang harga.</p>
          <a href="<?= site_url('/') ?>" class="btn btn-outline-brand px-4">Reset Pencarian</a>
        </div>
      </div>
    <?php else: ?>
      <?php $cardIdx = 0; foreach ($menus as $menu): ?>
        <?php $isSoldOut = (int) $menu['stok'] <= 0; ?>
        <div class="col-sm-6 col-lg-4 col-xl-3 fo-reveal" data-reveal-delay="<?= min($cardIdx * 40, 220) ?>">
          <article class="fo-menu-card <?= $isSoldOut ? 'is-soldout' : '' ?>">
            <a href="<?= esc($menu['detail_url']) ?>" class="fo-menu-img-wrap" data-quickview="<?= (int) $menu['id'] ?>">
              <img src="<?= esc($menu['image_url']) ?>" alt="<?= esc($menu['nama_menu']) ?>" loading="lazy">
            </a>

            <div class="p-3 d-flex flex-column flex-grow-1">
              <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                <div class="d-flex flex-wrap gap-1">
                  <span class="fo-badge fo-badge-neutral"><?= esc($menu['nama_kategori']) ?></span>
                  <?php if ($menu['is_terlaris']): ?>
                    <span class="fo-badge fo-badge-accent"><i class="ti ti-flame"></i>Terlaris</span>
                  <?php endif; ?>
                  <?php if ($menu['is_baru']): ?>
                    <span class="fo-badge fo-badge-info">Baru</span>
                  <?php endif; ?>
                  <?php if ($isSoldOut): ?>
                    <span class="fo-badge fo-badge-danger">Habis</span>
                  <?php elseif ((int) $menu['stok'] <= 10): ?>
                    <span class="fo-badge fo-badge-warning fo-mono">Sisa <?= (int) $menu['stok'] ?></span>
                  <?php endif; ?>
                </div>

                <button type="button"
                        class="fo-fav-btn <?= $menu['is_favorite'] ? 'is-active' : '' ?>"
                        data-fav-toggle="<?= (int) $menu['id'] ?>"
                        aria-label="Simpan <?= esc($menu['nama_menu']) ?> ke favorit">
                  <i class="ti <?= $menu['is_favorite'] ? 'ti-heart-filled' : 'ti-heart' ?>"></i>
                </button>
              </div>

              <a href="<?= esc($menu['detail_url']) ?>" class="text-decoration-none text-dark" data-quickview="<?= (int) $menu['id'] ?>">
                <h3 class="h6 fw-bold mb-1"><?= esc($menu['nama_menu']) ?></h3>
              </a>

              <?php if ($menu['rating_count'] > 0): ?>
                <div class="mb-2 small text-muted d-inline-flex align-items-center gap-1">
                  <i class="ti ti-star-filled fo-star"></i>
                  <span class="fo-mono fw-semibold text-dark"><?= $menu['rating_avg'] ?></span>
                  <span>(<?= (int) $menu['rating_count'] ?>)</span>
                </div>
              <?php endif; ?>

              <p class="text-muted small mb-2 flex-grow-1" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                <?= esc($menu['deskripsi'] ?: 'Hidangan segar disiapkan sesuai pesanan.') ?>
              </p>

              <div class="mb-3">
                <button type="button" class="btn btn-link p-0 small text-brand text-decoration-none fw-semibold" style="min-height:auto;" data-quickview="<?= (int) $menu['id'] ?>">
                  Lihat detail &amp; varian
                </button>
              </div>

              <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                <div class="fo-mono fw-bold text-brand fs-6"><?= format_rupiah($menu['harga']) ?></div>

                <div data-card-action="<?= (int) $menu['id'] ?>" data-stok="<?= (int) $menu['stok'] ?>">
                  <?php if ($isSoldOut): ?>
                    <button type="button" class="btn btn-sm btn-ghost" disabled>Stok Habis</button>
                  <?php elseif (session()->get('isLoggedIn') && session()->get('user_role') === 'customer'): ?>
                    <?php if ((int) $menu['cart_qty'] > 0): ?>
                      <div class="fo-qty-stepper" data-stepper-menu="<?= (int) $menu['id'] ?>" data-max-stok="<?= (int) $menu['stok'] ?>">
                        <button type="button" data-step-delta="-1" aria-label="Kurangi jumlah"><i class="ti ti-minus"></i></button>
                        <span class="fo-qty-val"><?= (int) $menu['cart_qty'] ?></span>
                        <button type="button" data-step-delta="1" aria-label="Tambah jumlah"><i class="ti ti-plus"></i></button>
                      </div>
                    <?php else: ?>
                      <button type="button" class="btn btn-sm btn-brand" data-quick-add="<?= (int) $menu['id'] ?>" data-max-stok="<?= (int) $menu['stok'] ?>">
                        <i class="ti ti-plus"></i><span>Tambah</span>
                      </button>
                    <?php endif; ?>
                  <?php elseif (! session()->get('isLoggedIn')): ?>
                    <a href="<?= site_url('login') ?>" class="btn btn-sm btn-outline-brand">
                      <i class="ti ti-shopping-cart-plus"></i><span>Pesan</span>
                    </a>
                  <?php else: ?>
                    <a href="<?= esc($menu['detail_url']) ?>" class="btn btn-sm btn-ghost">Detail</a>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </article>
        </div>
      <?php $cardIdx++; endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<!-- Quick-View Modal: Deskripsi Lengkap, Varian, Add-On, Catatan -->
<div class="modal fade" id="menuQuickViewModal" tabindex="-1" aria-labelledby="qvTitle" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <span id="qvCategory" class="fo-badge fo-badge-accent mb-1"></span>
          <h2 class="modal-title h5 fw-bold mb-0" id="qvTitle">Detail Menu</h2>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form id="qvAddForm">
        <div class="modal-body">
          <div class="row g-4">
            <div class="col-md-5">
              <div class="rounded overflow-hidden border mb-2" style="aspect-ratio:16/10;">
                <img id="qvImg" src="" alt="" class="w-100 h-100" style="object-fit:cover;">
              </div>
              <div id="qvRating" class="mb-2 small"></div>
              <p id="qvDesc" class="small text-muted mb-2"></p>
              <a id="qvDetailLink" href="#" class="small text-brand fw-semibold text-decoration-none">
                Buka halaman detail &amp; ulasan lengkap
              </a>
            </div>
            <div class="col-md-7">
              <input type="hidden" id="qvMenuId" name="menu_id">
              <div id="qvVarianWrap" class="mb-3"></div>
              <div id="qvAddonWrap" class="mb-3"></div>

              <div class="row g-2 mt-2">
                <div class="col-4">
                  <label for="qvQty" class="form-label">Jumlah</label>
                  <input type="number" id="qvQty" name="qty" class="form-control fo-mono" value="1" min="1" max="50" required>
                </div>
                <div class="col-8">
                  <label for="qvCatatan" class="form-label">Catatan Item (Opsional)</label>
                  <input type="text" id="qvCatatan" name="catatan" class="form-control" placeholder="Tanpa bawang, sambal pisah...">
                </div>
              </div>

              <div id="qvSoldOutNote" class="alert alert-danger fo-alert small mt-3 mb-0 d-none">
                Stok menu ini sedang habis.
              </div>
              <div id="qvLoginPrompt" class="alert alert-light border small mt-3 mb-0 d-none">
                <a href="<?= site_url('login') ?>" class="text-brand fw-bold text-decoration-none">Masuk sebagai Customer</a> untuk menambahkan menu ini ke keranjang.
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer justify-content-between">
          <div>
            <div class="small text-muted">Estimasi Subtotal</div>
            <div id="qvPrice" class="fs-5 fo-mono fw-bold text-brand">Rp 0</div>
          </div>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" id="qvSubmitBtn" class="btn btn-brand px-4">
              <i class="ti ti-shopping-cart-plus"></i><span>Tambah ke Keranjang</span>
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Scan QR Meja (Dine In) -->
<div class="modal fade" id="qrTableModal" tabindex="-1" aria-labelledby="qrTableTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title h5 fw-bold" id="qrTableTitle"><i class="ti ti-qrcode text-brand me-2"></i>Scan QR Meja (Dine In)</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <p class="small text-muted mb-3">
          Arahkan kamera ke stiker QR di meja restoran Anda (format tautan <code>/?meja=Meja+05</code>), atau pilih nomor meja di bawah ini untuk simulasi instan:
        </p>
        <div class="row g-2">
          <?php foreach (['Meja 01', 'Meja 02', 'Meja 03', 'Meja 04', 'Meja 05', 'Meja 06', 'Meja 07', 'Meja 08'] as $meja): ?>
            <div class="col-6 col-sm-3 d-grid">
              <button type="button" class="btn btn-outline-brand btn-sm fo-mono" data-pick-table="<?= $meja ?>"><?= $meja ?></button>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  window.__FO_MENUS_MAP = {};
  <?php
    $showBestSellers = ! empty($bestSellers) && empty($activeCategory) && empty($keyword) && empty($priceRange) && ! $onlyFavorites;
    $combined = $showBestSellers ? array_merge($menus, $bestSellers) : $menus;
    foreach ($combined as $item):
  ?>
  window.__FO_MENUS_MAP[<?= (int) $item['id'] ?>] = <?= json_encode($item) ?>;
  <?php endforeach; ?>
</script>
<?= $this->endSection() ?>
