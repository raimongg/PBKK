<?= $this->extend('layouts/front') ?>

<?= $this->section('content') ?>
<?php
  $method      = (string) $order['metode_pembayaran'];
  $isPaid      = $order['status_pembayaran'] === 'lunas';
  $totalAmount = (float) $order['total_harga'];
  $totalPlain  = (string) ((int) round($totalAmount));
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
  <div>
    <a href="<?= site_url('orders/' . $order['id']) ?>" class="text-decoration-none small text-muted">
      <i class="ti ti-arrow-left me-1"></i>Lihat Detail &amp; Lacak Pesanan
    </a>
    <h1 class="h3 fw-bold mt-1 mb-0">
      Pembayaran <?= esc(payment_method_label($method)) ?>
    </h1>
  </div>
  <div class="d-flex flex-wrap align-items-center gap-2">
    <span class="fo-badge fo-badge-neutral fo-mono"><?= esc($order['kode_pesanan']) ?></span>
    <?= payment_status_badge($order['status_pembayaran']) ?>
  </div>
</div>

<div class="row g-4">
  <!-- Kolom Utama: Instruksi Pembayaran Sesuai Metode -->
  <div class="col-lg-7">
    <div class="fo-surface p-4 mb-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-4 border-bottom">
        <div>
          <div class="small text-muted">Total yang Harus Dibayar</div>
          <div class="fo-mono fw-bold text-brand fs-2 lh-sm"><?= format_rupiah($totalAmount) ?></div>
        </div>
        <div class="d-flex flex-column align-items-sm-end gap-2">
          <button type="button" class="btn btn-sm btn-ghost" data-copy-text="<?= esc($totalPlain) ?>" data-copy-label="Nominal pembayaran">
            <i class="ti ti-copy"></i><span>Salin Nominal</span>
          </button>
          <?php if (! $isPaid && $method !== 'tunai'): ?>
            <div class="small text-muted">
              Batas bayar: <span id="paymentCountdown" class="fo-mono fw-bold text-dark" data-minutes="15">15:00</span>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <?php if ($isPaid): ?>
        <div class="alert alert-success fo-alert mb-4">
          <i class="ti ti-circle-check me-2"></i>
          <strong>Pembayaran Lunas!</strong> Pembayaran melalui <?= esc(payment_method_label($method)) ?> sudah tercatat. Dapur ManganRek sedang memproses pesananmu.
        </div>
        <a href="<?= site_url('orders/' . $order['id']) ?>" class="btn btn-brand">
          <i class="ti ti-truck-delivery"></i><span>Lacak Status Pesanan</span>
        </a>

      <?php elseif ($method === 'qris'): ?>
        <!-- METODE 1: QRIS -->
        <div class="row g-4 align-items-center mb-4">
          <div class="col-md-5 text-center">
            <div class="p-3 rounded border bg-white d-inline-block">
              <div class="small fw-bold text-dark mb-1">QRIS ManganRek</div>
              <div class="text-muted fo-mono mb-2" style="font-size:0.72rem;">NMID: ID1026000018891</div>
              <canvas id="qrisCanvas" width="200" height="200" data-qr-seed="<?= esc($order['kode_pesanan'] . '|' . $totalPlain) ?>" aria-label="Kode QRIS ManganRek"></canvas>
              <div class="text-muted mt-2" style="font-size:0.72rem;">ManganRek (FOODORDER) Surabaya</div>
            </div>
          </div>
          <div class="col-md-7">
            <h2 class="h6 fw-bold mb-2"><i class="ti ti-qrcode text-brand me-1"></i>Cara Bayar dengan QRIS</h2>
            <ol class="small text-muted ps-3 mb-3 d-flex flex-column gap-2">
              <li>Buka aplikasi <strong>m-Banking</strong> (BCA, Mandiri, BRI, BNI) atau <strong>E-Wallet</strong> (GoPay, OVO, DANA, ShopeePay).</li>
              <li>Pilih menu <strong>Scan / Bayar QRIS</strong> lalu arahkan kamera ke kode QR di samping.</li>
              <li>Pastikan nama merchant <strong>ManganRek Surabaya</strong> dan nominal tepat <strong class="fo-mono text-dark"><?= format_rupiah($totalAmount) ?></strong>.</li>
              <li>Selesaikan pembayaran, lalu klik tombol konfirmasi di bawah.</li>
            </ol>
            <div class="d-flex flex-wrap gap-2">
              <span class="fo-badge fo-badge-neutral">GoPay</span>
              <span class="fo-badge fo-badge-neutral">OVO</span>
              <span class="fo-badge fo-badge-neutral">DANA</span>
              <span class="fo-badge fo-badge-neutral">m-Banking</span>
            </div>
          </div>
        </div>

        <form action="<?= site_url('orders/' . $order['id'] . '/confirm-payment') ?>" method="post" class="d-flex flex-wrap gap-2">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-brand px-4">
            <i class="ti ti-circle-check"></i><span>Saya Sudah Bayar via QRIS</span>
          </button>
          <a href="<?= site_url('orders/' . $order['id']) ?>" class="btn btn-ghost">Bayar Nanti</a>
        </form>

      <?php elseif ($method === 'transfer'): ?>
        <!-- METODE 2: TRANSFER BANK -->
        <h2 class="h6 fw-bold mb-3"><i class="ti ti-building-bank text-brand me-1"></i>Pilih Rekening Tujuan Transfer</h2>
        <div class="d-flex flex-column gap-3 mb-4">
          <div class="p-3 rounded border bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
              <div class="small text-muted">Bank BCA (Virtual / Transfer)</div>
              <div class="fo-mono fw-bold fs-5 text-dark">8290-1845-22</div>
              <div class="small text-muted">a.n. <strong>PT ManganRek Kuliner Nusantara</strong></div>
            </div>
            <button type="button" class="btn btn-sm btn-outline-brand" data-copy-text="8290184522" data-copy-label="Nomor Rekening BCA">
              <i class="ti ti-copy"></i><span>Salin Rekening</span>
            </button>
          </div>

          <div class="p-3 rounded border bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
              <div class="small text-muted">Bank Mandiri</div>
              <div class="fo-mono fw-bold fs-5 text-dark">1420-0189-5510-4</div>
              <div class="small text-muted">a.n. <strong>PT ManganRek Kuliner Nusantara</strong></div>
            </div>
            <button type="button" class="btn btn-sm btn-outline-brand" data-copy-text="1420018955104" data-copy-label="Nomor Rekening Mandiri">
              <i class="ti ti-copy"></i><span>Salin Rekening</span>
            </button>
          </div>
        </div>

        <div class="p-3 rounded border mb-4 small">
          <div class="fw-bold text-dark mb-1">Berita Transfer (Opsional)</div>
          <div class="d-flex justify-content-between align-items-center gap-2">
            <span class="fo-mono text-brand fw-semibold"><?= esc($order['kode_pesanan']) ?></span>
            <button type="button" class="btn btn-sm btn-ghost" data-copy-text="<?= esc($order['kode_pesanan']) ?>" data-copy-label="Kode Pesanan">
              <i class="ti ti-copy"></i><span>Salin Kode</span>
            </button>
          </div>
          <div class="text-muted mt-2">Transfer tepat sesuai nominal <strong class="fo-mono text-dark"><?= format_rupiah($totalAmount) ?></strong> agar verifikasi otomatis lebih cepat.</div>
        </div>

        <form action="<?= site_url('orders/' . $order['id'] . '/confirm-payment') ?>" method="post" class="d-flex flex-wrap gap-2">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-brand px-4">
            <i class="ti ti-circle-check"></i><span>Saya Sudah Transfer</span>
          </button>
          <a href="<?= site_url('orders/' . $order['id']) ?>" class="btn btn-ghost">Bayar Nanti</a>
        </form>

      <?php elseif ($method === 'ewallet'): ?>
        <!-- METODE 3: E-WALLET -->
        <h2 class="h6 fw-bold mb-3"><i class="ti ti-device-mobile text-brand me-1"></i>Pilih Aplikasi E-Wallet</h2>
        <div class="d-flex flex-wrap gap-2 mb-3">
          <button type="button" class="fo-ordertype-btn active" data-ewallet-provider="GoPay">GoPay</button>
          <button type="button" class="fo-ordertype-btn" data-ewallet-provider="OVO">OVO</button>
          <button type="button" class="fo-ordertype-btn" data-ewallet-provider="DANA">DANA</button>
          <button type="button" class="fo-ordertype-btn" data-ewallet-provider="ShopeePay">ShopeePay</button>
        </div>

        <div class="p-3 rounded border bg-light mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div>
            <div class="small text-muted">Nomor <span id="ewalletProviderLabel" class="fw-semibold text-dark">GoPay</span> ManganRek</div>
            <div class="fo-mono fw-bold fs-5 text-dark">0812-0000-0001</div>
            <div class="small text-muted">a.n. <strong>ManganRek Surabaya</strong></div>
          </div>
          <button type="button" class="btn btn-sm btn-outline-brand" data-copy-text="081200000001" data-copy-label="Nomor E-Wallet ManganRek">
            <i class="ti ti-copy"></i><span>Salin Nomor</span>
          </button>
        </div>

        <ol class="small text-muted ps-3 mb-4 d-flex flex-column gap-1">
          <li>Buka aplikasi <strong id="ewalletStepApp">GoPay</strong> di ponsel kamu.</li>
          <li>Pilih menu <strong>Kirim / Transfer</strong> ke nomor <strong class="fo-mono text-dark">0812-0000-0001</strong>.</li>
          <li>Masukkan nominal <strong class="fo-mono text-dark"><?= format_rupiah($totalAmount) ?></strong> dan tambahkan catatan <strong class="fo-mono text-dark"><?= esc($order['kode_pesanan']) ?></strong>.</li>
          <li>Setelah transaksi berhasil, klik tombol konfirmasi di bawah.</li>
        </ol>

        <form action="<?= site_url('orders/' . $order['id'] . '/confirm-payment') ?>" method="post" class="d-flex flex-wrap gap-2">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-brand px-4">
            <i class="ti ti-circle-check"></i><span>Saya Sudah Bayar via E-Wallet</span>
          </button>
          <a href="<?= site_url('orders/' . $order['id']) ?>" class="btn btn-ghost">Bayar Nanti</a>
        </form>

      <?php else: ?>
        <!-- METODE 4: TUNAI -->
        <div class="p-4 rounded border bg-light mb-4">
          <div class="d-flex align-items-start gap-3">
            <span class="fo-brand-mark flex-shrink-0" style="width:42px;height:42px;font-size:1.3rem;" aria-hidden="true">
              <i class="ti ti-cash"></i>
            </span>
            <div>
              <h2 class="h6 fw-bold mb-1">Instruksi Pembayaran Tunai</h2>
              <?php if ($order['tipe_pesanan'] === 'delivery'): ?>
                <p class="small text-muted mb-2">
                  Pesanan <strong>Delivery Order</strong> kamu sedang diteruskan ke dapur. Mohon siapkan uang tunai sejumlah <strong class="fo-mono text-dark"><?= format_rupiah($totalAmount) ?></strong> untuk dibayarkan langsung ke kurir ManganRek saat pesanan tiba di alamatmu.
                </p>
              <?php elseif ($order['tipe_pesanan'] === 'take_away'): ?>
                <p class="small text-muted mb-2">
                  Pesanan <strong>Online Order</strong> kamu sedang disiapkan. Tunjukkan kode pesanan <strong class="fo-mono text-dark"><?= esc($order['kode_pesanan']) ?></strong> dan bayar tunai sebesar <strong class="fo-mono text-dark"><?= format_rupiah($totalAmount) ?></strong> di kasir ManganRek saat mengambil pesanan.
                </p>
              <?php else: ?>
                <p class="small text-muted mb-2">
                  Pesanan <strong>Dine In</strong> (<?= esc($order['nomor_meja'] ?: 'Meja') ?>) sudah masuk ke dapur. Silakan tunjukkan kode <strong class="fo-mono text-dark"><?= esc($order['kode_pesanan']) ?></strong> dan bayar tunai sebesar <strong class="fo-mono text-dark"><?= format_rupiah($totalAmount) ?></strong> langsung di kasir ManganRek.
                </p>
              <?php endif; ?>
              <div class="small text-brand fw-semibold">
                <i class="ti ti-clock me-1"></i><?= esc(order_eta_text($order)) ?>
              </div>
            </div>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
          <a href="<?= site_url('orders/' . $order['id']) ?>" class="btn btn-brand px-4">
            <i class="ti ti-receipt"></i><span>Pantau Status Pesanan</span>
          </a>
          <a href="<?= site_url('/') ?>" class="btn btn-ghost">Kembali ke Katalog</a>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Sidebar: Ringkasan Pesanan -->
  <div class="col-lg-5">
    <div class="fo-surface p-4">
      <h2 class="h6 fw-bold mb-3">Ringkasan Pesanan</h2>
      <div class="small mb-3 pb-3 border-bottom d-flex flex-column gap-1">
        <div class="d-flex justify-content-between">
          <span class="text-muted">Tipe Layanan</span>
          <strong class="text-dark"><?= esc(order_type_label($order['tipe_pesanan'])) ?></strong>
        </div>
        <?php if (! empty($order['nomor_meja'])): ?>
          <div class="d-flex justify-content-between">
            <span class="text-muted">Nomor Meja</span>
            <strong class="text-dark"><?= esc($order['nomor_meja']) ?></strong>
          </div>
        <?php endif; ?>
        <?php if (! empty($order['alamat_pengiriman'])): ?>
          <div class="d-flex justify-content-between gap-2">
            <span class="text-muted flex-shrink-0">Alamat</span>
            <span class="text-end text-dark"><?= esc($order['alamat_pengiriman']) ?></span>
          </div>
        <?php endif; ?>
        <div class="d-flex justify-content-between">
          <span class="text-muted">Metode Bayar</span>
          <strong class="text-brand"><?= esc(payment_method_label($method)) ?></strong>
        </div>
      </div>

      <div class="d-flex flex-column gap-2 mb-3">
        <?php $itemsSum = 0.0; foreach ($items as $item): $itemsSum += (float) $item['subtotal']; ?>
          <div class="d-flex justify-content-between small">
            <div>
              <span class="fw-semibold"><?= esc($item['nama_menu_snapshot']) ?></span>
              <span class="text-muted fo-mono">x<?= (int) $item['qty'] ?></span>
              <?php if (! empty($item['varian'])): ?>
                <div class="text-muted" style="font-size:0.75rem;">Varian: <?= esc($item['varian']) ?></div>
              <?php endif; ?>
            </div>
            <span class="fo-mono fw-semibold"><?= format_rupiah($item['subtotal']) ?></span>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="border-top pt-3 small d-flex flex-column gap-1">
        <div class="d-flex justify-content-between text-muted">
          <span>Subtotal Menu</span>
          <span class="fo-mono"><?= format_rupiah($itemsSum) ?></span>
        </div>
        <?php if ((float) ($order['ongkir'] ?? 0) > 0): ?>
          <div class="d-flex justify-content-between text-muted">
            <span>Ongkos Kirim</span>
            <span class="fo-mono"><?= format_rupiah($order['ongkir']) ?></span>
          </div>
        <?php endif; ?>
        <?php if ((float) ($order['diskon'] ?? 0) > 0): ?>
          <div class="d-flex justify-content-between text-brand">
            <span>Diskon (<?= esc($order['voucher_code']) ?>)</span>
            <span class="fo-mono">-<?= format_rupiah($order['diskon']) ?></span>
          </div>
        <?php endif; ?>
        <div class="d-flex justify-content-between fw-bold fs-6 pt-2 mt-1 border-top">
          <span>Total Bayar</span>
          <span class="fo-mono text-brand"><?= format_rupiah($totalAmount) ?></span>
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
