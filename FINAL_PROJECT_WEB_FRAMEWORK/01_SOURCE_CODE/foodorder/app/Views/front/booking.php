<?= $this->extend('layouts/front') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
  <div>
    <h1 class="h2 fw-bold mb-1">Booking Tempat ManganRek</h1>
    <p class="text-muted small mb-0">Amankan meja favoritmu di ManganRek dengan DP yang disepakati, langsung dipotong dari total tagihan saat datang.</p>
  </div>
  <a href="<?= site_url('/') ?>" class="btn btn-ghost">
    <i class="ti ti-tools-kitchen-2"></i><span>Lihat Menu</span>
  </a>
</div>

<div class="row g-4">
  <!-- Form Reservasi -->
  <div class="col-lg-7">
    <div class="fo-surface p-4">
      <h2 class="h5 fw-bold mb-3">Formulir Reservasi Meja</h2>
      <form action="<?= site_url('booking') ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
          <div class="form-label">Pilih Area Tempat Duduk <span class="text-danger">*</span></div>
          <?php $selArea = old('area_tempat', 'indoor'); ?>
          <div class="row g-2">
            <?php foreach ($areas as $key => $info): ?>
              <div class="col-md-4">
                <input type="radio" class="btn-check booking-area-radio" name="area_tempat" id="area_<?= $key ?>" value="<?= $key ?>" data-min-dp="<?= (int) $info['min_dp'] ?>" <?= $selArea === $key ? 'checked' : '' ?>>
                <label class="btn btn-outline-secondary w-100 py-3 d-block text-start" for="area_<?= $key ?>" style="white-space:normal;">
                  <div class="fw-bold small"><?= esc($info['label']) ?></div>
                  <div class="text-muted fw-normal" style="font-size:0.75rem;"><?= esc($info['capacity']) ?></div>
                  <div class="text-brand fw-semibold fo-mono mt-1" style="font-size:0.74rem;">Min DP <?= format_rupiah($info['min_dp']) ?></div>
                </label>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <label for="tanggal_booking" class="form-label">Tanggal <span class="text-danger">*</span></label>
            <input type="date" name="tanggal_booking" id="tanggal_booking" class="form-control fo-mono" min="<?= esc($minDate) ?>" value="<?= old('tanggal_booking', $minDate) ?>" required>
          </div>
          <div class="col-md-4">
            <label for="jam_booking" class="form-label">Jam Kedatangan <span class="text-danger">*</span></label>
            <select name="jam_booking" id="jam_booking" class="form-select fo-mono" required>
              <?php $selTime = old('jam_booking', '19:00'); ?>
              <?php foreach ($timeSlots as $slot): ?>
                <option value="<?= $slot ?>" <?= $selTime === $slot ? 'selected' : '' ?>><?= $slot ?> WIB</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label for="jumlah_tamu" class="form-label">Jumlah Tamu <span class="text-danger">*</span></label>
            <input type="number" name="jumlah_tamu" id="jumlah_tamu" class="form-control fo-mono" min="1" max="20" value="<?= old('jumlah_tamu', 2) ?>" required>
          </div>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label for="nama_pemesan" class="form-label">Nama Pemesan <span class="text-danger">*</span></label>
            <input type="text" name="nama_pemesan" id="nama_pemesan" class="form-control" value="<?= old('nama_pemesan', $user['nama'] ?? '') ?>" placeholder="Nama lengkap" required>
          </div>
          <div class="col-md-6">
            <label for="no_hp" class="form-label">No. HP / WhatsApp <span class="text-danger">*</span></label>
            <input type="text" name="no_hp" id="no_hp" class="form-control fo-mono" value="<?= old('no_hp', $user['no_hp'] ?? '') ?>" placeholder="0812xxxxxxxx" required>
          </div>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email Konfirmasi (Opsional)</label>
          <input type="email" name="email" id="email" class="form-control" value="<?= old('email', $user['email'] ?? '') ?>" placeholder="nama@email.com">
        </div>

        <div class="p-3 rounded border bg-light mb-3">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="fw-bold small"><i class="ti ti-wallet text-brand me-1"></i>Kesepakatan DP Booking</span>
            <span class="small text-muted">Dipulihkan ke tagihan makan</span>
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <label for="dp_nominal" class="form-label">Nominal DP Disepakati (Rp) <span class="text-danger">*</span></label>
              <input type="number" name="dp_nominal" id="dp_nominal" class="form-control fo-mono" min="25000" step="5000" value="<?= old('dp_nominal', $areas[$selArea]['min_dp'] ?? 50000) ?>" required>
              <div id="dpMinHint" class="form-text fo-mono">Minimal DP area terpilih: <?= format_rupiah($areas[$selArea]['min_dp'] ?? 50000) ?></div>
            </div>
            <div class="col-md-6">
              <label for="metode_dp" class="form-label">Metode Pembayaran DP <span class="text-danger">*</span></label>
              <?php $selMetodeDp = old('metode_dp', 'qris'); ?>
              <select name="metode_dp" id="metode_dp" class="form-select" required>
                <option value="qris" <?= $selMetodeDp === 'qris' ? 'selected' : '' ?>>QRIS ManganRek</option>
                <option value="transfer" <?= $selMetodeDp === 'transfer' ? 'selected' : '' ?>>Transfer Bank (BCA / Mandiri)</option>
                <option value="ewallet" <?= $selMetodeDp === 'ewallet' ? 'selected' : '' ?>>E-Wallet (GoPay / OVO / DANA)</option>
              </select>
            </div>
          </div>
        </div>

        <div class="mb-4">
          <label for="catatan" class="form-label">Catatan Khusus (Opsional)</label>
          <textarea name="catatan" id="catatan" rows="2" class="form-control" placeholder="Contoh: Kursi bayi, dekorasi ulang tahun, dekat jendela..."><?= old('catatan') ?></textarea>
        </div>

        <button type="submit" class="btn btn-brand px-4">
          <i class="ti ti-calendar-check"></i><span>Konfirmasi Booking Tempat</span>
        </button>
      </form>
    </div>
  </div>

  <!-- Info Area & Riwayat Booking Customer -->
  <div class="col-lg-5">
    <div class="fo-surface p-4 mb-4">
      <h2 class="h6 fw-bold mb-3">Pilihan Area Restoran</h2>
      <div class="d-flex flex-column gap-3">
        <?php foreach ($areas as $key => $info): ?>
          <div class="p-3 rounded border bg-light">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <strong class="small"><?= esc($info['label']) ?></strong>
              <span class="fo-badge fo-badge-neutral fo-mono">Min DP <?= format_rupiah($info['min_dp']) ?></span>
            </div>
            <div class="small text-muted"><?= esc($info['desc']) ?> (<?= esc($info['capacity']) ?>).</div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="small text-muted mt-3">
        Jam reservasi: <span class="fo-mono fw-semibold text-dark">10:00 - 21:00 WIB</span>. DP yang dibayarkan menjadi deposit tagihan di kasir ManganRek.
      </div>
    </div>

    <div class="fo-surface p-4">
      <h2 class="h6 fw-bold mb-3">Riwayat Booking Saya</h2>
      <?php if (! session()->get('isLoggedIn')): ?>
        <p class="small text-muted mb-3">Masuk dengan akun Customer Anda untuk memantau status reservasi dan nomor meja secara otomatis.</p>
        <a href="<?= site_url('login') ?>" class="btn btn-sm btn-outline-brand">Masuk Akun</a>
      <?php elseif (empty($myBookings)): ?>
        <p class="small text-muted mb-0">Anda belum memiliki riwayat booking tempat. Isi formulir di samping untuk membuat reservasi.</p>
      <?php else: ?>
        <div class="d-flex flex-column gap-3">
          <?php foreach ($myBookings as $bk): ?>
            <div class="p-3 rounded border bg-light">
              <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                <div>
                  <div class="fo-mono fw-bold small"><?= esc($bk['kode_booking']) ?></div>
                  <div class="small text-muted fo-mono">
                    <?= date('d M Y', strtotime((string) $bk['tanggal_booking'])) ?>, <?= esc($bk['jam_booking']) ?> WIB
                  </div>
                </div>
                <?= booking_status_badge($bk['status_booking']) ?>
              </div>

              <div class="small text-muted mb-1">
                <span><?= esc(booking_area_label($bk['area_tempat'])) ?></span> |
                <span class="fo-mono"><?= (int) $bk['jumlah_tamu'] ?> tamu</span>
                <?php if (! empty($bk['nomor_meja'])): ?>
                  | <strong class="text-brand"><?= esc($bk['nomor_meja']) ?></strong>
                <?php endif; ?>
              </div>

              <div class="d-flex flex-wrap align-items-center gap-2 small mb-2">
                <span class="text-muted">DP: <strong class="fo-mono text-dark"><?= format_rupiah($bk['dp_nominal'] ?? 0) ?></strong> (<?= esc(payment_method_label((string) ($bk['metode_dp'] ?? 'qris'))) ?>)</span>
                <?= payment_status_badge((string) ($bk['status_dp'] ?? 'belum_bayar')) ?>
              </div>

              <?php if ($bk['status_booking'] === 'menunggu'): ?>
                <form action="<?= site_url('booking/' . $bk['id'] . '/cancel') ?>" method="post" data-confirm="Batalkan reservasi ini?">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-outline-danger">Batalkan Booking</button>
                </form>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
