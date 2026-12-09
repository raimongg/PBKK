<?= $this->extend('layouts/officer') ?>

<?= $this->section('content') ?>
<?php
$officerStep = 7;
if ($justChecked) {
    $officerStep = 10;
} elseif ($checks !== null) {
    $officerStep = $checks['can_checkin'] ? 9 : 8;
}
?>

<!-- Stepper Validasi Lokasi (Langkah 7-10 Sesuai Diagram) -->
<div class="stepper" style="grid-template-columns: repeat(4, 1fr);">
    <div class="step-item <?= $officerStep > 7 ? 'done' : 'active' ?>"><span class="step-num">7</span><span>Scan QR Code</span></div>
    <div class="step-item <?= $officerStep > 8 ? 'done' : ($officerStep === 8 ? 'active' : '') ?>"><span class="step-num">8</span><span>Validasi Sistem (3 Cek)</span></div>
    <div class="step-item <?= $officerStep > 9 ? 'done' : ($officerStep === 9 ? 'active' : '') ?>"><span class="step-num">9</span><span>Check-In (Used)</span></div>
    <div class="step-item <?= $officerStep === 10 ? 'active' : '' ?>"><span class="step-num">10</span><span>Akses Event Diberikan</span></div>
</div>

<div class="grid-2" style="align-items:start;">
    <!-- Kiri: Scan QR Code + Validasi 3-Cek -->
    <div class="card card-body">
        <h2 style="margin:0 0 6px; font-size:1.25rem;">Langkah 7 | Scan QR Code E-Ticket</h2>
        <p style="margin:0 0 14px; font-size:0.86rem; color:var(--text-muted);">Gunakan barcode/QR scanner, kamera perangkat, atau ketik kode E-Ticket untuk memeriksa keaslian tiket.</p>

        <form action="<?= base_url('/officer/cek') ?>" method="post" id="scanForm" style="display:flex; gap:8px; margin-bottom:12px;">
            <?= csrf_field() ?>
            <input type="text" name="ticket_code" id="ticketCodeInput" class="form-control"
                   value="<?= esc($searchCode) ?>"
                   placeholder="Scan atau ketik kode: ETK-NH26-A104F9"
                   style="font-family:monospace; font-weight:800; text-transform:uppercase;" required autofocus>
            <button type="submit" class="btn btn-primary">Validasi</button>
        </form>

        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:16px;">
            <div style="font-size:0.78rem; color:var(--text-muted);">
                Uji cepat:
                <a href="<?= base_url('/officer?code=ETK-NH26-A104F9') ?>" style="color:var(--accent); font-weight:700;">ETK-NH26-A104F9 (Valid)</a> •
                <a href="<?= base_url('/officer?code=ETK-SN27-C912D4') ?>" style="color:var(--warning); font-weight:700;">ETK-SN27-C912D4 (Used)</a>
            </div>
            <button type="button" id="btnCamera" onclick="toggleCameraScanner()" class="btn btn-soft btn-sm">Aktifkan Kamera QR</button>
        </div>

        <div id="cameraBox" style="display:none; margin-bottom:16px; border:1px solid var(--border); border-radius:12px; overflow:hidden; background:#0f172a; text-align:center; padding:10px;">
            <video id="qrVideo" style="width:100%; max-height:240px; border-radius:8px;" playsinline></video>
            <div id="camStatus" style="color:#cbd5e1; font-size:0.8rem; margin-top:6px;">Arahkan kamera ke QR Code E-Ticket...</div>
        </div>

        <!-- Langkah 8: Validasi Sistem (3 Indikator Eksplisit) -->
        <?php if ($checks !== null): ?>
            <hr style="border:none; border-top:1px solid var(--border); margin:16px 0;">
            <h3 style="margin:0 0 6px; font-size:1.05rem;">Langkah 8 | Hasil Validasi Sistem</h3>

            <div class="check-list-3">
                <div class="check-box <?= $checks['valid_ticket'] ? 'pass' : 'fail' ?>">
                    <?= $checks['valid_ticket'] ? '✓ Tiket Valid' : '✕ Tiket Tidak Valid' ?>
                </div>
                <div class="check-box <?= $checks['is_paid'] ? 'pass' : 'fail' ?>">
                    <?= $checks['is_paid'] ? '✓ Sudah Dibayar' : '✕ Belum Dibayar' ?>
                </div>
                <div class="check-box <?= $checks['not_used'] ? 'pass' : ($justChecked ? 'pass' : 'fail') ?>">
                    <?php if ($justChecked): ?>
                        ✓ Baru Di-Check-In
                    <?php else: ?>
                        <?= $checks['not_used'] ? '✓ Belum Digunakan' : '✕ Sudah Digunakan' ?>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (! $ticket): ?>
                <div class="alert alert-danger" style="margin-bottom:0;">
                    Kode <code><?= esc($searchCode) ?></code> tidak ditemukan di database TIKETIN.
                </div>
            <?php else: ?>
                <div style="background:#f8fafc; border:1px solid var(--border); border-radius:12px; padding:14px; font-size:0.88rem; margin-bottom:16px;">
                    <div><strong>Kode E-Ticket:</strong> <code><?= esc($ticket['ticket_code']) ?></code></div>
                    <div><strong>Event Konser:</strong> <?= esc($ticket['event_title']) ?></div>
                    <div><strong>Kategori &amp; Gate:</strong> <span style="color:var(--accent); font-weight:700;"><?= esc($ticket['ticket_type_name']) ?></span> • <?= esc($ticket['gate_info'] ?: 'Gate Utama') ?></div>
                    <div><strong>Pemegang Tiket:</strong> <?= esc($ticket['holder_name']) ?> (<?= esc($ticket['holder_email']) ?>)</div>
                    <div><strong>Status Saat Ini:</strong> <span class="badge <?= $ticket['status'] === 'valid' ? 'badge-success' : ($ticket['status'] === 'used' ? 'badge-warning' : 'badge-danger') ?>"><?= esc(strtoupper($ticket['status'])) ?></span></div>
                    <?php if ($ticket['status'] === 'used' && ! empty($ticket['checked_in_at'])): ?>
                        <div style="margin-top:4px; color:var(--success); font-weight:600;">Waktu Check-In: <?= esc(format_tanggal_id($ticket['checked_in_at'], true)) ?></div>
                    <?php endif; ?>
                </div>

                <?php if ($checks['can_checkin']): ?>
                    <!-- Langkah 9: Check-In -->
                    <form action="<?= base_url('/officer/checkin') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="ticket_code" value="<?= esc($ticket['ticket_code']) ?>">
                        <button type="submit" class="btn btn-success btn-lg btn-block">
                            ✓ Konfirmasi Check-In (Ubah Status → USED &amp; Beri Akses Event)
                        </button>
                    </form>
                <?php elseif ($justChecked): ?>
                    <div class="alert alert-success" style="margin-bottom:0; text-align:center;">
                        <strong style="font-size:1.05rem;">✓ LANGKAH 10 | AKSES EVENT DIBERIKAN</strong><br>
                        Peserta <strong><?= esc($ticket['holder_name']) ?></strong> dipersilakan memasuki area <strong><?= esc($ticket['gate_info'] ?: 'Venue') ?></strong>.
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <!-- Kanan: Log Check-In Terbaru -->
    <div class="card card-body">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
            <h3 style="margin:0; font-size:1.08rem;">Riwayat Check-In Lapangan</h3>
            <a href="<?= base_url('/officer/rekap') ?>" class="btn btn-soft btn-sm">Lihat Rekap Kehadiran →</a>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode &amp; Peserta</th>
                        <th>Event &amp; Kategori</th>
                        <th>Waktu Masuk</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentCheckins)): ?>
                        <tr><td colspan="3" style="text-align:center; color:var(--text-muted);">Belum ada peserta yang check-in.</td></tr>
                    <?php else: ?>
                        <?php foreach ($recentCheckins as $rc): ?>
                            <tr>
                                <td>
                                    <code><strong><?= esc($rc['ticket_code']) ?></strong></code>
                                    <div style="font-size:0.8rem; color:var(--text-muted);"><?= esc($rc['holder_name']) ?></div>
                                </td>
                                <td>
                                    <strong><?= esc($rc['event_title']) ?></strong>
                                    <div style="font-size:0.78rem; color:var(--text-muted);"><?= esc($rc['ticket_type_name']) ?></div>
                                </td>
                                <td style="font-size:0.82rem;"><?= esc(format_tanggal_id($rc['checked_in_at'], true)) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let camStream = null;
