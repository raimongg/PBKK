<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- LAYOUT FAMILY 1: Asymmetric Split Hero (Unified Light Theme, Max 4 Text Elements, Fits Viewport) -->
<section class="hero">
    <div class="container hero-grid">
        <div data-reveal>
            <span class="eyebrow">Konser dan Pertunjukan</span>
            <h1>Pesan tiket konser<br>langsung <em>terverifikasi.</em></h1>
            <p class="hero-sub">
                Cek kuota kursi real-time, bayar lewat VA atau QRIS, dan masuk venue dengan E-Ticket QR Code.
            </p>

            <form action="<?= base_url('/konser') ?>" method="get" class="hero-search" aria-label="Pencarian Konser">
                <input type="text" name="q" placeholder="Cari konser, artis, atau venue">
                <select name="sub_type" aria-label="Jenis Pertunjukan">
                    <option value="">Semua Jenis</option>
                    <?php foreach ($subTypes as $st): ?>
                        <option value="<?= esc($st) ?>"><?= esc($st) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-accent">Cari Tiket</button>
            </form>
        </div>

        <?php if (! empty($featuredEvents[0])): $heroEv = $featuredEvents[0]; ?>
            <div class="hero-media-frame" data-reveal data-reveal-delay="80">
                <a href="<?= base_url('/konser/' . $heroEv['slug']) ?>" class="hero-photo-wrap">
                    <img src="<?= base_url($heroEv['poster'] ?: 'assets/img/posters/concert-1.jpg') ?>"
                         alt="<?= esc($heroEv['title']) ?>"
                         loading="eager">
                </a>
                <div class="hero-caption-bar">
                    <div>
                        <div class="hero-caption-meta"><?= esc(format_tanggal_id($heroEv['event_date'])) ?> / <?= esc($heroEv['city']) ?></div>
                        <strong style="font-family:var(--font-display); font-size:1.05rem;"><?= esc($heroEv['title']) ?></strong>
                    </div>
                    <a href="<?= base_url('/konser/' . $heroEv['slug']) ?>" class="btn btn-sm btn-primary">Pilih Tiket</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- LAYOUT FAMILY 2: Asymmetric 3-Cell Editorial Bento (Exact 3 featured concerts -> 3 cells, Zero Overlaid Pills) -->
<?php if (! empty($featuredEvents)): ?>
<section class="section">
    <div class="container">
        <div class="section-head" data-reveal>
            <h2>Sorotan Panggung Utama</h2>
            <p>Tiga konser dan pertunjukan pilihan dengan kuota tiket yang sedang dibuka.</p>
        </div>

        <div class="editorial-bento">
            <?php foreach (array_slice($featuredEvents, 0, 3) as $idx => $ev): ?>
                <?php
                $remaining = max(0, (int) $ev['total_quota'] - (int) $ev['total_sold']);
                $tileClass = $idx === 0 ? 'bento-tile bento-tile-lead' : ($idx === 2 ? 'bento-tile bento-tile-tinted' : 'bento-tile');
                ?>
                <article class="<?= $tileClass ?>" data-reveal data-reveal-delay="<?= $idx * 70 ?>">
                    <a href="<?= base_url('/konser/' . $ev['slug']) ?>" class="bento-photo">
                        <img src="<?= base_url($ev['poster'] ?: 'assets/img/posters/concert-1.jpg') ?>"
                             alt="<?= esc($ev['title']) ?>"
                             loading="lazy">
                    </a>
                    <div class="bento-body">
                        <div class="bento-meta-row">
                            <span><?= esc($ev['sub_type']) ?></span>
                            <span><?= esc(format_tanggal_id($ev['event_date'])) ?></span>
                        </div>
                        <h3><a href="<?= base_url('/konser/' . $ev['slug']) ?>"><?= esc($ev['title']) ?></a></h3>
                        <p style="margin:0 0 12px; font-size:0.9rem; color:var(--text-secondary);">
                            <?= esc($ev['performers']) ?>
                        </p>
                        <div style="font-size:0.84rem; color:var(--text-muted); margin-bottom:14px;">
                            <?= esc($ev['venue_name']) ?>, <?= esc($ev['city']) ?>
                        </div>
                        <div class="bento-foot">
                            <div>
                                <span class="price-label">Mulai dari</span>
                                <span class="price-value"><?= esc(format_rupiah($ev['min_price'])) ?></span>
                            </div>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <span class="badge <?= $remaining > 50 ? 'badge-success' : ($remaining > 0 ? 'badge-warning' : 'badge-danger') ?>">
                                    <?= $remaining > 0 ? "Sisa {$remaining}" : 'Habis' ?>
                                </span>
                                <a href="<?= base_url('/konser/' . $ev['slug']) ?>" class="btn btn-sm btn-outline">Pilih Tiket</a>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- LAYOUT FAMILY 3: Concert-Hall Tabular Program Schedule (Distinct from Bento & Card Grids) -->
