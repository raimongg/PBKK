<?= $this->extend('layouts/front') ?>

<?= $this->section('content') ?>
<nav aria-label="Breadcrumb" class="mb-3">
  <ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-decoration-none text-brand">Katalog</a></li>
    <li class="breadcrumb-item active text-muted"><?= esc($menu['nama_menu']) ?></li>
  </ol>
</nav>

<div class="fo-surface p-4 mb-5">
  <div class="row g-4 align-items-start">
    <div class="col-md-5">
      <div class="fo-hero-media <?= (int) $menu['stok'] <= 0 ? 'opacity-75' : '' ?>" style="aspect-ratio: 16 / 10;">
        <img src="<?= esc($menu['image_url']) ?>" alt="<?= esc($menu['nama_menu']) ?>" style="<?= (int) $menu['stok'] <= 0 ? 'filter:grayscale(0.9);' : '' ?>">
      </div>
    </div>

    <div class="col-md-7">
      <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
        <div class="d-flex flex-wrap gap-1">
          <span class="fo-badge fo-badge-accent"><?= esc($menu['nama_kategori']) ?></span>
          <?php if ($menu['is_terlaris']): ?>
            <span class="fo-badge fo-badge-warning"><i class="ti ti-flame"></i>Terlaris</span>
          <?php endif; ?>
          <?php if ($menu['is_baru']): ?>
            <span class="fo-badge fo-badge-info">Baru</span>
          <?php endif; ?>
        </div>

        <button type="button" class="fo-fav-btn <?= $menu['is_favorite'] ? 'is-active' : '' ?>" data-fav-toggle="<?= (int) $menu['id'] ?>" aria-label="Simpan ke favorit">
          <i class="ti <?= $menu['is_favorite'] ? 'ti-heart-filled' : 'ti-heart' ?>"></i>
        </button>
      </div>

      <h1 class="h2 fw-bold mb-1"><?= esc($menu['nama_menu']) ?></h1>

      <div class="d-flex flex-wrap align-items-center gap-3 mb-3 small">
        <?php if ($menu['rating_count'] > 0): ?>
          <span><i class="ti ti-star-filled fo-star"></i> <strong class="fo-mono"><?= $menu['rating_avg'] ?></strong> <span class="text-muted">(<?= (int) $menu['rating_count'] ?> ulasan)</span></span>
        <?php else: ?>
          <span class="text-muted">Belum ada ulasan</span>
        <?php endif; ?>
        <span class="text-muted">Terjual: <strong class="fo-mono text-dark"><?= (int) $menu['sold_count'] ?></strong> porsi</span>
        <span class="text-muted">Stok: <strong class="fo-mono text-dark"><?= (int) $menu['stok'] ?></strong></span>
      </div>

      <div id="detailDynamicPrice" class="fs-3 fo-mono fw-bold text-brand mb-3" data-base-price="<?= (float) $menu['harga'] ?>"><?= format_rupiah($menu['harga']) ?></div>
      <p class="text-muted mb-4" style="max-width: 60ch;"><?= esc($menu['deskripsi'] ?: 'Hidangan segar disiapkan sesuai pesanan.') ?></p>

      <?php if ((int) $menu['is_tersedia'] === 1 && (int) $menu['stok'] > 0): ?>
        <?php if (session()->get('isLoggedIn') && session()->get('user_role') === 'customer'): ?>
          <form action="<?= site_url('cart/add') ?>" method="post" class="row g-3" id="detailOrderForm">
            <?= csrf_field() ?>
            <input type="hidden" name="menu_id" value="<?= (int) $menu['id'] ?>">

            <?php if (! empty($menu['varian_config']['options'])): ?>
              <div class="col-12">
                <div class="form-label"><?= esc($menu['varian_config']['label'] ?? 'Pilihan Varian') ?></div>
                <div class="d-flex flex-wrap gap-2">
                  <?php foreach ($menu['varian_config']['options'] as $idx => $opt): ?>
                    <?php $extra = (float) ($opt['price'] ?? 0); ?>
                    <input type="radio" class="btn-check detail-price-trigger" name="varian" id="dOpt_<?= $idx ?>" value="<?= esc($opt['name']) ?>" data-extra="<?= $extra ?>" <?= $idx === 0 ? 'checked' : '' ?>>
                    <label class="btn btn-sm btn-outline-secondary" for="dOpt_<?= $idx ?>">
                      <?= esc($opt['name']) ?><?= $extra > 0 ? ' (+' . format_rupiah($extra) . ')' : '' ?>
                    </label>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>

            <?php if (! empty($menu['varian_config']['addons'])): ?>
              <div class="col-12">
                <div class="form-label">Tambahan (Add-On)</div>
                <div class="row g-2">
                  <?php foreach ($menu['varian_config']['addons'] as $idx => $ad): ?>
                    <?php $extra = (float) ($ad['price'] ?? 0); ?>
                    <div class="col-sm-6">
                      <label class="d-flex align-items-center justify-content-between p-2 rounded border bg-light small" style="cursor:pointer;">
                        <span class="d-flex align-items-center gap-2">
                          <input class="form-check-input m-0 detail-price-trigger" type="checkbox" name="addons[]" value="<?= esc($ad['name']) ?>" data-extra="<?= $extra ?>">
                          <span><?= esc($ad['name']) ?></span>
                        </span>
                        <span class="fo-mono text-brand fw-semibold">+<?= format_rupiah($extra) ?></span>
                      </label>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>

            <div class="col-sm-4">
              <label for="qty" class="form-label">Jumlah Porsi</label>
              <input type="number" name="qty" id="qty" class="form-control fo-mono" value="1" min="1" max="<?= (int) $menu['stok'] ?>" required>
            </div>

            <div class="col-sm-8">
              <label for="catatan" class="form-label">Catatan Khusus (Opsional)</label>
              <input type="text" name="catatan" id="catatan" class="form-control" placeholder="Tanpa bawang, sambal pisah, es sedikit...">
            </div>

            <div class="col-12 d-flex flex-wrap gap-2">
              <button type="submit" class="btn btn-brand px-4">
                <i class="ti ti-shopping-cart-plus"></i><span>Tambah ke Keranjang</span>
              </button>
              <a href="<?= site_url('/') ?>" class="btn btn-ghost px-4">Kembali</a>
            </div>
          </form>
        <?php elseif (! session()->get('isLoggedIn')): ?>
          <div class="fo-surface p-3 d-flex flex-wrap align-items-center justify-content-between gap-2 bg-light">
            <span class="small">Masuk sebagai Customer untuk memilih varian dan memesan menu ini.</span>
            <a href="<?= site_url('login') ?>" class="btn btn-sm btn-brand">Masuk</a>
          </div>
        <?php endif; ?>
      <?php else: ?>
        <div class="alert alert-danger fo-alert small mb-0">Menu ini sedang habis atau tidak tersedia.</div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Rating & Ulasan Pelanggan -->
