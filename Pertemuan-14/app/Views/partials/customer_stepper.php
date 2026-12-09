<?php
$currentStep = (int) ($step ?? 1);
$steps = [
    1 => 'Cari Event',
    2 => 'Pilih Tiket',
    3 => 'Isi Data & Checkout',
    4 => 'Pembayaran',
    5 => 'Verifikasi & E-Ticket',
    6 => 'Tiket Siap Digunakan',
];
?>
<div class="stepper no-print" aria-label="Alur Pemesanan Tiket Customer">
    <?php foreach ($steps as $num => $label): ?>
        <?php
        $cls = $num < $currentStep ? 'done' : ($num === $currentStep ? 'active' : '');
        ?>
        <div class="step-item <?= $cls ?>">
            <span class="step-num"><?= $num < $currentStep ? '✓' : $num ?></span>
            <span><?= esc($label) ?></span>
        </div>
    <?php endforeach; ?>
</div>
