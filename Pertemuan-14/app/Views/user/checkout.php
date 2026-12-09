<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="section" style="padding-top:26px;">
    <div class="container">
        <?= view('partials/customer_stepper', ['step' => 3]) ?>

        <div style="margin-bottom:18px;">
            <a href="<?= base_url('/konser/' . $event['slug']) ?>" style="font-size:0.86rem; color:var(--accent); font-weight:600;">← Ubah Pilihan Tiket</a>
            <h1 style="margin:6px 0 0; font-size:1.6rem;">Checkout &amp; Konfirmasi Data Pemesan</h1>
            <p style="margin:4px 0 0; color:var(--text-muted); font-size:0.9rem;">Lengkapi data pemesan dan pilih metode pembayaran Payment Gateway sebelum menerbitkan tagihan.</p>
        </div>

        <form action="<?= base_url('/checkout') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="event_id" value="<?= esc($event['id']) ?>">
            <?php foreach ($selectedItems as $row): ?>
                <input type="hidden" name="qty[<?= (int) $row['ticket_type']['id'] ?>]" value="<?= (int) $row['quantity'] ?>">
            <?php endforeach; ?>

            <div class="detail-layout">
                <!-- Kiri: Data Pemesan & Pilihan Metode Pembayaran -->
                <div>
                    <div class="card card-body" style="margin-bottom:20px;">
                        <h3 style="margin:0 0 14px; font-size:1.1rem;">1. Data Pemesan (Untuk E-Ticket &amp; Email Notifikasi)</h3>
                        <div class="form-group">
                            <label>Nama Lengkap Pemesan *</label>
                            <input type="text" name="buyer_name" class="form-control"
                                   value="<?= esc(old('buyer_name', session()->get('user_name') ?? '')) ?>"
                                   placeholder="Contoh: Budi Santoso" required>
                        </div>
                        <div class="grid-2" style="gap:14px;">
                            <div class="form-group">
                                <label>Email Penerima E-Ticket *</label>
                                <input type="email" name="buyer_email" class="form-control"
                                       value="<?= esc(old('buyer_email', session()->get('user_email') ?? '')) ?>"
                                       placeholder="budi@email.com" required>
                            </div>
                            <div class="form-group">
                                <label>No. HP / WhatsApp *</label>
                                <input type="text" name="buyer_phone" class="form-control"
                                       value="<?= esc(old('buyer_phone', session()->get('user_phone') ?? '')) ?>"
                                       placeholder="0812-3456-7890" required>
                            </div>
                        </div>
                    </div>

                    <div class="card card-body">
                        <h3 style="margin:0 0 6px; font-size:1.1rem;">2. Pilih Metode Pembayaran (Payment Gateway)</h3>
                        <p style="margin:0 0 14px; font-size:0.84rem; color:var(--text-muted);">Mendukung Virtual Account, QRIS, E-Wallet (verifikasi otomatis via Webhook), dan Transfer Bank.</p>

                        <div class="pay-channel-grid">
                            <label class="pay-channel">
                                <input type="radio" name="payment_method" value="va_bca" checked>
                                <div>
                                    <strong style="display:block; font-size:0.92rem;">Virtual Account (BCA)</strong>
                                    <span style="font-size:0.78rem; color:var(--text-muted);">Verifikasi otomatis Payment Gateway</span>
                                </div>
                            </label>
                            <label class="pay-channel">
                                <input type="radio" name="payment_method" value="va_mandiri">
                                <div>
                                    <strong style="display:block; font-size:0.92rem;">Virtual Account (Mandiri)</strong>
                                    <span style="font-size:0.78rem; color:var(--text-muted);">Verifikasi otomatis Payment Gateway</span>
                                </div>
                            </label>
                            <label class="pay-channel">
                                <input type="radio" name="payment_method" value="qris">
                                <div>
                                    <strong style="display:block; font-size:0.92rem;">QRIS</strong>
                                    <span style="font-size:0.78rem; color:var(--text-muted);">Scan semua E-Wallet &amp; M-Banking</span>
                                </div>
                            </label>
                            <label class="pay-channel">
                                <input type="radio" name="payment_method" value="ewallet_gopay">
                                <div>
                                    <strong style="display:block; font-size:0.92rem;">E-Wallet (GoPay / OVO)</strong>
                                    <span style="font-size:0.78rem; color:var(--text-muted);">Pembayaran instan lewat dompet digital</span>
                                </div>
                            </label>
                            <label class="pay-channel" style="grid-column: 1 / -1;">
                                <input type="radio" name="payment_method" value="bank_transfer">
                                <div>
                                    <strong style="display:block; font-size:0.92rem;">Transfer Bank (Konfirmasi Bukti Transfer)</strong>
                                    <span style="font-size:0.78rem; color:var(--text-muted);">Upload bukti transfer untuk diverifikasi Admin TIKETIN</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Kanan: Ringkasan Pesanan & Total Pembayaran -->
                <div>
                    <div class="card card-body" style="position:sticky; top:88px;">
                        <h3 style="margin:0 0 12px; font-size:1.1rem;">Ringkasan Pesanan</h3>
                        <div style="display:flex; gap:12px; align-items:center; padding-bottom:14px; border-bottom:1px solid var(--border); margin-bottom:14px;">
                            <img src="<?= base_url($event['poster'] ?: 'assets/img/posters/concert-1.jpg') ?>"
                                 alt="" style="width:72px; height:48px; object-fit:cover; border-radius:8px;">
                            <div>
                                <strong style="display:block; font-size:0.95rem;"><?= esc($event['title']) ?></strong>
                                <span style="font-size:0.8rem; color:var(--text-muted);"><?= esc(format_tanggal_id($event['event_date'])) ?> • <?= esc($event['city']) ?></span>
                            </div>
                        </div>

                        <?php foreach ($selectedItems as $row): ?>
                            <div style="display:flex; justify-content:space-between; font-size:0.88rem; margin-bottom:8px;">
                                <span><?= esc($row['ticket_type']['name']) ?> × <strong><?= (int) $row['quantity'] ?></strong></span>
                                <strong><?= esc(format_rupiah($row['subtotal'])) ?></strong>
                            </div>
                        <?php endforeach; ?>

                        <div style="border-top:1px dashed var(--border); margin-top:12px; padding-top:12px;">
                            <div style="display:flex; justify-content:space-between; font-size:0.88rem; margin-bottom:6px;">
                                <span style="color:var(--text-muted);">Subtotal (<?= $totalQty ?> tiket)</span>
                                <span><?= esc(format_rupiah($subtotal)) ?></span>
                            </div>
                            <div style="display:flex; justify-content:space-between; font-size:0.88rem; margin-bottom:10px;">
                                <span style="color:var(--text-muted);">Biaya Layanan Sistem</span>
                                <span><?= esc(format_rupiah($serviceFee)) ?></span>
                            </div>
                            <div style="display:flex; justify-content:space-between; font-size:1.15rem; padding-top:10px; border-top:1px solid var(--border); margin-bottom:18px;">
                                <strong>Total Pembayaran</strong>
                                <strong style="color:var(--accent);"><?= esc(format_rupiah($totalAmount)) ?></strong>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg btn-block">
                            Lanjut Pembayaran (Langkah 4) →
                        </button>
                        <small style="display:block; text-align:center; color:var(--text-muted); margin-top:8px;">
                            Kuota tiket otomatis diamankan selama 24 jam setelah konfirmasi.
                        </small>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
<?= $this->endSection() ?>
