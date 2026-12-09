<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="section" style="padding-top:26px;">
    <div class="container eticket-wrapper">
        <?= view('partials/customer_stepper', ['step' => 6]) ?>

        <div class="no-print" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
            <a href="<?= base_url('/pesanan/' . $eticket['order_id']) ?>" class="btn btn-outline btn-sm">← Kembali ke Detail Pesanan</a>
            <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">Cetak / Simpan PDF E-Ticket</button>
        </div>

        <div class="eticket-card">
            <div class="eticket-left">
                <div class="eticket-header">
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; margin-bottom:10px;">
                        <span style="font-weight:800; letter-spacing:0.06em; font-size:0.88rem; color:#fde047;">TIKETIN OFFICIAL E-TICKET</span>
                        <?php if ($eticket['status'] === 'valid'): ?>
                            <span class="badge" style="background:#10b981; color:#fff;">VALID • SIAP DIGUNAKAN</span>
                        <?php elseif ($eticket['status'] === 'used'): ?>
                            <span class="badge" style="background:#64748b; color:#fff;">USED • SUDAH CHECK-IN</span>
                        <?php else: ?>
                            <span class="badge" style="background:#ef4444; color:#fff;">NONAKTIF / REVOKED</span>
                        <?php endif; ?>
                    </div>
                    <h1 style="margin:0 0 6px; font-size:1.45rem; line-height:1.25;"><?= esc($eticket['event_title']) ?></h1>
                    <div style="font-size:0.86rem; color:#e2e8f0;"><?= esc($eticket['performers']) ?></div>
                </div>

                <div class="grid-2" style="gap:16px; margin-bottom:20px;">
                    <div>
                        <div style="font-size:0.73rem; text-transform:uppercase; color:var(--text-muted); font-weight:700;">Tanggal &amp; Jam</div>
                        <div style="font-weight:700; margin-top:2px;"><?= esc(format_tanggal_id($eticket['event_date'])) ?></div>
                        <div style="font-size:0.84rem; color:var(--text-muted);"><?= esc($eticket['start_time']) ?> – <?= esc($eticket['end_time']) ?> WIB</div>
                    </div>
                    <div>
                        <div style="font-size:0.73rem; text-transform:uppercase; color:var(--text-muted); font-weight:700;">Lokasi Venue</div>
                        <div style="font-weight:700; margin-top:2px;"><?= esc($eticket['venue_name']) ?></div>
                        <div style="font-size:0.84rem; color:var(--text-muted);"><?= esc($eticket['city']) ?></div>
                    </div>
                    <div>
                        <div style="font-size:0.73rem; text-transform:uppercase; color:var(--text-muted); font-weight:700;">Kategori Tiket</div>
                        <div style="font-weight:800; color:var(--accent); margin-top:2px;"><?= esc($eticket['ticket_type_name']) ?></div>
                    </div>
                    <div>
                        <div style="font-size:0.73rem; text-transform:uppercase; color:var(--text-muted); font-weight:700;">Gerbang Masuk (Gate)</div>
                        <div style="font-weight:700; margin-top:2px;"><?= esc($eticket['gate_info'] ?: 'Gate Utama') ?></div>
                    </div>
                    <div>
                        <div style="font-size:0.73rem; text-transform:uppercase; color:var(--text-muted); font-weight:700;">Nama Pemegang Tiket</div>
                        <div style="font-weight:700; margin-top:2px;"><?= esc($eticket['holder_name']) ?></div>
                        <div style="font-size:0.8rem; color:var(--text-muted);"><?= esc($eticket['holder_email']) ?></div>
                    </div>
                    <div>
                        <div style="font-size:0.73rem; text-transform:uppercase; color:var(--text-muted); font-weight:700;">Kode Pesanan</div>
                        <div style="font-weight:700; margin-top:2px;"><?= esc($eticket['order_code']) ?></div>
                        <div style="font-size:0.8rem; color:var(--text-muted);"><?= esc(format_rupiah($eticket['ticket_price'] ?? 0)) ?></div>
                    </div>
                </div>

                <?php if ($eticket['status'] === 'used' && ! empty($eticket['checked_in_at'])): ?>
                    <div class="alert alert-info" style="margin-bottom:0; font-size:0.84rem;">
                        Tiket telah divalidasi oleh Ticket Officer &amp; check-in pada <strong><?= esc(format_tanggal_id($eticket['checked_in_at'], true)) ?></strong>.
                    </div>
                <?php else: ?>
                    <div style="font-size:0.8rem; color:var(--text-muted); border-top:1px solid var(--border); padding-top:12px;">
                        Tunjukkan QR Code kepada <strong>Ticket Officer</strong> di pintu masuk venue untuk validasi keaslian &amp; akses masuk event.
                    </div>
                <?php endif; ?>
            </div>

            <div class="eticket-right">
                <div style="font-size:0.74rem; text-transform:uppercase; letter-spacing:0.08em; font-weight:700; color:var(--text-muted); margin-bottom:10px;">
                    Scan QR Code di Lokasi
                </div>
                <div class="qr-box" id="qrContainer"></div>
                <div style="font-family:monospace; font-size:1.05rem; font-weight:800; letter-spacing:0.05em; color:var(--text-main);">
                    <?= esc($eticket['ticket_code']) ?>
                </div>
                <div style="font-size:0.76rem; color:var(--text-muted); margin-top:6px;">
                    TIKETIN Digital Pass
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/qrcode-svg.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.TiketinQR) {
        window.TiketinQR.render(document.getElementById('qrContainer'), <?= json_encode($eticket['ticket_code']) ?>, 184);
    }
});
</script>
<?= $this->endSection() ?>