let scanLoop = null;

async function toggleCameraScanner() {
    const box = document.getElementById('cameraBox');
    const video = document.getElementById('qrVideo');
    const status = document.getElementById('camStatus');
    const btn = document.getElementById('btnCamera');

    if (camStream) {
        camStream.getTracks().forEach(t => t.stop());
        camStream = null;
        if (scanLoop) clearInterval(scanLoop);
        box.style.display = 'none';
        btn.textContent = 'Aktifkan Kamera QR';
        return;
    }

    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        alert('Browser tidak mendukung akses kamera. Silakan gunakan scanner USB atau input manual.');
        return;
    }

    try {
        camStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
        video.srcObject = camStream;
        await video.play();
        box.style.display = 'block';
        btn.textContent = 'Matikan Kamera';

        if ('BarcodeDetector' in window) {
            const detector = new BarcodeDetector({ formats: ['qr_code'] });
            scanLoop = setInterval(async () => {
                try {
                    const codes = await detector.detect(video);
                    if (codes.length > 0 && codes[0].rawValue) {
                        document.getElementById('ticketCodeInput').value = codes[0].rawValue.trim();
                        toggleCameraScanner();
                        document.getElementById('scanForm').submit();
                    }
                } catch (e) {}
            }, 450);
        } else {
            status.textContent = 'Kamera aktif (browser ini belum mendukung BarcodeDetector otomatis | gunakan scanner USB atau ketik kode).';
        }
    } catch (err) {
        alert('Izin kamera ditolak atau tidak tersedia.');
    }
}
</script>
<?= $this->endSection() ?>
