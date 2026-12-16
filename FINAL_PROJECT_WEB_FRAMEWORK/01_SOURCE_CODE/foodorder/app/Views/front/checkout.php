<?= $this->extend('layouts/front') ?>

<?= $this->section('content') ?>
<div class="mb-4">
  <h1 class="h3 fw-bold mb-1">Checkout Pesanan</h1>
  <p class="text-muted small mb-0">Pilih tipe layanan, kode voucher, dan metode pembayaran untuk menyelesaikan pesanan.</p>
</div>

<form action="<?= site_url('checkout') ?>" method="post">
  <?= csrf_field() ?>
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="fo-surface p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <h2 class="h6 fw-bold mb-0">Tipe Layanan</h2>
          <button type="button" class="btn btn-sm btn-outline-brand" data-bs-toggle="modal" data-bs-target="#qrTableModal">
            <i class="ti ti-qrcode"></i><span>Scan QR Meja</span>
          </button>
        </div>
        <?php $selectedType = old('tipe_pesanan', $defaultType ?? 'dine_in'); ?>
        <div class="row g-2 mb-3">
          <div class="col-md-4">
            <input type="radio" class="btn-check" name="tipe_pesanan" id="typeDineIn" value="dine_in" <?= $selectedType === 'dine_in' ? 'checked' : '' ?>>
            <label class="btn btn-outline-secondary w-100 py-3 d-block text-start" for="typeDineIn">
              <div class="fw-bold"><i class="ti ti-building-store text-brand me-1"></i>Dine In</div>
              <div class="small text-muted fw-normal">Makan di tempat</div>
            </label>
          </div>
          <div class="col-md-4">
            <input type="radio" class="btn-check" name="tipe_pesanan" id="typeTakeAway" value="take_away" <?= $selectedType === 'take_away' ? 'checked' : '' ?>>
            <label class="btn btn-outline-secondary w-100 py-3 d-block text-start" for="typeTakeAway">
              <div class="fw-bold"><i class="ti ti-shopping-bag text-brand me-1"></i>Online Order</div>
              <div class="small text-muted fw-normal">Pesan dulu, ambil sendiri</div>
            </label>
          </div>
          <div class="col-md-4">
            <input type="radio" class="btn-check" name="tipe_pesanan" id="typeDelivery" value="delivery" <?= $selectedType === 'delivery' ? 'checked' : '' ?>>
            <label class="btn btn-outline-secondary w-100 py-3 d-block text-start" for="typeDelivery">
              <div class="fw-bold"><i class="ti ti-motorbike text-brand me-1"></i>Delivery Order</div>
              <div class="small text-muted fw-normal">Diantar ke rumah</div>
            </label>
          </div>
        </div>

        <div id="fieldNomorMeja" class="mb-3">
          <label for="nomor_meja" class="form-label">Nomor Meja <span class="text-danger">*</span></label>
          <input type="text" name="nomor_meja" id="nomor_meja" class="form-control" value="<?= old('nomor_meja', $defaultTable ?? 'Meja 01') ?>" placeholder="Contoh: Meja 05">
        </div>

        <div id="fieldAlamatPengiriman" class="mb-3 d-none">
          <label for="alamat_pengiriman" class="form-label">Alamat Pengiriman Lengkap <span class="text-danger">*</span></label>
          <textarea name="alamat_pengiriman" id="alamat_pengiriman" rows="3" class="form-control" placeholder="Nama jalan, nomor rumah, patokan..."><?= old('alamat_pengiriman', $user['alamat'] ?? '') ?></textarea>
          <div class="small text-muted mt-1">
            Ongkir flat <span class="fo-mono fw-semibold text-dark"><?= format_rupiah($deliveryFee) ?></span>. Gratis ongkir untuk belanja minimal <span class="fo-mono fw-semibold text-dark"><?= format_rupiah($freeDeliveryMin) ?></span>.
          </div>
        </div>
      </div>

      <!-- Kode Promo & Voucher -->
      <div class="fo-surface p-4 mb-4">
        <h2 class="h6 fw-bold mb-3">Kode Promo / Voucher</h2>
        <label for="voucher_code" class="form-label">Masukkan Kode Voucher (Opsional)</label>
        <div class="input-group">
          <span class="input-group-text"><i class="ti ti-ticket"></i></span>
          <input type="text" name="voucher_code" id="voucher_code" class="form-control fo-mono text-uppercase" value="<?= old('voucher_code') ?>" placeholder="Contoh: HEMAT15">
          <button type="button" id="btnApplyVoucher" class="btn btn-outline-brand px-3">Terapkan</button>
        </div>
        <div id="voucherFeedback" class="small mt-2"></div>

        <?php if (! empty($vouchers)): ?>
          <div class="d-flex flex-wrap gap-2 mt-3">
            <?php foreach ($vouchers as $v): ?>
              <button type="button" class="fo-promo-chip" data-copy-voucher="<?= esc($v['kode']) ?>">
                <strong class="fo-mono"><?= esc($v['kode']) ?></strong>
                <span class="small text-muted"><?= esc($v['nama_promo']) ?></span>
              </button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="fo-surface p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <h2 class="h6 fw-bold mb-0">Metode Pembayaran</h2>
          <span class="fo-badge fo-badge-neutral"><i class="ti ti-shield-check text-brand"></i>Payment Gateway</span>
        </div>
        <?php
          $selectedPay = old('metode_pembayaran', 'qris');
          $payOptions  = [
              'qris'     => ['QRIS', 'ti-qrcode', 'Scan QR semua e-wallet &amp; m-banking'],
              'transfer' => ['Transfer Bank', 'ti-building-bank', 'VA BCA, BNI, BRI, Mandiri, Permata'],
              'ewallet'  => ['E-Wallet', 'ti-device-mobile', 'GoPay, ShopeePay, DANA, OVO'],
              'tunai'    => ['Tunai', 'ti-cash', 'Bayar langsung di kasir / COD'],
          ];
        ?>
        <div class="row g-2 mb-3">
          <?php foreach ($payOptions as $val => [$label, $icon, $desc]): ?>
            <div class="col-sm-6">
              <input type="radio" class="btn-check" name="metode_pembayaran" id="pay_<?= $val ?>" value="<?= $val ?>" <?= $selectedPay === $val ? 'checked' : '' ?>>
              <label class="btn btn-outline-secondary w-100 py-2 px-3 d-block text-start" for="pay_<?= $val ?>" style="white-space: normal;">
                <div class="fw-bold d-flex align-items-center gap-1">
                  <i class="ti <?= $icon ?> text-brand"></i><span><?= $label ?></span>
                </div>
                <div class="text-muted fw-normal" style="font-size: 0.74rem;"><?= $desc ?></div>
              </label>
            </div>
          <?php endforeach; ?>
        </div>

        <div id="checkoutPayHint" class="small text-muted p-2 px-3 rounded border bg-light mb-3">
          <i class="ti ti-info-circle text-brand me-1"></i>
          <span>Popup kode QRIS Midtrans akan langsung muncul setelah Anda menekan tombol <strong>Buat Pesanan</strong>.</span>
        </div>

        <div>
          <label for="catatan" class="form-label">Catatan untuk Dapur atau Kasir (Opsional)</label>
          <textarea name="catatan" id="catatan" rows="2" class="form-control" placeholder="Contoh: Alat makan 2 set, sambal dipisah..."><?= old('catatan') ?></textarea>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div id="checkoutSummaryBox"
           class="fo-surface p-4 sticky-top"
           style="top: 84px;"
           data-subtotal="<?= (float) $subtotal ?>"
           data-delivery-fee="<?= (float) $deliveryFee ?>"
           data-free-min="<?= (float) $freeDeliveryMin ?>">
        <h2 class="h6 fw-bold mb-3">Ringkasan Pesanan</h2>
        <div class="list-group list-group-flush mb-3">
          <?php foreach ($items as $item): ?>
            <div class="list-group-item px-0 d-flex justify-content-between align-items-start">
              <div class="me-2">
                <div class="fw-semibold small"><?= esc($item['nama_menu']) ?> <span class="fo-mono">&times; <?= (int) $item['qty'] ?></span></div>
                <?php if (! empty($item['varian'])): ?>
                  <div class="text-muted" style="font-size: 0.76rem;">Varian: <?= esc($item['varian']) ?></div>
                <?php endif; ?>
                <?php if (! empty($item['addons'])): ?>
                  <div class="text-muted" style="font-size: 0.76rem;">Add-on: <?= esc($item['addons']) ?></div>
                <?php endif; ?>
                <?php if (! empty($item['catatan'])): ?>
                  <div class="text-muted" style="font-size: 0.76rem;">Catatan: <?= esc($item['catatan']) ?></div>
                <?php endif; ?>
              </div>
              <div class="fo-mono fw-semibold small text-nowrap"><?= format_rupiah($item['subtotal']) ?></div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="small d-flex flex-column gap-2 pt-2 border-top mb-3">
          <div class="d-flex justify-content-between text-muted">
            <span>Subtotal Menu</span>
            <span class="fo-mono text-dark"><?= format_rupiah($subtotal) ?></span>
          </div>
          <div class="d-flex justify-content-between text-muted">
            <span>Ongkos Kirim</span>
            <span id="summaryOngkir" class="fo-mono text-dark">Gratis</span>
          </div>
          <div id="summaryDiskonRow" class="d-flex justify-content-between text-brand fw-semibold d-none">
            <span>Diskon Voucher</span>
            <span id="summaryDiskon" class="fo-mono">-Rp 0</span>
          </div>
        </div>

        <div class="d-flex justify-content-between align-items-center pt-2 border-top mb-4">
          <span class="fw-bold">Total Tagihan</span>
          <span id="summaryGrandTotal" class="fs-4 fo-mono fw-bold text-brand"><?= format_rupiah($subtotal) ?></span>
        </div>

        <button type="submit" class="btn btn-brand w-100 mb-2">
          <i class="ti ti-check"></i><span>Buat Pesanan</span>
        </button>
        <a href="<?= site_url('cart') ?>" class="btn btn-ghost w-100">
          Kembali ke Keranjang
        </a>
      </div>
    </div>
  </div>
</form>

<!-- Modal Scan QR Meja -->
<div class="modal fade" id="qrTableModal" tabindex="-1" aria-labelledby="qrCheckoutTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title h5 fw-bold" id="qrCheckoutTitle"><i class="ti ti-qrcode text-brand me-2"></i>Scan QR Meja</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <p class="small text-muted mb-3">Pilih nomor meja dari QR meja restoran untuk mengisi otomatis:</p>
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
