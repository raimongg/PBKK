<?php $pageHeading = 'Laporan Transaksi'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<!-- Filter Laporan -->
<div class="fo-surface p-3 p-md-4 mb-4">
  <form action="<?= site_url('admin/reports') ?>" method="get" class="row g-3 align-items-end">
    <div class="col-md-3">
      <label for="repStart" class="form-label">Dari Tanggal</label>
      <input type="date" id="repStart" name="start_date" class="form-control form-control-sm fo-mono" value="<?= esc($filters['start_date']) ?>">
    </div>
    <div class="col-md-3">
      <label for="repEnd" class="form-label">Sampai Tanggal</label>
      <input type="date" id="repEnd" name="end_date" class="form-control form-control-sm fo-mono" value="<?= esc($filters['end_date']) ?>">
    </div>
    <div class="col-md-2">
      <label for="repStatus" class="form-label">Status Pesanan</label>
      <select id="repStatus" name="status" class="form-select form-select-sm">
        <option value="">Semua</option>
        <?php foreach (['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'siap' => 'Siap', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $k => $v): ?>
          <option value="<?= $k ?>" <?= $filters['status_pesanan'] === $k ? 'selected' : '' ?>><?= $v ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <label for="repMethod" class="form-label">Metode Bayar</label>
      <select id="repMethod" name="method" class="form-select form-select-sm">
        <option value="">Semua</option>
        <?php foreach (['tunai' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer', 'ewallet' => 'E-Wallet'] as $k => $v): ?>
          <option value="<?= $k ?>" <?= $filters['metode_pembayaran'] === $k ? 'selected' : '' ?>><?= $v ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2 d-grid">
      <button type="submit" class="btn btn-sm btn-brand">Tampilkan</button>
    </div>
  </form>

  <?php $qs = http_build_query(['start_date' => $filters['start_date'], 'end_date' => $filters['end_date'], 'status' => $filters['status_pesanan'], 'method' => $filters['metode_pembayaran']]); ?>
  <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top">
    <a href="<?= site_url('admin/reports/export?' . $qs) ?>" class="btn btn-sm btn-outline-brand">
      <i class="ti ti-file-spreadsheet"></i><span>Export CSV</span>
    </a>
    <a href="<?= site_url('admin/reports/print?' . $qs) ?>" target="_blank" class="btn btn-sm btn-ghost">
      <i class="ti ti-printer"></i><span>Cetak / PDF</span>
    </a>
  </div>
</div>

<!-- KPI Summary -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="fo-surface p-3">
      <div class="small text-muted">Pendapatan Lunas</div>
      <div class="fs-5 fo-mono fw-bold text-brand mt-1"><?= format_rupiah($paidRevenue) ?></div>
      <div class="small text-muted fo-mono"><?= (int) $paidOrdersCount ?> transaksi lunas</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="fo-surface p-3">
      <div class="small text-muted">Total Transaksi</div>
      <div class="fs-5 fo-mono fw-bold text-dark mt-1"><?= (int) $totalOrders ?></div>
      <div class="small text-muted fo-mono">Selesai: <?= (int) $completedCount ?> | Batal: <?= (int) $cancelledCount ?></div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="fo-surface p-3">
      <div class="small text-muted">Rata-Rata Transaksi</div>
      <div class="fs-5 fo-mono fw-bold text-dark mt-1"><?= format_rupiah($avgOrder) ?></div>
      <div class="small text-muted">Per transaksi lunas</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="fo-surface p-3">
      <div class="small text-muted">Total Porsi Terjual</div>
      <div class="fs-5 fo-mono fw-bold text-dark mt-1"><?= (int) $totalQty ?> porsi</div>
      <div class="small text-muted">Pada periode terpilih</div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="fo-surface p-4">
      <h2 class="h6 fw-bold mb-3">Daftar Transaksi</h2>
      <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
          <thead>
            <tr>
              <th>Kode</th>
              <th>Tanggal</th>
              <th>Customer</th>
              <th>Metode</th>
              <th class="text-center">Status</th>
              <th class="text-end">Total</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($orders)): ?>
              <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada transaksi pada periode ini.</td></tr>
            <?php else: ?>
              <?php foreach ($orders as $o): ?>
                <tr>
                  <td><a href="<?= site_url('admin/orders/' . $o['id']) ?>" class="fo-mono fw-bold text-brand text-decoration-none"><?= esc($o['kode_pesanan']) ?></a></td>
                  <td class="fo-mono"><?= date('d/m/Y H:i', strtotime((string) $o['created_at'])) ?></td>
                  <td><?= esc($o['customer_nama']) ?></td>
                  <td><?= esc(payment_method_label($o['metode_pembayaran'])) ?></td>
                  <td class="text-center"><?= order_status_badge($o['status_pesanan']) ?></td>
                  <td class="text-end fo-mono fw-semibold"><?= format_rupiah($o['total_harga']) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="fo-surface p-4">
      <h2 class="h6 fw-bold mb-3 d-flex align-items-center gap-2"><i class="ti ti-award text-brand"></i><span>Menu Terlaris</span></h2>
      <?php if (empty($topMenus)): ?>
        <p class="text-muted small mb-0">Belum ada penjualan lunas pada periode ini.</p>
      <?php else: ?>
        <div class="list-group list-group-flush">
          <?php foreach ($topMenus as $tm): ?>
            <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
              <div>
                <div class="fw-semibold small"><?= esc($tm['nama_menu']) ?></div>
                <div class="text-muted fo-mono" style="font-size:0.75rem;"><?= format_rupiah($tm['total_omzet']) ?></div>
              </div>
              <span class="fo-badge fo-badge-accent fo-mono"><?= (int) $tm['total_qty'] ?> porsi</span>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
