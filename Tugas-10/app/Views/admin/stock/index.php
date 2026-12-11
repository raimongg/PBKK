<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="se-kpi-card h-100">
            <div class="se-kpi-label mb-2">Total SKU Produk</div>
            <div class="se-kpi-value"><?= (int) $stats['total_products'] ?></div>
            <div class="small text-muted mt-1">Tercatat di katalog</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="se-kpi-card h-100">
            <div class="se-kpi-label mb-2">Total Unit Tersedia</div>
            <div class="se-kpi-value" style="color: var(--se-success);"><?= number_format((int) $stats['total_units'], 0, ',', '.') ?></div>
            <div class="small text-muted mt-1">Akumulasi stok aktif</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="se-kpi-card h-100">
            <div class="se-kpi-label mb-2">Stok Menipis (&le; <?= (int) $threshold ?>)</div>
            <div class="se-kpi-value" style="color: var(--se-warning);"><?= (int) $stats['low_stock'] ?></div>
            <div class="small text-muted mt-1">Perlu restock segera</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="se-kpi-card h-100">
            <div class="se-kpi-label mb-2">Stok Habis (0)</div>
            <div class="se-kpi-value" style="color: var(--se-danger);"><?= (int) $stats['out_of_stock'] ?></div>
            <div class="small text-muted mt-1">Tidak dapat di-checkout</div>
        </div>
    </div>
</div>

<div class="se-panel p-3 mb-4">
    <form method="get" action="<?= base_url('/admin/stock') ?>" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="stockSearch" class="form-label small mb-1">Cari Produk</label>
            <input type="search" id="stockSearch" name="q" value="<?= esc($filters['q']) ?>" class="form-control form-control-sm" placeholder="Nama produk...">
        </div>
        <div class="col-md-3">
            <label for="stockCategory" class="form-label small mb-1">Kategori</label>
            <select id="stockCategory" name="category_id" class="form-select form-select-sm">
                <option value="">Semua Kategori</option>
                <?php foreach ($categories as $cat) : ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= (string) $filters['category_id'] === (string) $cat['id'] ? 'selected' : '' ?>>
                        <?= esc($cat['name']) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-md-3">
            <label for="stockLevel" class="form-label small mb-1">Kondisi Stok</label>
            <select id="stockLevel" name="level" class="form-select form-select-sm">
                <option value="">Semua Kondisi</option>
                <option value="out" <?= $filters['level'] === 'out' ? 'selected' : '' ?>>Habis (0 unit)</option>
                <option value="low" <?= $filters['level'] === 'low' ? 'selected' : '' ?>>Menipis (1 sampai <?= (int) $threshold ?> unit)</option>
                <option value="safe" <?= $filters['level'] === 'safe' ? 'selected' : '' ?>>Aman (&gt; <?= (int) $threshold ?> unit)</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-se-primary btn-sm flex-grow-1">Terapkan</button>
            <a href="<?= base_url('/admin/stock') ?>" class="btn btn-se-secondary btn-sm">Reset</a>
        </div>
    </form>
</div>

