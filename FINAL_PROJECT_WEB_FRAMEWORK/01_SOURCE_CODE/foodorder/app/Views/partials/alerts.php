<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success fo-alert alert-dismissible fade show d-flex align-items-center gap-2" role="status" aria-live="polite" aria-atomic="true">
    <i class="ti ti-circle-check fs-5"></i>
    <div class="flex-grow-1"><?= esc(session()->getFlashdata('success')) ?></div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
  </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger fo-alert alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
    <i class="ti ti-alert-triangle fs-5"></i>
    <div class="flex-grow-1"><?= esc(session()->getFlashdata('error')) ?></div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup peringatan"></button>
  </div>
<?php endif; ?>

<?php $errors = session()->getFlashdata('errors'); ?>
<?php if (is_array($errors) && ! empty($errors)): ?>
  <div class="alert alert-danger fo-alert alert-dismissible fade show" role="alert">
    <div class="fw-semibold mb-1 d-flex align-items-center gap-2">
      <i class="ti ti-alert-circle fs-5"></i>
      <span>Mohon periksa kembali isian formulir berikut:</span>
    </div>
    <ul class="mb-0 ps-4 small">
      <?php foreach ($errors as $err): ?>
        <li><?= esc($err) ?></li>
      <?php endforeach; ?>
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup daftar kesalahan"></button>
  </div>
<?php endif; ?>
