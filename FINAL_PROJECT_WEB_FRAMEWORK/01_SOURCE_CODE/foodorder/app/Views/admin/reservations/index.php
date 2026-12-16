<?php $pageHeading = 'Kelola Booking Tempat'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="fo-surface p-3 mb-3">
  <form action="<?= site_url('admin/reservations') ?>" method="get" class="row g-2 align-items-center">
    <div class="col-md-3">
      <input type="text" name="q" class="form-control form-control-sm" value="<?= esc((string) ($filters['keyword'] ?? '')) ?>" placeholder="Cari kode, nama, atau HP..." aria-label="Cari reservasi">
    </div>
    <div class="col-md-3">
      <input type="date" name="tanggal" class="form-control form-control-sm fo-mono" value="<?= esc((string) ($filters['tanggal'] ?? '')) ?>" aria-label="Filter tanggal">
    </div>
    <div class="col-md-2">
      <select name="area" class="form-select form-select-sm" aria-label="Filter area">
        <option value="">Semua Area</option>
        <option value="indoor" <?= ($filters['area_tempat'] ?? '') === 'indoor' ? 'selected' : '' ?>>Indoor AC</option>
        <option value="outdoor" <?= ($filters['area_tempat'] ?? '') === 'outdoor' ? 'selected' : '' ?>>Outdoor Taman</option>
        <option value="vip_room" <?= ($filters['area_tempat'] ?? '') === 'vip_room' ? 'selected' : '' ?>>VIP Room</option>
      </select>
    </div>
    <div class="col-md-2">
      <select name="status" class="form-select form-select-sm" aria-label="Filter status">
        <option value="">Semua Status</option>
        <option value="menunggu" <?= ($filters['status_booking'] ?? '') === 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
        <option value="dikonfirmasi" <?= ($filters['status_booking'] ?? '') === 'dikonfirmasi' ? 'selected' : '' ?>>Dikonfirmasi</option>
        <option value="selesai" <?= ($filters['status_booking'] ?? '') === 'selesai' ? 'selected' : '' ?>>Selesai</option>
        <option value="dibatalkan" <?= ($filters['status_booking'] ?? '') === 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
      </select>
    </div>
    <div class="col-md-2 d-flex gap-1">
      <button type="submit" class="btn btn-sm btn-brand flex-grow-1">Filter</button>
      <a href="<?= site_url('admin/reservations') ?>" class="btn btn-sm btn-ghost">Reset</a>
    </div>
  </form>
</div>

<div class="fo-surface overflow-hidden">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0 small">
      <thead>
        <tr>
          <th>Kode &amp; Jadwal</th>
          <th>Pemesan</th>
          <th>Area &amp; Tamu</th>
          <th>DP Disepakati</th>
          <th>Status</th>
          <th style="min-width:340px;">Meja, DP &amp; Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($reservations)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data booking tempat.</td></tr>
        <?php else: ?>
          <?php foreach ($reservations as $bk): ?>
            <tr>
              <td>
                <div class="fo-mono fw-bold text-dark"><?= esc($bk['kode_booking']) ?></div>
                <div class="fo-mono text-muted" style="font-size:0.75rem;">
                  <?= date('d M Y', strtotime((string) $bk['tanggal_booking'])) ?>, <?= esc($bk['jam_booking']) ?> WIB
                </div>
              </td>
              <td>
                <div class="fw-semibold"><?= esc($bk['nama_pemesan']) ?></div>
                <div class="text-muted fo-mono" style="font-size:0.75rem;"><?= esc($bk['no_hp']) ?></div>
                <?php if (! empty($bk['catatan'])): ?>
                  <div class="text-muted" style="font-size:0.75rem;">Catatan: <?= esc($bk['catatan']) ?></div>
                <?php endif; ?>
              </td>
              <td>
                <div class="fw-semibold"><?= esc(booking_area_label($bk['area_tempat'])) ?></div>
                <div class="text-muted fo-mono" style="font-size:0.75rem;"><?= (int) $bk['jumlah_tamu'] ?> orang</div>
              </td>
              <td>
                <div class="fo-mono fw-semibold text-dark"><?= format_rupiah($bk['dp_nominal'] ?? 0) ?></div>
                <div class="text-muted" style="font-size:0.74rem;">
                  <?= esc(! empty($bk['payment_type']) ? midtrans_channel_label($bk['payment_type']) : payment_method_label((string) ($bk['metode_dp'] ?? 'qris'))) ?>
                </div>
                <div class="mt-1"><?= payment_status_badge((string) ($bk['status_dp'] ?? 'belum_bayar')) ?></div>
                <?php if (! empty($bk['midtrans_order_id'])): ?>
                  <div class="text-muted fo-mono mt-1" style="font-size:0.68rem;">Ref: <?= esc($bk['midtrans_order_id']) ?></div>
                <?php endif; ?>
              </td>
              <td>
                <?= booking_status_badge($bk['status_booking']) ?>
                <?php if (! empty($bk['nomor_meja'])): ?>
                  <div class="small fw-semibold text-brand mt-1"><?= esc($bk['nomor_meja']) ?></div>
                <?php endif; ?>
              </td>
              <td>
                <form action="<?= site_url('admin/reservations/' . $bk['id'] . '/status') ?>" method="post" class="d-flex flex-wrap gap-1 align-items-center">
                  <?= csrf_field() ?>
                  <input type="text" name="nomor_meja" class="form-control form-control-sm" style="width:92px;" value="<?= esc((string) $bk['nomor_meja']) ?>" placeholder="Meja 05" aria-label="Nomor meja">
                  <select name="status_dp" class="form-select form-select-sm" style="width:118px;" aria-label="Status DP">
                    <option value="belum_bayar" <?= ($bk['status_dp'] ?? 'belum_bayar') === 'belum_bayar' ? 'selected' : '' ?>>DP Belum</option>
                    <option value="lunas" <?= ($bk['status_dp'] ?? 'belum_bayar') === 'lunas' ? 'selected' : '' ?>>DP Lunas</option>
                  </select>
                  <select name="status_booking" class="form-select form-select-sm" style="width:124px;" aria-label="Status booking">
                    <option value="menunggu" <?= $bk['status_booking'] === 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                    <option value="dikonfirmasi" <?= $bk['status_booking'] === 'dikonfirmasi' ? 'selected' : '' ?>>Dikonfirmasi</option>
                    <option value="selesai" <?= $bk['status_booking'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                    <option value="dibatalkan" <?= $bk['status_booking'] === 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                  </select>
                  <button type="submit" class="btn btn-sm btn-outline-brand">Simpan</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
