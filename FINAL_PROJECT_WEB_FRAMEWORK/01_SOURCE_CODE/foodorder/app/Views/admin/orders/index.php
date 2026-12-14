<?php $pageHeading = 'Kelola Pesanan'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="fo-surface p-3 mb-3">
  <form action="<?= site_url('admin/orders') ?>" method="get" class="row g-2 align-items-center">
    <div class="col-md-4">
      <input type="text" name="q" class="form-control form-control-sm" value="<?= esc((string) ($filters['keyword'] ?? '')) ?>" placeholder="Cari kode pesanan atau nama customer..." aria-label="Cari pesanan">
    </div>
    <div class="col-md-3">
      <select name="status" class="form-select form-select-sm" aria-label="Filter status pesanan">
        <option value="">Semua Status Pesanan</option>
        <?php foreach (['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'siap' => 'Siap', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $k => $v): ?>
          <option value="<?= $k ?>" <?= ($filters['status_pesanan'] ?? '') === $k ? 'selected' : '' ?>><?= $v ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <select name="payment" class="form-select form-select-sm" aria-label="Filter status pembayaran">
        <option value="">Semua Status Pembayaran</option>
        <option value="belum_bayar" <?= ($filters['status_pembayaran'] ?? '') === 'belum_bayar' ? 'selected' : '' ?>>Belum Bayar</option>
        <option value="lunas" <?= ($filters['status_pembayaran'] ?? '') === 'lunas' ? 'selected' : '' ?>>Lunas</option>
      </select>
    </div>
    <div class="col-md-2 d-flex gap-1">
      <button type="submit" class="btn btn-sm btn-brand flex-grow-1">Filter</button>
      <a href="<?= site_url('admin/orders') ?>" class="btn btn-sm btn-ghost">Reset</a>
    </div>
  </form>
</div>

<div class="fo-surface overflow-hidden">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0 small">
      <thead>
        <tr>
          <th>Kode &amp; Tanggal</th>
          <th>Customer</th>
          <th>Tipe &amp; Bayar</th>
          <th class="text-end">Total</th>
          <th class="text-center">Pembayaran</th>
          <th class="text-center">Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($orders)): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data pesanan.</td></tr>
        <?php else: ?>
          <?php foreach ($orders as $order): ?>
            <tr>
              <td>
                <div class="fo-mono fw-bold text-dark"><?= esc($order['kode_pesanan']) ?></div>
                <div class="text-muted fo-mono" style="font-size:0.75rem;"><?= date('d M Y, H:i', strtotime((string) $order['created_at'])) ?></div>
              </td>
              <td>
                <div class="fw-semibold"><?= esc($order['customer_nama']) ?></div>
                <div class="text-muted" style="font-size:0.75rem;"><?= esc($order['customer_hp'] ?: $order['customer_email']) ?></div>
              </td>
              <td>
                <div><?= esc(order_type_label($order['tipe_pesanan'])) ?></div>
                <div class="text-muted" style="font-size:0.75rem;"><?= esc(payment_method_label($order['metode_pembayaran'])) ?></div>
              </td>
              <td class="text-end fo-mono fw-bold"><?= format_rupiah($order['total_harga']) ?></td>
              <td class="text-center"><?= payment_status_badge($order['status_pembayaran']) ?></td>
              <td class="text-center"><?= order_status_badge($order['status_pesanan']) ?></td>
              <td class="text-end text-nowrap">
                <a href="<?= site_url('admin/orders/' . $order['id']) ?>" class="btn btn-sm btn-outline-brand">Detail</a>
                <a href="<?= site_url('admin/orders/' . $order['id'] . '/receipt') ?>" target="_blank" class="btn btn-sm btn-ghost" aria-label="Cetak struk"><i class="ti ti-printer"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