<div class="se-panel overflow-hidden mb-4">
    <div class="px-4 py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h2 class="h6 mb-0 fw-bold">Penyesuaian Stok Produk</h2>
        <span class="small text-muted">Ambang menipis mengikuti <a href="<?= base_url('/admin/settings') ?>" class="text-decoration-none fw-semibold">Pengaturan Toko</a> (&le; <?= (int) $threshold ?> unit)</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>Produk</th>
                <th>Kategori</th>
                <th class="text-center">Stok Saat Ini</th>
                <th style="min-width: 420px;">Penyesuaian Cepat</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($products === []) : ?>
                <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada produk yang cocok dengan filter.</td></tr>
            <?php else : ?>
                <?php foreach ($products as $prod) : ?>
                    <?php
                    $stock = (int) $prod['stock'];
                    if ($stock <= 0) {
                        $badgeClass = 'danger';
                        $levelLabel = 'Habis';
                    } elseif ($stock <= $threshold) {
                        $badgeClass = 'warning';
                        $levelLabel = 'Menipis';
                    } else {
                        $badgeClass = 'success';
                        $levelLabel = 'Aman';
                    }
                    ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= esc($prod['name']) ?></div>
                            <div class="small text-muted se-price"><?= format_rupiah($prod['price']) ?></div>
                        </td>
                        <td class="small text-muted"><?= esc($prod['category_name']) ?></td>
                        <td class="text-center">
                            <span class="se-badge se-badge-<?= $badgeClass ?> se-mono"><?= $stock ?> unit</span>
                            <div class="small text-muted mt-1"><?= $levelLabel ?></div>
                        </td>
                        <td>
                            <form action="<?= base_url('/admin/stock/' . $prod['id'] . '/adjust') ?>" method="post" class="row g-2 align-items-center">
                                <?= csrf_field() ?>
                                <div class="col-sm-4">
                                    <label for="type_<?= (int) $prod['id'] ?>" class="visually-hidden">Jenis mutasi untuk <?= esc($prod['name']) ?></label>
                                    <select id="type_<?= (int) $prod['id'] ?>" name="movement_type" class="form-select form-select-sm" required>
                                        <option value="in">Restock (+)</option>
                                        <option value="out">Kurangi (-)</option>
                                        <option value="adjustment">Opname (=)</option>
                                    </select>
                                </div>
                                <div class="col-sm-2">
                                    <label for="qty_<?= (int) $prod['id'] ?>" class="visually-hidden">Jumlah unit</label>
                                    <input type="number" id="qty_<?= (int) $prod['id'] ?>" name="quantity" class="form-control form-control-sm se-mono" min="0" value="5" required>
                                </div>
                                <div class="col-sm-4">
                                    <label for="note_<?= (int) $prod['id'] ?>" class="visually-hidden">Catatan mutasi</label>
                                    <input type="text" id="note_<?= (int) $prod['id'] ?>" name="note" class="form-control form-control-sm" placeholder="Catatan (opsional)" maxlength="255">
                                </div>
                                <div class="col-sm-2">
                                    <button type="submit" class="btn btn-se-primary btn-sm w-100">Simpan</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mb-4">
    <?= $pager->links('stock_products', 'bootstrap_full') ?>
</div>

<div class="se-panel overflow-hidden">
    <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
        <h2 class="h6 mb-0 fw-bold">Riwayat Mutasi Stok</h2>
        <span class="small text-muted">Audit otomatis dari restock, opname, checkout, dan pembatalan</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>Waktu</th>
                <th>Produk</th>
                <th>Jenis</th>
                <th class="text-end">Perubahan</th>
                <th class="text-center">Sebelum / Sesudah</th>
                <th>Referensi &amp; Catatan</th>
                <th>Pelaksana</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($movements === []) : ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada riwayat mutasi stok.</td></tr>
            <?php else : ?>
                <?php foreach ($movements as $mv) : ?>
                    <?php $delta = (int) $mv['quantity_change']; ?>
                    <tr>
                        <td class="small se-mono text-muted text-nowrap"><?= esc(date('d M Y H:i', strtotime($mv['created_at']))) ?></td>
                        <td class="fw-medium"><?= esc($mv['product_name']) ?></td>
                        <td><?= stock_movement_badge((string) $mv['movement_type']) ?></td>
                        <td class="text-end se-mono fw-bold" style="color: <?= $delta >= 0 ? 'var(--se-success)' : 'var(--se-danger)' ?>;">
                            <?= $delta >= 0 ? '+' . $delta : $delta ?>
                        </td>
                        <td class="text-center se-mono small">
                            <?= (int) $mv['stock_before'] ?> &rarr; <strong><?= (int) $mv['stock_after'] ?></strong>
                        </td>
                        <td class="small">
                            <?php if (! empty($mv['order_number'])) : ?>
                                <a href="<?= base_url('/admin/orders/' . $mv['order_id']) ?>" class="se-mono fw-semibold text-decoration-none me-1"><?= esc($mv['order_number']) ?></a>
                            <?php endif ?>
                            <span class="text-muted"><?= esc($mv['note'] ?? '-') ?></span>
                        </td>
                        <td class="small text-muted"><?= esc($mv['actor_name'] ?? 'Sistem') ?></td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <?= $logPager->links('stock_logs', 'bootstrap_full') ?>
</div>

<?= $this->endSection() ?>