<section class="section section-bordered">
    <div class="container">
        <div class="section-head" data-reveal>
            <h2>Jadwal Lengkap Pertunjukan</h2>
            <p>Saring jadwal berdasarkan format pertunjukan atau lanjutkan langsung ke pemilihan kategori tiket.</p>
        </div>

        <div class="chip-row" data-reveal>
            <a href="<?= base_url('/konser') ?>" class="chip active">Semua Format</a>
            <?php foreach ($subTypes as $st): ?>
                <a href="<?= base_url('/konser?sub_type=' . urlencode($st)) ?>" class="chip"><?= esc($st) ?></a>
            <?php endforeach; ?>
        </div>

        <div class="program-list" data-reveal>
            <?php foreach ($concerts as $ev): ?>
                <?php $remaining = max(0, (int) $ev['total_quota'] - (int) $ev['total_sold']); ?>
                <div class="program-row">
                    <a href="<?= base_url('/konser/' . $ev['slug']) ?>" class="program-thumb">
                        <img src="<?= base_url($ev['poster'] ?: 'assets/img/posters/concert-1.jpg') ?>" alt="<?= esc($ev['title']) ?>" loading="lazy">
                    </a>
                    <div class="program-date">
                        <?= esc(format_tanggal_id($ev['event_date'])) ?>
                        <span><?= esc($ev['start_time']) ?> WIB</span>
                    </div>
                    <div>
                        <strong style="display:block; font-family:var(--font-display); font-size:1.05rem;">
                            <a href="<?= base_url('/konser/' . $ev['slug']) ?>"><?= esc($ev['title']) ?></a>
                        </strong>
                        <span style="font-size:0.84rem; color:var(--text-muted);"><?= esc($ev['performers']) ?></span>
                    </div>
                    <div style="font-size:0.86rem; color:var(--text-secondary);">
                        <strong><?= esc($ev['venue_name']) ?></strong>
                        <div style="font-size:0.8rem; color:var(--text-muted);"><?= esc($ev['city']) ?> / <?= esc($ev['sub_type']) ?></div>
                    </div>
                    <div>
                        <span class="price-label">Mulai dari</span>
                        <span class="price-value"><?= esc(format_rupiah($ev['min_price'])) ?></span>
                        <div style="font-family:var(--font-mono); font-size:0.74rem; color:<?= $remaining > 0 ? 'var(--success)' : 'var(--danger)' ?>;">
                            <?= $remaining > 0 ? "Tersisa {$remaining} tiket" : 'Habis terjual' ?>
                        </div>
                    </div>
                    <div>
                        <a href="<?= base_url('/konser/' . $ev['slug']) ?>" class="btn btn-sm btn-primary">Pilih Tiket</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- LAYOUT FAMILY 4: 2-Column Editorial Architecture Strip (4-Role Ecosystem, Hairline Top Rules) -->
<section class="section section-bordered">
    <div class="container editorial-split">
        <div data-reveal>
            <h2 style="margin:0 0 12px; font-size:clamp(1.55rem, 2.5vw, 2.15rem); line-height:1.12;">
                Satu sistem dari pembuatan konser sampai scan gerbang venue.
            </h2>
            <p style="margin:0 0 22px; color:var(--text-secondary); max-width:44ch;">
                TIKETIN menghubungkan pembeli, promotor acara, pengelola sistem, dan petugas gerbang dalam satu alur transaksi yang transparan.
            </p>
            <a href="<?= base_url('/login') ?>" class="btn btn-outline">Masuk Portal Peran</a>
        </div>

        <div class="process-cluster" data-reveal data-reveal-delay="80">
            <div class="process-item">
                <h3>Customer</h3>
                <p>Cari konser, pilih kategori tiket, isi data checkout, bayar lewat VA atau QRIS, dan simpan E-Ticket QR Code.</p>
            </div>
            <div class="process-item">
                <h3>Event Organizer</h3>
                <p>Buat konser, atur kuota kategori tiket, pantau penjualan real-time, kelola daftar peserta, dan ekspor laporan.</p>
            </div>
            <div class="process-item">
                <h3>Admin Sistem</h3>
                <p>Verifikasi akun organizer, pantau seluruh transaksi, proses refund dana, dan kelola konfigurasi Payment Gateway.</p>
            </div>
            <div class="process-item">
                <h3>Ticket Officer</h3>
                <p>Pindai QR Code di gerbang venue dengan validasi tiga lapis, ubah status ke Used, dan catat rekap kehadiran.</p>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
