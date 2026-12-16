<?= $this->extend('layouts/front') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
  <div>
    <a href="<?= site_url('orders') ?>" class="text-decoration-none small text-muted"><i class="ti ti-arrow-left me-1"></i>Kembali ke Pesanan Saya</a>
    <h1 class="h3 fw-bold mt-1 mb-0">Pesanan <span class="fo-mono"><?= esc($order['kode_pesanan']) ?></span></h1>
  </div>
  <div class="d-flex flex-wrap gap-2 align-items-center">
    <?= payment_status_badge($order['status_pembayaran']) ?>
    <?= order_status_badge($order['status_pesanan']) ?>
    <form action="<?= site_url('orders/' . $order['id'] . '/reorder') ?>" method="post">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-sm btn-brand">
        <i class="ti ti-repeat"></i><span>Pesan Lagi</span>
      </button>
    </form>
  </div>
</div>

<!-- Timeline Pelacakan Status + Estimasi Waktu -->
<div class="fo-surface p-4 mb-4">
  <?php if ($order['status_pesanan'] === 'dibatalkan'): ?>
    <div class="alert alert-danger fo-alert mb-0">
      <i class="ti ti-circle-x me-2"></i><strong>Pesanan Dibatalkan.</strong> Pesanan ini tidak dilanjutkan ke dapur dan stok menu telah dikembalikan.
    </div>
  <?php else: ?>
    <?php
      $finalLabel = $order['tipe_pesanan'] === 'delivery' ? 'Selesai / Diantar' : 'Selesai';
      $steps = [
          'menunggu' => ['Diterima', 'ti-receipt'],
          'diproses' => ['Diproses', 'ti-flame'],
          'siap'     => ['Siap', 'ti-bell-ringing'],
          'selesai'  => [$finalLabel, 'ti-check'],
      ];
      $stepKeys     = array_keys($steps);
      $currentIndex = array_search($order['status_pesanan'], $stepKeys, true);
    ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
      <h2 class="h6 fw-bold mb-0">Timeline Pelacakan Pesanan</h2>
      <span class="fo-badge fo-badge-accent"><i class="ti ti-clock"></i><?= esc(order_eta_text($order)) ?></span>
    </div>
    <div class="fo-stepper">
      <?php $idx = 0; foreach ($steps as $key => [$label, $icon]): ?>
        <?php
          $cls = '';
          if ($idx < $currentIndex) $cls = 'completed';
          elseif ($idx === $currentIndex) $cls = 'active';
        ?>
        <div class="fo-step <?= $cls ?>">
          <div class="fo-step-circle"><i class="ti <?= $icon ?>"></i></div>
          <div class="small fw-semibold"><?= esc($label) ?></div>
        </div>
      <?php $idx++; endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="fo-surface p-4 mb-4">
      <h2 class="h6 fw-bold mb-3">Rincian Menu Dipesan</h2>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th>Menu</th>
              <th class="text-end">Harga</th>
              <th class="text-center">Qty</th>
              <th class="text-end">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php $itemsSum = 0.0; foreach ($items as $item): $itemsSum += (float) $item['subtotal']; ?>
              <tr>
                <td>
                  <div class="fw-semibold"><?= esc($item['nama_menu_snapshot']) ?></div>
                  <?php if (! empty($item['varian'])): ?>
                    <div class="small text-muted">Varian: <?= esc($item['varian']) ?></div>
                  <?php endif; ?>
                  <?php if (! empty($item['addons'])): ?>
                    <div class="small text-muted">Add-on: <?= esc($item['addons']) ?></div>
                  <?php endif; ?>
                  <?php if (! empty($item['catatan'])): ?>
                    <div class="small text-muted">Catatan: <?= esc($item['catatan']) ?></div>
                  <?php endif; ?>
                </td>
                <td class="text-end fo-mono"><?= format_rupiah($item['harga_satuan']) ?></td>
                <td class="text-center fo-mono"><?= (int) $item['qty'] ?></td>
                <td class="text-end fo-mono fw-semibold"><?= format_rupiah($item['subtotal']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot class="border-top small">
            <tr>
              <td colspan="3" class="text-end text-muted">Subtotal Menu</td>
              <td class="text-end fo-mono"><?= format_rupiah($itemsSum) ?></td>
            </tr>
            <?php if ((float) ($order['ongkir'] ?? 0) > 0): ?>
              <tr>
                <td colspan="3" class="text-end text-muted">Ongkos Kirim</td>
                <td class="text-end fo-mono"><?= format_rupiah($order['ongkir']) ?></td>
              </tr>
            <?php endif; ?>
            <?php if ((float) ($order['diskon'] ?? 0) > 0): ?>
              <tr>
                <td colspan="3" class="text-end text-brand">Diskon Voucher (<?= esc($order['voucher_code']) ?>)</td>
                <td class="text-end fo-mono text-brand">-<?= format_rupiah($order['diskon']) ?></td>
              </tr>
            <?php endif; ?>
            <tr>
              <th colspan="3" class="text-end fs-6">Total Pembayaran</th>
              <th class="text-end fo-mono text-brand fs-5"><?= format_rupiah($order['total_harga']) ?></th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    <!-- Rating & Ulasan Setelah Pesanan Selesai -->
    <?php if ($order['status_pesanan'] === 'selesai'): ?>
      <div class="fo-surface p-4">
        <h2 class="h6 fw-bold mb-1">Beri Rating &amp; Ulasan Menu</h2>
        <p class="small text-muted mb-3">Pesanan Anda telah selesai. Nilai hidangan yang Anda nikmati.</p>

        <div class="d-flex flex-column gap-3">
          <?php foreach ($items as $item): ?>
            <?php $alreadyReviewed = in_array((int) $item['menu_id'], $reviewedMenuIds ?? [], true); ?>
            <div class="p-3 rounded border bg-light">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-semibold small"><?= esc($item['nama_menu_snapshot']) ?></span>
                <?php if ($alreadyReviewed): ?>
                  <span class="fo-badge fo-badge-success"><i class="ti ti-check"></i>Sudah Diulas</span>
                <?php endif; ?>
              </div>

              <?php if (! $alreadyReviewed): ?>
                <form action="<?= site_url('reviews/store') ?>" method="post" class="row g-2 align-items-end">
                  <?= csrf_field() ?>
                  <input type="hidden" name="menu_id" value="<?= (int) $item['menu_id'] ?>">
                  <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                  <div class="col-sm-4">
                    <label class="form-label small mb-1">Rating</label>
                    <select name="rating" class="form-select form-select-sm" required>
                      <option value="5">5 Bintang - Sangat Enak</option>
                      <option value="4">4 Bintang - Enak</option>
                      <option value="3">3 Bintang - Cukup</option>
                      <option value="2">2 Bintang - Kurang</option>
                      <option value="1">1 Bintang - Kurang Puas</option>
                    </select>
                  </div>
                  <div class="col-sm-6">
                    <label class="form-label small mb-1">Ulasan Singkat</label>
                    <input type="text" name="komentar" class="form-control form-control-sm" placeholder="Rasa mantap, porsi pas..." required>
                  </div>
                  <div class="col-sm-2 d-grid">
                    <button type="submit" class="btn btn-sm btn-brand">Kirim</button>
                  </div>
                </form>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <div class="col-lg-4">
    <?php
      $isOnlineMethod = in_array((string) $order['metode_pembayaran'], ['qris', 'transfer', 'ewallet'], true);
      $isPaid         = $order['status_pembayaran'] === 'lunas';
      $isCancelled    = $order['status_pesanan'] === 'dibatalkan';
      $txDetail       = strtolower((string) ($order['payment_status_detail'] ?? ''));
    ?>

    <?php if (! $isCancelled): ?>
      <div class="fo-surface p-4 mb-4" id="orderPaymentBox">
        <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
          <h2 class="h6 fw-bold mb-0 d-flex align-items-center gap-1">
            <i class="ti ti-credit-card text-brand"></i><span>Pembayaran</span>
          </h2>
          <?= payment_status_badge($order['status_pembayaran']) ?>
        </div>

        <?php if ($isPaid): ?>
          <div class="p-3 rounded border bg-light small">
            <div class="fw-bold text-success mb-1"><i class="ti ti-circle-check me-1"></i>Pembayaran Terverifikasi Lunas</div>
            <div class="text-muted">Metode: <strong class="text-dark"><?= esc(! empty($order['payment_type']) ? midtrans_channel_label($order['payment_type']) : payment_method_label($order['metode_pembayaran'])) ?></strong></div>
            <?php if (! empty($order['paid_at'])): ?>
              <div class="text-muted fo-mono mt-1">Dibayar: <?= date('d M Y, H:i', strtotime((string) $order['paid_at'])) ?> WIB</div>
            <?php endif; ?>
            <?php if (! empty($order['midtrans_order_id'])): ?>
              <div class="text-muted fo-mono" style="font-size:0.74rem;">Ref: <?= esc($order['midtrans_order_id']) ?></div>
            <?php endif; ?>
          </div>
        <?php elseif ($isOnlineMethod): ?>
          <div class="p-3 rounded border bg-light mb-3">
            <div class="d-flex justify-content-between align-items-center small mb-1">
              <span class="text-muted">Metode Dipilih</span>
              <strong class="text-dark"><?= esc(payment_method_label($order['metode_pembayaran'])) ?></strong>
            </div>
            <div class="d-flex justify-content-between align-items-center">
              <span class="small text-muted">Total Tagihan</span>
              <strong class="fo-mono text-brand fs-5"><?= format_rupiah($order['total_harga']) ?></strong>
            </div>
            <?php if (in_array($txDetail, ['expire', 'cancel', 'deny', 'failure'], true)): ?>
              <div class="small text-danger mt-2">
                <i class="ti ti-alert-circle me-1"></i>Kode pembayaran sebelumnya <?= esc(strtoupper($txDetail)) ?>. Klik tombol di bawah untuk membuat kode baru.
              </div>
            <?php endif; ?>
          </div>

          <?php if (! empty($midtransConfigured) || ! empty($paymentDemoMode)): ?>
            <div class="d-grid gap-2 mb-3">
              <button type="button"
                      class="btn btn-brand"
                      data-midtrans-pay="order"
                      data-target-id="<?= (int) $order['id'] ?>"
                      data-auto-pay="<?= ! empty($autoPay) ? '1' : '0' ?>">
                <i class="ti ti-qrcode"></i>
                <span>Bayar Sekarang (<?= esc(payment_method_label($order['metode_pembayaran'])) ?>)</span>
              </button>
              <?php if (! empty($midtransConfigured)): ?>
                <button type="button"
                        class="btn btn-outline-brand btn-sm"
                        data-midtrans-check="order"
                        data-target-id="<?= (int) $order['id'] ?>">
                  <i class="ti ti-refresh"></i>
                  <span>Cek Status Pembayaran</span>
                </button>
                <?php if (! empty($order['payment_url'])): ?>
                  <a href="<?= esc($order['payment_url']) ?>" target="_blank" rel="noopener" class="btn btn-ghost btn-sm">
                    <i class="ti ti-external-link"></i><span>Buka Halaman Midtrans</span>
                  </a>
                <?php endif; ?>
              <?php endif; ?>
            </div>

            <div id="paymentStatusFeedback" class="small mb-2"></div>

            <?php if (! empty($paymentDemoMode)): ?>
              <div class="small text-muted p-2 rounded border bg-light mb-3" style="font-size:0.76rem;">
                <i class="ti ti-sparkles text-brand me-1"></i>
                <strong>Mode Payment Gateway Demo:</strong> Klik <strong>Bayar Sekarang</strong> untuk menampilkan kode QRIS, Nomor Virtual Account, atau E-Wallet dan simulasikan pembayaran lunas.
              </div>
            <?php elseif (! empty($midtransSandbox)): ?>
              <div class="small text-muted p-2 rounded border bg-light mb-3" style="font-size:0.76rem;">
                <i class="ti ti-flask text-brand me-1"></i>
                <strong>Mode Sandbox:</strong> Uji pembayaran QRIS / Virtual Account / GoPay melalui
                <a href="https://simulator.sandbox.midtrans.com/" target="_blank" rel="noopener" class="text-brand fw-semibold">Midtrans Payment Simulator</a>, lalu klik <strong>Cek Status Pembayaran</strong>.
              </div>
            <?php endif; ?>
          <?php else: ?>
            <div class="alert alert-warning fo-alert small mb-3">
              <i class="ti ti-alert-triangle me-1"></i>
              <strong>Midtrans belum dikonfigurasi.</strong> Isi <code>midtrans.serverKey</code> dan <code>midtrans.clientKey</code> di file <code>.env</code> dari Dashboard Midtrans Sandbox agar popup QRIS / Transfer / E-Wallet muncul.
            </div>
          <?php endif; ?>

          <div class="pt-2 border-top">
            <label for="switchOrderPayMethod" class="form-label small text-muted mb-1">Ganti Metode Pembayaran</label>
            <div class="input-group input-group-sm">
              <select id="switchOrderPayMethod" class="form-select">
                <option value="qris" <?= $order['metode_pembayaran'] === 'qris' ? 'selected' : '' ?>>QRIS</option>
                <option value="transfer" <?= $order['metode_pembayaran'] === 'transfer' ? 'selected' : '' ?>>Transfer Bank (VA)</option>
                <option value="ewallet" <?= $order['metode_pembayaran'] === 'ewallet' ? 'selected' : '' ?>>E-Wallet (GoPay/ShopeePay/DANA)</option>
                <option value="tunai" <?= $order['metode_pembayaran'] === 'tunai' ? 'selected' : '' ?>>Tunai (Kasir / COD)</option>
              </select>
              <button type="button"
                      class="btn btn-outline-secondary"
                      data-midtrans-switch="order"
                      data-target-id="<?= (int) $order['id'] ?>"
                      data-select-id="switchOrderPayMethod">
                Ubah
              </button>
            </div>
          </div>
        <?php else: ?>
          <div class="p-3 rounded border bg-light small mb-3">
            <div class="fw-bold text-dark mb-1">
              <i class="ti ti-cash text-brand me-1"></i>
              <?= $order['tipe_pesanan'] === 'delivery' ? 'Bayar Tunai ke Kurir (COD)' : 'Bayar Tunai di Kasir' ?>
            </div>
            <p class="text-muted mb-2">
              Siapkan uang tunai sebesar <strong class="fo-mono text-brand"><?= format_rupiah($order['total_harga']) ?></strong> dan tunjukkan kode <strong class="fo-mono"><?= esc($order['kode_pesanan']) ?></strong>.
            </p>
          </div>
          <div class="pt-2 border-top">
            <label for="switchOrderPayMethod" class="form-label small text-muted mb-1">Ingin bayar online saja?</label>
            <div class="input-group input-group-sm">
              <select id="switchOrderPayMethod" class="form-select">
                <option value="qris">QRIS</option>
                <option value="transfer">Transfer Bank (VA)</option>
                <option value="ewallet">E-Wallet</option>
              </select>
              <button type="button"
                      class="btn btn-outline-brand"
                      data-midtrans-switch="order"
                      data-target-id="<?= (int) $order['id'] ?>"
                      data-select-id="switchOrderPayMethod">
                Bayar Online
              </button>
            </div>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="fo-surface p-4">
      <h2 class="h6 fw-bold mb-3">Informasi Pesanan</h2>
      <dl class="row small mb-0">
        <dt class="col-5 text-muted">Tanggal</dt>
        <dd class="col-7 fo-mono"><?= date('d M Y, H:i', strtotime((string) $order['created_at'])) ?></dd>

        <dt class="col-5 text-muted">Tipe</dt>
        <dd class="col-7"><?= esc(order_type_label($order['tipe_pesanan'])) ?></dd>

        <?php if (! empty($order['nomor_meja'])): ?>
          <dt class="col-5 text-muted">No. Meja</dt>
          <dd class="col-7 fw-semibold"><?= esc($order['nomor_meja']) ?></dd>
        <?php endif; ?>

        <?php if (! empty($order['alamat_pengiriman'])): ?>
          <dt class="col-5 text-muted">Alamat</dt>
          <dd class="col-7"><?= esc($order['alamat_pengiriman']) ?></dd>
        <?php endif; ?>

        <dt class="col-5 text-muted">Pembayaran</dt>
        <dd class="col-7">
          <?= esc(payment_method_label($order['metode_pembayaran'])) ?>
          <?php if (! empty($order['payment_type'])): ?>
            <div class="text-muted" style="font-size:0.74rem;"><?= esc(midtrans_channel_label($order['payment_type'])) ?></div>
          <?php endif; ?>
        </dd>

        <dt class="col-5 text-muted">Petugas</dt>
        <dd class="col-7"><?= esc($order['handler_nama'] ?: 'Menunggu kasir') ?></dd>

        <?php if (! empty($order['catatan'])): ?>
          <dt class="col-5 text-muted">Catatan</dt>
          <dd class="col-7"><?= esc($order['catatan']) ?></dd>
        <?php endif; ?>
      </dl>

      <?php if ($order['status_pesanan'] === 'menunggu'): ?>
        <hr>
        <form action="<?= site_url('orders/' . $order['id'] . '/cancel') ?>" method="post" data-confirm="Batalkan pesanan ini? Stok menu akan dikembalikan otomatis.">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-outline-danger w-100 btn-sm">
            <i class="ti ti-circle-x"></i><span>Batalkan Pesanan</span>
          </button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php if (! empty($paymentDemoMode)): ?>
  <?= view('partials/payment_demo_modal') ?>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if (! empty($midtransConfigured)): ?>
  <script src="<?= esc($midtransSnapJsUrl) ?>" data-client-key="<?= esc($midtransClientKey) ?>"></script>
<?php elseif (! empty($paymentDemoMode)): ?>
  <script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
<?php endif; ?>
<?= $this->endSection() ?>
