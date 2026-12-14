<?= $this->extend('layouts/front') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
  <div>
    <h1 class="h3 fw-bold mb-1">Keranjang Belanja</h1>
    <p class="text-muted small mb-0">Periksa kembali varian, jumlah porsi, dan catatan sebelum checkout.</p>
  </div>
  <?php if (! empty($items)): ?>
    <form action="<?= site_url('cart/clear') ?>" method="post" data-confirm="Kosongkan seluruh keranjang belanja?">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-sm btn-outline-danger">
        <i class="ti ti-trash"></i><span>Kosongkan</span>
      </button>
    </form>
  <?php endif; ?>
</div>

<?php if (empty($items)): ?>
  <div class="fo-surface p-5 text-center">
    <i class="ti ti-shopping-cart-off fs-1 text-muted d-block mb-3"></i>
    <h2 class="h5 fw-bold mb-2">Keranjang Anda Masih Kosong</h2>
    <p class="text-muted small mb-4">Pilih hidangan dari katalog untuk mulai memesan.</p>
    <a href="<?= site_url('/') ?>" class="btn btn-brand px-4">
      <i class="ti ti-tools-kitchen-2"></i><span>Lihat Menu</span>
    </a>
  </div>
<?php else: ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="fo-surface overflow-hidden">
        <div class="list-group list-group-flush">
          <?php foreach ($items as $item): ?>
            <div class="list-group-item p-3 p-md-4">
              <div class="row g-3 align-items-center">
                <div class="col-3 col-sm-2">
                  <img src="<?= menu_image_url($item['gambar']) ?>" alt="<?= esc($item['nama_menu']) ?>" class="img-fluid rounded border" style="aspect-ratio:16/10;object-fit:cover;">
                </div>
                <div class="col-9 col-sm-10">
                  <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div>
                      <a href="<?= site_url('menu/' . $item['slug']) ?>" class="fw-bold text-dark text-decoration-none">
                        <?= esc($item['nama_menu']) ?>
                      </a>
                      <div class="small text-muted">
                        <?= esc($item['nama_kategori']) ?> | <span class="fo-mono"><?= format_rupiah($item['harga_unit']) ?></span> / porsi
                      </div>
                      <?php if (! empty($item['varian']) || ! empty($item['addons'])): ?>
                        <div class="d-flex flex-wrap gap-1 mt-1">
                          <?php if (! empty($item['varian'])): ?>
                            <span class="fo-badge fo-badge-neutral"><?= esc($item['varian']) ?></span>
                          <?php endif; ?>
                          <?php if (! empty($item['addons'])): ?>
                            <span class="fo-badge fo-badge-accent">+ <?= esc($item['addons']) ?></span>
                          <?php endif; ?>
                        </div>
                      <?php endif; ?>
                    </div>
                    <div class="fo-mono fw-bold text-brand text-nowrap"><?= format_rupiah($item['subtotal']) ?></div>
                  </div>

                  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <form action="<?= site_url('cart/update/' . $item['id']) ?>" method="post" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
                      <?= csrf_field() ?>
                      <div class="input-group input-group-sm" style="width: 112px;">
                        <span class="input-group-text">Qty</span>
                        <input type="number" name="qty" class="form-control fo-mono" value="<?= (int) $item['qty'] ?>" min="1" max="<?= (int) $item['stok'] ?>" required aria-label="Jumlah porsi">
                      </div>
                      <input type="text" name="catatan" class="form-control form-control-sm flex-grow-1" style="min-width:160px;" value="<?= esc((string) $item['catatan']) ?>" placeholder="Catatan (tanpa bawang / pedas)" aria-label="Catatan item">
                      <button type="submit" class="btn btn-sm btn-outline-brand">Simpan</button>
                    </form>

                    <form action="<?= site_url('cart/remove/' . $item['id']) ?>" method="post" data-confirm="Hapus item ini dari keranjang?">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus item">
                        <i class="ti ti-trash"></i>
                      </button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="fo-surface p-4 sticky-top" style="top: 84px;">
        <h2 class="h6 fw-bold mb-3">Ringkasan Belanja</h2>
        <div class="d-flex justify-content-between small text-muted mb-2">
          <span>Jenis Menu</span>
          <span class="fo-mono"><?= count($items) ?> item</span>
        </div>
        <div class="d-flex justify-content-between small text-muted mb-3">
          <span>Promo &amp; Ongkir</span>
          <span>Dihitung saat checkout</span>
        </div>
        <hr>
        <div class="d-flex justify-content-between align-items-center mb-4">
          <span class="fw-bold">Subtotal</span>
          <span class="fs-5 fo-mono fw-bold text-brand"><?= format_rupiah($total) ?></span>
        </div>
        <a href="<?= site_url('checkout') ?>" class="btn btn-brand w-100 mb-2">
          <i class="ti ti-credit-card"></i><span>Lanjut Checkout</span>
        </a>
        <a href="<?= site_url('/') ?>" class="btn btn-ghost w-100">
          <i class="ti ti-arrow-left"></i><span>Tambah Menu</span>
        </a>
      </div>
    </div>
  </div>
<?php endif; ?>
<?= $this->endSection() ?>
