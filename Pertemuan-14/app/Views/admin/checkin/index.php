<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div style="margin-bottom:20px;">
    <h1 style="margin:0; font-size:1.45rem;">Validasi &amp; Check-In E-Ticket (Gerbang Venue)</h1>
    <p style="margin:4px 0 0; color:var(--text-muted); font-size:0.88rem;">Pindai QR Code (scanner USB/Bluetooth) atau ketik kode E-Ticket untuk validasi cepat dan mencegah penggunaan tiket ganda.</p>
</div>

<div class="grid-2" style="align-items:start;">
    <!-- Panel Pencarian & Validasi -->
    <div class="card card-body">
        <h3 style="margin:0 0 12px; font-size:1.08rem;">Cek Keaslian Kode E-Ticket</h3>
        <form action="<?= base_url('/admin/validasi/cek') ?>" method="post" style="display:flex; gap:10px; margin-bottom:14px;">
            <?= csrf_field() ?>
            <input type="text" name="ticket_code" class="form-control" value="<?= esc($searchCode ?? '') ?>"
                   placeholder="Masukkan kode E-Ticket, mis: ETK-NH26-A104F9"
                   style="font-family:monospace; font-weight:700; text-transform:uppercase;" required autofocus>
            <button type="submit" class="btn btn-primary">Cek Tiket</button>
        </form>
        <div style="font-size:0.8rem; color:var(--text-muted); margin-bottom:18px;">
            Contoh kode uji: <a href="<?= base_url('/admin/validasi?code=ETK-NH26-A104F9') ?>" style="color:var(--accent); font-weight:700;">ETK-NH26-A104F9</a> (Valid) •
            <a href="<?= base_url('/admin/validasi?code=ETK-SN27-C912D4') ?>" style="color:var(--accent); font-weight:700;">ETK-SN27-C912D4</a> (Sudah Check-In)
        </div>

        <?php if ($searched): ?>
            <?php if (! $ticket): ?>
                <div class="alert alert-danger" style="margin-bottom:0;">
                    <strong>TIKET TIDAK DITEMUKAN!</strong><br>
                    Kode <code><?= esc($searchCode) ?></code> tidak terdaftar di sistem TIKETIN.
                </div>
            <?php else: ?>
                <?php
                $isValid = ($ticket['status'] === 'valid' && $ticket['order_status'] === 'paid');
                $isUsed  = ($ticket['status'] === 'used');
                ?>
                <div style="border:2px solid <?= $isValid ? 'var(--success)' : ($isUsed ? 'var(--warning)' : 'var(--danger)') ?>; border-radius:14px; padding:18px; background:<?= $isValid ? '#f0fdf4' : ($isUsed ? '#fffbeb' : '#fef2f2') ?>;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                        <code style="font-size:1.05rem; font-weight:800;"><?= esc($ticket['ticket_code']) ?></code>
                        <?php if ($isValid): ?>
                            <span class="badge badge-success">✓ VALID • SIAP CHECK-IN</span>
                        <?php elseif ($isUsed): ?>
                            <span class="badge badge-warning">! SUDAH DIGUNAKAN</span>
                        <?php else: ?>
                            <span class="badge badge-danger">✕ TIDAK VALID</span>
                        <?php endif; ?>
                    </div>

                    <div style="font-size:0.9rem; display:flex; flex-direction:column; gap:5px; margin-bottom:16px;">
                        <div><strong>Acara:</strong> <?= esc($ticket['event_title']) ?></div>
                        <div><strong>Kategori Tiket:</strong> <span style="color:var(--accent); font-weight:700;"><?= esc($ticket['ticket_type_name']) ?></span></div>
                        <div><strong>Pemegang Tiket:</strong> <?= esc($ticket['holder_name']) ?> (<?= esc($ticket['holder_email']) ?>)</div>
                        <div><strong>Gate Masuk:</strong> <?= esc($ticket['gate_info'] ?: 'Gate Utama') ?></div>
                        <div><strong>Jadwal:</strong> <?= esc(format_tanggal_id($ticket['event_date'])) ?>, <?= esc($ticket['start_time']) ?> WIB</div>
                        <?php if ($isUsed): ?>
                            <div style="color:var(--warning); font-weight:700;">Waktu Check-In: <?= esc(format_tanggal_id($ticket['checked_in_at'], true)) ?></div>
                        <?php endif; ?>
                    </div>

                    <?php if ($isValid): ?>
                        <form action="<?= base_url('/admin/validasi/checkin') ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="ticket_code" value="<?= esc($ticket['ticket_code']) ?>">
                            <button type="submit" class="btn btn-success btn-lg btn-block">✓ Konfirmasi Check-In Pengunjung Sekarang</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <!-- Riwayat Check-In Terbaru -->
    <div class="card card-body">
        <h3 style="margin:0 0 14px; font-size:1.08rem;">Riwayat Check-In Terbaru</h3>
        <?php if (empty($recentCheckins)): ?>
            <p style="color:var(--text-muted); font-size:0.9rem;">Belum ada tiket yang di-check-in.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode &amp; Pemegang</th>
                            <th>Konser &amp; Kategori</th>
                            <th>Waktu Check-In</th>
                        </tr>
                    </thead>
                    <tbody>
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
                                <td style="font-size:0.82rem;">
                                    <?= esc(format_tanggal_id($rc['checked_in_at'], true)) ?>
                                    <div style="font-size:0.75rem; color:var(--text-muted);">Oleh: <?= esc($rc['verifier_name'] ?? 'Admin') ?></div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
