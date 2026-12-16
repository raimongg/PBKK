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
    <?php if ($order['status_pembayaran'] === 'belum_bayar' && $order['status_pesanan'] !== 'dibatalkan'): ?>
      <a href="<?= site_url('orders/' . $order['id'] . '/payment') ?>" class="btn btn-sm btn-outline-brand">
        <i class="ti ti-credit-card"></i><span>Instruksi Pembayaran</span>
      </a>
    <?php endif; ?>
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
        <dd class="col-7"><?= esc(payment_method_label($order['metode_pembayaran'])) ?></dd>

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
<?= $this->endSection() ?>