<section class="mb-5">
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="fo-surface p-4 h-100">
        <h2 class="h5 fw-bold mb-3">Ulasan Pelanggan (<?= count($reviews) ?>)</h2>
        <?php if (empty($reviews)): ?>
          <p class="text-muted small mb-0">Belum ada ulasan untuk menu ini. Jadilah yang pertama memberi ulasan setelah menyelesaikan pesanan.</p>
        <?php else: ?>
          <div class="d-flex flex-column gap-3">
            <?php foreach ($reviews as $rev): ?>
              <div class="pb-3 border-bottom">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <div class="fw-semibold small"><?= esc($rev['user_nama']) ?></div>
                  <div class="small fo-mono text-muted"><?= date('d M Y', strtotime((string) $rev['created_at'])) ?></div>
                </div>
                <div class="mb-1 small">
                  <?php for ($s = 1; $s <= 5; $s++): ?>
                    <i class="ti <?= $s <= (int) $rev['rating'] ? 'ti-star-filled fo-star' : 'ti-star text-muted' ?>"></i>
                  <?php endfor; ?>
                </div>
                <p class="small text-muted mb-0"><?= esc($rev['komentar']) ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="fo-surface p-4 h-100">
        <h2 class="h5 fw-bold mb-2">Tulis Rating &amp; Ulasan</h2>
        <?php if ($canReview): ?>
          <p class="text-muted small mb-3">Anda pernah menyelesaikan pesanan menu ini. Bagikan penilaian Anda.</p>
          <form action="<?= site_url('reviews/store') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="menu_id" value="<?= (int) $menu['id'] ?>">

            <div class="mb-3">
              <label for="revRating" class="form-label">Rating</label>
              <select name="rating" id="revRating" class="form-select" required>
                <option value="5">5 Bintang - Sangat Enak</option>
                <option value="4">4 Bintang - Enak</option>
                <option value="3">3 Bintang - Cukup</option>
                <option value="2">2 Bintang - Kurang</option>
                <option value="1">1 Bintang - Tidak Sesuai</option>
              </select>
            </div>

            <div class="mb-3">
              <label for="revKomentar" class="form-label">Ulasan Anda</label>
              <textarea name="komentar" id="revKomentar" rows="3" class="form-control" placeholder="Ceritakan rasa, porsi, atau pengemasan..." required></textarea>
            </div>

            <button type="submit" class="btn btn-brand w-100">
              <i class="ti ti-send"></i><span>Kirim Ulasan</span>
            </button>
          </form>
        <?php else: ?>
          <p class="text-muted small mb-0">
            Ulasan hanya dapat ditulis oleh Customer yang telah menyelesaikan pesanan untuk menu ini.
          </p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php if (! empty($relatedMenus)): ?>
  <h2 class="h5 fw-bold mb-3">Menu Lain dalam Kategori Sama</h2>
  <div class="row g-3">
    <?php foreach ($relatedMenus as $rel): ?>
      <div class="col-sm-6 col-lg-3">
        <a href="<?= esc($rel['detail_url']) ?>" class="fo-menu-card text-decoration-none text-dark <?= (int) $rel['stok'] <= 0 ? 'is-soldout' : '' ?>">
          <div class="fo-menu-img-wrap">
            <img src="<?= esc($rel['image_url']) ?>" alt="<?= esc($rel['nama_menu']) ?>" loading="lazy">
          </div>
          <div class="p-3">
            <div class="fw-bold small mb-1"><?= esc($rel['nama_menu']) ?></div>
            <div class="fo-mono text-brand fw-bold small"><?= format_rupiah($rel['harga']) ?></div>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  (function () {
    const priceEl = document.getElementById('detailDynamicPrice');
    const qtyEl = document.getElementById('qty');
    if (!priceEl) return;
    const base = Number(priceEl.getAttribute('data-base-price') || 0);
    function updatePrice() {
      let extra = 0;
      document.querySelectorAll('.detail-price-trigger:checked').forEach((el) => {
        extra += Number(el.getAttribute('data-extra') || 0);
      });
      const q = Math.max(1, Number(qtyEl ? qtyEl.value : 1));
      priceEl.textContent = 'Rp ' + Math.round((base + extra) * q).toLocaleString('id-ID');
    }
    document.querySelectorAll('.detail-price-trigger').forEach((el) => el.addEventListener('change', updatePrice));
    if (qtyEl) qtyEl.addEventListener('input', updatePrice);
  })();
</script>
<?= $this->endSection() ?>
