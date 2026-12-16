<?php $pageHeading = 'Detail Pesanan ' . $order['kode_pesanan']; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <a href="<?= site_url('admin/orders') ?>" class="btn btn-sm btn-ghost">
    <i class="ti ti-arrow-left"></i><span>Daftar Pesanan</span>
  </a>
  <a href="<?= site_url('admin/orders/' . $order['id'] . '/receipt') ?>" target="_blank" class="btn btn-sm btn-outline-brand">
    <i class="ti ti-printer"></i><span>Cetak Struk</span>
  </a>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="fo-surface p-4 mb-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h2 class="h6 fw-bold mb-0">Item Pesanan</h2>
          <div class="small text-muted fo-mono"><?= date('d M Y, H:i', strtotime((string) $order['created_at'])) ?></div>
        </div>
        <div class="d-flex gap-2">
          <?= payment_status_badge($order['status_pembayaran']) ?>
          <?= order_status_badge($order['status_pesanan']) ?>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th>Menu</th>
              <th class="text-end">Harga Satuan</th>
              <th class="text-center">Qty</th>
              <th class="text-end">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $item): ?>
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
          <tfoot class="border-top">
            <tr>
              <th colspan="3" class="text-end">Total Tagihan</th>
              <th class="text-end fo-mono text-brand fs-5"><?= format_rupiah($order['total_harga']) ?></th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    <div class="fo-surface p-4">
      <h2 class="h6 fw-bold mb-3">Informasi Customer &amp; Pengiriman</h2>
      <div class="row small gy-2">
        <div class="col-sm-6"><strong>Nama Customer:</strong> <?= esc($order['customer_nama']) ?></div>
        <div class="col-sm-6"><strong>Email:</strong> <?= esc($order['customer_email']) ?></div>
        <div class="col-sm-6"><strong>No. HP:</strong> <span class="fo-mono"><?= esc($order['customer_hp'] ?: '-') ?></span></div>
        <div class="col-sm-6"><strong>Tipe Pesanan:</strong> <?= esc(order_type_label($order['tipe_pesanan'])) ?></div>
        <div class="col-sm-6">
          <strong>Metode Bayar:</strong> <?= esc(payment_method_label($order['metode_pembayaran'])) ?>
          <?php if (! empty($order['payment_type'])): ?>
            <span class="text-muted">(<?= esc(midtrans_channel_label($order['payment_type'])) ?>)</span>
          <?php endif; ?>
        </div>
        <div class="col-sm-6"><strong>Petugas:</strong> <?= esc($order['handler_nama'] ?: '-') ?></div>
        <?php if (! empty($order['midtrans_order_id'])): ?>
          <div class="col-sm-6"><strong>Ref Midtrans:</strong> <span class="fo-mono"><?= esc($order['midtrans_order_id']) ?></span></div>
        <?php endif; ?>
        <?php if (! empty($order['paid_at'])): ?>
          <div class="col-sm-6"><strong>Waktu Lunas:</strong> <span class="fo-mono"><?= date('d M Y, H:i', strtotime((string) $order['paid_at'])) ?></span></div>
        <?php endif; ?>
        <?php if (! empty($order['nomor_meja'])): ?>
          <div class="col-12"><strong>Nomor Meja:</strong> <?= esc($order['nomor_meja']) ?></div>
        <?php endif; ?>
        <?php if (! empty($order['alamat_pengiriman'])): ?>
          <div class="col-12"><strong>Alamat Pengiriman:</strong> <?= esc($order['alamat_pengiriman']) ?></div>
        <?php endif; ?>
        <?php if (! empty($order['catatan'])): ?>
          <div class="col-12"><strong>Catatan Pesanan:</strong> <?= esc($order['catatan']) ?></div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="fo-surface p-4">
      <h2 class="h6 fw-bold mb-3 d-flex align-items-center gap-2"><i class="ti ti-adjustments text-brand"></i><span>Perbarui Status Pesanan</span></h2>
      <form action="<?= site_url('admin/orders/' . $order['id'] . '/status') ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
          <label for="status_pembayaran" class="form-label">Status Pembayaran</label>
          <select name="status_pembayaran" id="status_pembayaran" class="form-select">
            <option value="belum_bayar" <?= $order['status_pembayaran'] === 'belum_bayar' ? 'selected' : '' ?>>Belum Bayar</option>
            <option value="lunas" <?= $order['status_pembayaran'] === 'lunas' ? 'selected' : '' ?>>Lunas</option>
          </select>
        </div>

        <div class="mb-4">
          <label for="status_pesanan" class="form-label">Status Pesanan</label>
          <select name="status_pesanan" id="status_pesanan" class="form-select">
            <option value="menunggu" <?= $order['status_pesanan'] === 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
            <option value="diproses" <?= $order['status_pesanan'] === 'diproses' ? 'selected' : '' ?>>Diproses di Dapur</option>
            <option value="siap" <?= $order['status_pesanan'] === 'siap' ? 'selected' : '' ?>>Siap Disajikan / Diantar</option>
            <option value="selesai" <?= $order['status_pesanan'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
            <option value="dibatalkan" <?= $order['status_pesanan'] === 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan (Kembalikan Stok)</option>
          </select>
        </div>

        <button type="submit" class="btn btn-brand w-100">
          <i class="ti ti-check"></i><span>Simpan Status</span>
        </button>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
