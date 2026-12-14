<?= $this->extend('layouts/front') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
  <div>
    <h1 class="h3 fw-bold mb-1">Pesanan Saya</h1>
    <p class="text-muted small mb-0">Lacak status pesanan secara langsung atau ulangi pesanan sebelumnya dalam satu klik.</p>
  </div>
  <a href="<?= site_url('/') ?>" class="btn btn-brand px-4">
    <i class="ti ti-plus"></i><span>Pesan Baru</span>
  </a>
</div>

<div class="d-flex gap-2 overflow-auto pb-2 mb-3">
  <a href="<?= site_url('orders') ?>" class="fo-cat-tab <?= empty($activeStatus) ? 'active' : '' ?>">Semua</a>
  <?php foreach (['menunggu' => 'Diterima', 'diproses' => 'Diproses', 'siap' => 'Siap', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $st => $label): ?>
    <a href="<?= site_url('orders?status=' . $st) ?>" class="fo-cat-tab <?= $activeStatus === $st ? 'active' : '' ?>"><?= $label ?></a>
  <?php endforeach; ?>
</div>

<?php if (empty($orders)): ?>
  <div class="fo-surface p-5 text-center">
    <i class="ti ti-inbox fs-1 text-muted d-block mb-2"></i>
    <h2 class="h5 fw-bold">Belum Ada Pesanan</h2>
    <p class="text-muted small mb-3">Anda belum memiliki transaksi pada filter status ini.</p>
    <a href="<?= site_url('/') ?>" class="btn btn-outline-brand px-4">Lihat Menu</a>
  </div>
<?php else: ?>
  <div class="row g-3">
    <?php foreach ($orders as $order): ?>
      <div class="col-md-6">
        <div class="fo-surface p-4 h-100 d-flex flex-column">
          <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <div>
              <div class="fo-mono fw-bold text-dark"><?= esc($order['kode_pesanan']) ?></div>
              <div class="small text-muted fo-mono">
                <?= date('d M Y, H:i', strtotime((string) $order['created_at'])) ?>
              </div>
            </div>
            <?= order_status_badge($order['status_pesanan']) ?>
          </div>

          <div class="small text-muted mb-2 d-flex flex-wrap gap-3">
            <span><i class="ti ti-shopping-bag me-1"></i><?= esc(order_type_label($order['tipe_pesanan'])) ?></span>
            <span><i class="ti ti-wallet me-1"></i><?= esc(payment_method_label($order['metode_pembayaran'])) ?></span>
          </div>

          <div class="small text-brand fw-semibold mb-3">
            <i class="ti ti-clock me-1"></i><?= esc(order_eta_text($order)) ?>
          </div>

          <div class="mt-auto pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
              <div class="small text-muted">Total Pembayaran</div>
              <div class="fo-mono fw-bold text-brand"><?= format_rupiah($order['total_harga']) ?></div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
              <form action="<?= site_url('orders/' . $order['id'] . '/reorder') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-ghost">
                  <i class="ti ti-repeat"></i><span>Pesan Lagi</span>
                </button>
              </form>
              <a href="<?= site_url('orders/' . $order['id']) ?>" class="btn btn-sm btn-outline-brand">Lacak Detail</a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?= $this->endSection() ?>
