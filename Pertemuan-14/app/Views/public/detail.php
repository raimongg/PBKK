<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="section" style="padding-top:26px;">
    <div class="container">
        <?= view('partials/customer_stepper', ['step' => 2]) ?>

        <div style="margin-bottom:16px; font-size:0.84rem; font-family:var(--font-mono); color:var(--text-muted);">
            <a href="<?= base_url('/') ?>">Beranda</a> /
            <a href="<?= base_url('/konser') ?>">Jadwal Konser</a> /
            <strong style="color:var(--text-main);"><?= esc($event['title']) ?></strong>
        </div>

        <div class="detail-layout">
            <div>
                <div class="card" style="overflow:hidden; margin-bottom:22px;">
                    <img src="<?= base_url($event['poster'] ?: 'assets/img/posters/concert-1.jpg') ?>"
                         alt="<?= esc($event['title']) ?>"
                         style="width:100%; aspect-ratio:16/10; object-fit:cover; border-bottom:1px solid var(--border);">
                    <div class="card-body">
                        <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:12px;">
                            <span class="badge badge-primary"><?= esc($event['category_name'] ?? 'Konser dan Pertunjukan') ?></span>
                            <span class="badge badge-neutral"><?= esc($event['sub_type']) ?></span>
                        </div>
                        <h1 style="margin:0 0 10px; font-size:clamp(1.5rem, 2.6vw, 2.05rem); line-height:1.18;"><?= esc($event['title']) ?></h1>
                        <p style="margin:0 0 18px; color:var(--text-secondary); font-size:0.96rem;">
                            <strong>Penampil:</strong> <?= esc($event['performers']) ?>
                        </p>

                        <div class="grid-2" style="background:var(--bg-ground); border:1px solid var(--border); padding:16px; gap:14px; margin-bottom:22px;">
                            <div>
                                <div class="price-label">Tanggal &amp; Jam</div>
                                <div style="font-weight:700; margin-top:2px;"><?= esc(format_tanggal_id($event['event_date'])) ?></div>
                                <div style="font-size:0.84rem; font-family:var(--font-mono); color:var(--text-muted);"><?= esc($event['start_time']) ?> - <?= esc($event['end_time']) ?> WIB</div>
                            </div>
                            <div>
                                <div class="price-label">Lokasi Venue</div>
                                <div style="font-weight:700; margin-top:2px;"><?= esc($event['venue_name']) ?></div>
                                <div style="font-size:0.84rem; color:var(--text-muted);"><?= esc($event['address'] ?: $event['city']) ?></div>
                            </div>
                            <div>
                                <div class="price-label">Event Organizer</div>
                                <div style="font-weight:700; margin-top:2px;"><?= esc($event['promoter'] ?: 'TIKETIN Partner') ?></div>
                            </div>
                            <div>
                                <div class="price-label">Validasi Gerbang</div>
                                <div style="font-weight:700; margin-top:2px; color:var(--success);">E-Ticket QR Code (Scan Officer)</div>
                            </div>
                        </div>

                        <h3 style="margin:0 0 8px; font-size:1.1rem;">Tentang Pertunjukan</h3>
                        <p style="margin:0 0 20px; color:var(--text-secondary); max-width:65ch;"><?= nl2br(esc($event['description'])) ?></p>

                        <?php if (! empty($event['terms'])): ?>
                            <h3 style="margin:0 0 8px; font-size:1.1rem;">Syarat &amp; Ketentuan Venue</h3>
                            <div style="background:var(--bg-ground); border:1px solid var(--border); padding:14px 16px; font-size:0.88rem; color:var(--text-secondary);">
                                <?= nl2br(esc($event['terms'])) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div>
                <div class="card card-body" style="position:sticky; top:84px;">
                    <span class="badge badge-primary" style="margin-bottom:8px;">Langkah 2 dari 6</span>
                    <h2 style="margin:0 0 4px; font-size:1.3rem;">Pilih Kategori Tiket</h2>
                    <p style="margin:0 0 18px; font-size:0.86rem; color:var(--text-muted);">Tentukan kategori dan jumlah tiket, lalu lanjut ke halaman Checkout.</p>

                    <form action="<?= base_url('/checkout/review') ?>" method="post" id="pickTicketForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="event_id" value="<?= esc($event['id']) ?>">

                        <?php if (empty($ticketTypes)): ?>
                            <div class="alert alert-warning">Belum ada kategori tiket untuk acara ini.</div>
                        <?php else: ?>
                            <?php foreach ($ticketTypes as $tt): ?>
                                <?php
                                $remaining = max(0, (int) $tt['quota'] - (int) $tt['sold']);
                                $maxBuy    = min($remaining, (int) $tt['max_per_order']);
                                ?>
                                <div class="ticket-tier-item" data-tier-id="<?= esc($tt['id']) ?>">
                                    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:10px; margin-bottom:6px;">
                                        <div>
                                            <strong style="font-size:0.98rem;"><?= esc($tt['name']) ?></strong>
                                            <?php if (! empty($tt['gate_info'])): ?>
                                                <span class="badge badge-neutral" style="margin-left:6px;"><?= esc($tt['gate_info']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <span class="badge <?= $remaining === 0 ? 'badge-danger' : ($remaining <= 20 ? 'badge-warning' : 'badge-success') ?>">
                                            <?= $remaining === 0 ? 'Habis' : "Sisa {$remaining}" ?>
                                        </span>
                                    </div>
                                    <?php if (! empty($tt['description'])): ?>
                                        <p style="margin:0 0 12px; font-size:0.82rem; color:var(--text-muted);"><?= esc($tt['description']) ?></p>
                                    <?php endif; ?>

                                    <div style="display:flex; justify-content:space-between; align-items:center;">
                                        <div>
                                            <strong class="mono" style="font-size:1.05rem; color:var(--text-main);"><?= esc(format_rupiah($tt['price'])) ?></strong>
                                            <span style="font-size:0.75rem; color:var(--text-muted);">/ tiket</span>
                                        </div>
                                        <?php if ($remaining > 0): ?>
                                            <div class="qty-control">
                                                <button type="button" class="qty-btn" aria-label="Kurangi" onclick="changeQty(<?= (int) $tt['id'] ?>, -1, <?= $maxBuy ?>)">-</button>
                                                <input type="number"
                                                       name="qty[<?= (int) $tt['id'] ?>]"
                                                       id="qty-<?= (int) $tt['id'] ?>"
                                                       class="qty-input ticket-qty"
                                                       data-price="<?= (int) $tt['price'] ?>"
                                                       value="0" min="0" max="<?= $maxBuy ?>" readonly>
                                                <button type="button" class="qty-btn" aria-label="Tambah" onclick="changeQty(<?= (int) $tt['id'] ?>, 1, <?= $maxBuy ?>)">+</button>
                                            </div>
                                        <?php else: ?>
                                            <span class="mono" style="font-size:0.8rem; font-weight:700; color:var(--danger);">SOLD OUT</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <div style="background:var(--bg-ground); border:1px solid var(--border); padding:14px; margin:16px 0;">
                                <div style="display:flex; justify-content:space-between; font-size:0.88rem; margin-bottom:6px;">
                                    <span style="color:var(--text-muted);">Tiket Dipilih</span>
                                    <strong class="mono"><span id="sumQty">0</span> tiket</strong>
                                </div>
                                <div style="display:flex; justify-content:space-between; font-size:1.05rem; padding-top:8px; border-top:1px solid var(--border);">
                                    <strong>Estimasi Subtotal</strong>
                                    <strong class="mono" style="color:var(--accent);" id="sumSubtotal">Rp 0</strong>
                                </div>
                            </div>

                            <?php if (session()->get('isLoggedIn')): ?>
                                <button type="submit" id="btnNextCheckout" class="btn btn-accent btn-lg btn-block" disabled>
                                    Lanjut Checkout
                                </button>
                            <?php else: ?>
                                <a href="<?= base_url('/login') ?>" class="btn btn-primary btn-lg btn-block">
                                    Masuk untuk Memesan
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function formatRp(num) {
    return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
}
function recalcTotal() {
    let qtyTotal = 0;
    let subtotal = 0;
    document.querySelectorAll('.ticket-qty').forEach(inp => {
        const q = parseInt(inp.value, 10) || 0;
        const p = parseInt(inp.dataset.price, 10) || 0;
        qtyTotal += q;
        subtotal += q * p;
        const card = inp.closest('.ticket-tier-item');
        if (card) card.classList.toggle('selected', q > 0);
    });
    document.getElementById('sumQty').textContent = qtyTotal;
    document.getElementById('sumSubtotal').textContent = formatRp(subtotal);
    const btn = document.getElementById('btnNextCheckout');
    if (btn) btn.disabled = qtyTotal === 0;
}
function changeQty(id, delta, max) {
    const inp = document.getElementById('qty-' + id);
    if (!inp) return;
    let val = (parseInt(inp.value, 10) || 0) + delta;
    if (val < 0) val = 0;
    if (val > max) val = max;
    inp.value = val;
    recalcTotal();
}
</script>
<?= $this->endSection() ?>
