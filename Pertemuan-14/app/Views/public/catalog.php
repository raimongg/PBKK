<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="section" style="padding-top:36px;">
    <div class="container">
        <div class="section-head">
            <h2>Katalog Konser dan Pertunjukan</h2>
            <p>Cari konser berdasarkan artis, lokasi venue, format pertunjukan, atau rentang harga.</p>
        </div>

        <form action="<?= base_url('/konser') ?>" method="get" class="card" style="padding:16px; margin-bottom:24px;">
            <div style="display:grid; grid-template-columns: 1.5fr 1fr 1fr 1fr auto; gap:10px;">
                <input type="text" name="q" value="<?= esc($filters['q'] ?? '') ?>" class="form-control" placeholder="Cari konser, artis, atau lokasi">
                <select name="sub_type" class="form-control" aria-label="Jenis Pertunjukan">
                    <option value="">Semua Jenis</option>
                    <?php foreach ($subTypes as $st): ?>
                        <option value="<?= esc($st) ?>" <?= ($filters['sub_type'] ?? '') === $st ? 'selected' : '' ?>><?= esc($st) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="city" class="form-control" aria-label="Kota">
                    <option value="">Semua Kota</option>
                    <?php foreach ($cities as $c): ?>
                        <option value="<?= esc($c) ?>" <?= ($filters['city'] ?? '') === $c ? 'selected' : '' ?>><?= esc($c) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="sort" class="form-control" aria-label="Urutkan">
                    <option value="date_asc" <?= ($filters['sort'] ?? '') === 'date_asc' ? 'selected' : '' ?>>Jadwal Terdekat</option>
                    <option value="price_asc" <?= ($filters['sort'] ?? '') === 'price_asc' ? 'selected' : '' ?>>Harga Terendah</option>
                    <option value="price_desc" <?= ($filters['sort'] ?? '') === 'price_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
                    <option value="newest" <?= ($filters['sort'] ?? '') === 'newest' ? 'selected' : '' ?>>Terbaru</option>
                </select>
                <button type="submit" class="btn btn-primary">Terapkan</button>
            </div>
        </form>

        <div class="chip-row">
            <a href="<?= base_url('/konser') ?>" class="chip <?= empty($filters['sub_type']) ? 'active' : '' ?>">Semua</a>
            <?php foreach ($subTypes as $st): ?>
                <a href="<?= base_url('/konser?sub_type=' . urlencode($st)) ?>" class="chip <?= ($filters['sub_type'] ?? '') === $st ? 'active' : '' ?>"><?= esc($st) ?></a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($events)): ?>
            <div class="card card-body" style="text-align:center; padding:48px 20px;">
                <h3 style="margin:0 0 8px;">Acara tidak ditemukan</h3>
                <p style="color:var(--text-muted); margin:0 0 18px;">Ubah kata kunci pencarian atau reset filter untuk melihat semua jadwal.</p>
                <a href="<?= base_url('/konser') ?>" class="btn btn-outline">Reset Filter</a>
            </div>
        <?php else: ?>
            <div class="grid-3">
                <?php foreach ($events as $ev): ?>
                    <?php $remaining = max(0, (int) $ev['total_quota'] - (int) $ev['total_sold']); ?>
                    <article class="event-card" data-reveal>
                        <a href="<?= base_url('/konser/' . $ev['slug']) ?>" class="event-card-media">
                            <img src="<?= base_url($ev['poster'] ?: 'assets/img/posters/concert-1.jpg') ?>" alt="<?= esc($ev['title']) ?>" loading="lazy">
                        </a>
                        <div class="event-card-body">
                            <div class="event-meta">
                                <span><?= esc($ev['sub_type']) ?></span>
                                <span><?= esc(format_tanggal_id($ev['event_date'])) ?></span>
                            </div>
                            <h3><a href="<?= base_url('/konser/' . $ev['slug']) ?>"><?= esc($ev['title']) ?></a></h3>
                            <p class="event-performers"><?= esc($ev['performers']) ?></p>
                            <div class="event-venue"><?= esc($ev['venue_name']) ?>, <strong><?= esc($ev['city']) ?></strong></div>
                            <div class="event-card-footer">
                                <div>
                                    <span class="price-label">Mulai dari</span>
                                    <span class="price-value"><?= esc(format_rupiah($ev['min_price'])) ?></span>
                                </div>
                                <div style="display:flex; align-items:center; gap:8px;">
                                    <span class="badge <?= $remaining === 0 ? 'badge-danger' : ($remaining <= 80 ? 'badge-warning' : 'badge-success') ?>">
                                        <?= $remaining === 0 ? 'Habis' : "Sisa {$remaining}" ?>
                                    </span>
                                    <a href="<?= base_url('/konser/' . $ev['slug']) ?>" class="btn btn-primary btn-sm">Pilih Tiket</a>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
