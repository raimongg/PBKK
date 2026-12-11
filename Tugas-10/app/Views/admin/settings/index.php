<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <div class="col-lg-8">
        <form action="<?= base_url('/admin/settings/update') ?>" method="post" data-se-loading>
            <?= csrf_field() ?>

            <div class="se-panel p-4 mb-4">
                <h2 class="h6 fw-bold mb-1">Identitas Toko</h2>
                <p class="small text-muted mb-3">Informasi ini ditampilkan pada footer etalase, header invoice, dan halaman bantuan pelanggan.</p>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="store_name" class="form-label">Nama Toko</label>
                        <input type="text" id="store_name" name="store_name" class="form-control" required maxlength="100"
                               value="<?= esc(old('store_name', $settings['store_name'] ?? 'ShopEase')) ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="store_email" class="form-label">Email Layanan Pelanggan</label>
                        <input type="email" id="store_email" name="store_email" class="form-control" required maxlength="150"
                               value="<?= esc(old('store_email', $settings['store_email'] ?? '')) ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="store_phone" class="form-label">Nomor Telepon / WhatsApp</label>
                        <input type="text" id="store_phone" name="store_phone" class="form-control se-mono" required maxlength="40"
                               value="<?= esc(old('store_phone', $settings['store_phone'] ?? '')) ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="low_stock_threshold" class="form-label">Ambang Peringatan Stok Menipis (unit)</label>
                        <input type="number" id="low_stock_threshold" name="low_stock_threshold" class="form-control se-mono" required min="1" max="1000"
                               value="<?= esc(old('low_stock_threshold', $settings['low_stock_threshold'] ?? '10')) ?>">
                    </div>
                    <div class="col-12">
                        <label for="store_tagline" class="form-label">Tagline Toko</label>
                        <input type="text" id="store_tagline" name="store_tagline" class="form-control" maxlength="200"
                               value="<?= esc(old('store_tagline', $settings['store_tagline'] ?? '')) ?>">
                    </div>
                    <div class="col-12">
                        <label for="store_address" class="form-label">Alamat Operasional Toko</label>
                        <textarea id="store_address" name="store_address" rows="2" class="form-control" required maxlength="500"><?= esc(old('store_address', $settings['store_address'] ?? '')) ?></textarea>
                    </div>
                </div>
            </div>

            <div class="se-panel p-4 mb-4">
                <h2 class="h6 fw-bold mb-1">Tarif Ongkos Kirim Dinamis</h2>
                <p class="small text-muted mb-3">Tarif ini langsung digunakan pada halaman checkout dan kalkulasi total pesanan di server.</p>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="shipping_hemat" class="form-label">Layanan Hemat (Rp)</label>
                        <input type="number" id="shipping_hemat" name="shipping_hemat" class="form-control se-mono" required min="0" step="500"
                               value="<?= esc(old('shipping_hemat', $settings['shipping_hemat'] ?? '10000')) ?>">
                        <div class="form-text">Estimasi 4-6 hari kerja</div>
                    </div>
                    <div class="col-md-4">
                        <label for="shipping_reguler" class="form-label">Layanan Reguler (Rp)</label>
                        <input type="number" id="shipping_reguler" name="shipping_reguler" class="form-control se-mono" required min="0" step="500"
                               value="<?= esc(old('shipping_reguler', $settings['shipping_reguler'] ?? '15000')) ?>">
                        <div class="form-text">Estimasi 2-3 hari kerja</div>
                    </div>
                    <div class="col-md-4">
                        <label for="shipping_ekspres" class="form-label">Layanan Ekspres (Rp)</label>
                        <input type="number" id="shipping_ekspres" name="shipping_ekspres" class="form-control se-mono" required min="0" step="500"
                               value="<?= esc(old('shipping_ekspres', $settings['shipping_ekspres'] ?? '30000')) ?>">
                        <div class="form-text">Estimasi 1 hari kerja</div>
                    </div>
                </div>
            </div>

            <div class="se-panel p-4 mb-4">
                <h2 class="h6 fw-bold mb-1">Rekening Transfer Manual</h2>
                <p class="small text-muted mb-3">Rekening tujuan yang tampil pada instruksi pembayaran manual pelanggan.</p>

                <div class="row g-3 mb-3">
                    <div class="col-12">
                        <div class="small fw-semibold">Rekening Utama (Wajib)</div>
                    </div>
                    <div class="col-md-4">
                        <label for="bank_primary_name" class="form-label">Nama Bank</label>
                        <input type="text" id="bank_primary_name" name="bank_primary_name" class="form-control" required maxlength="80"
                               value="<?= esc(old('bank_primary_name', $settings['bank_primary_name'] ?? '')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="bank_primary_number" class="form-label">Nomor Rekening</label>
                        <input type="text" id="bank_primary_number" name="bank_primary_number" class="form-control se-mono" required maxlength="60"
                               value="<?= esc(old('bank_primary_number', $settings['bank_primary_number'] ?? '')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="bank_primary_holder" class="form-label">Atas Nama</label>
                        <input type="text" id="bank_primary_holder" name="bank_primary_holder" class="form-control" required maxlength="120"
                               value="<?= esc(old('bank_primary_holder', $settings['bank_primary_holder'] ?? '')) ?>">
                    </div>
                </div>

                <hr class="my-3">

                <div class="row g-3">
                    <div class="col-12">
                        <div class="small fw-semibold">Rekening Alternatif (Opsional)</div>
                    </div>
                    <div class="col-md-4">
                        <label for="bank_secondary_name" class="form-label">Nama Bank</label>
                        <input type="text" id="bank_secondary_name" name="bank_secondary_name" class="form-control" maxlength="80"
                               value="<?= esc(old('bank_secondary_name', $settings['bank_secondary_name'] ?? '')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="bank_secondary_number" class="form-label">Nomor Rekening</label>
                        <input type="text" id="bank_secondary_number" name="bank_secondary_number" class="form-control se-mono" maxlength="60"
                               value="<?= esc(old('bank_secondary_number', $settings['bank_secondary_number'] ?? '')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="bank_secondary_holder" class="form-label">Atas Nama</label>
                        <input type="text" id="bank_secondary_holder" name="bank_secondary_holder" class="form-control" maxlength="120"
                               value="<?= esc(old('bank_secondary_holder', $settings['bank_secondary_holder'] ?? '')) ?>">
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-se-primary" data-loading-text="Menyimpan...">
                    <i class="ti ti-device-floppy" aria-hidden="true"></i>
                    <span>Simpan Pengaturan Toko</span>
                </button>
            </div>
        </form>
    </div>

    <div class="col-lg-4">
        <div class="se-panel p-4 mb-4">
            <h2 class="h6 fw-bold mb-3">Pratinjau Konfigurasi Aktif</h2>
            <dl class="small mb-0">
                <dt class="text-muted fw-semibold">Nama Toko</dt>
                <dd class="mb-2 fw-semibold"><?= esc($settings['store_name'] ?? 'ShopEase') ?></dd>

                <dt class="text-muted fw-semibold">Kontak</dt>
                <dd class="mb-2">
                    <div><?= esc($settings['store_email'] ?? '-') ?></div>
                    <div class="se-mono"><?= esc($settings['store_phone'] ?? '-') ?></div>
                </dd>

                <dt class="text-muted fw-semibold">Tarif Ongkir</dt>
                <dd class="mb-2">
                    <div class="d-flex justify-content-between">
                        <span>Hemat</span>
                        <span class="se-price"><?= format_rupiah($settings['shipping_hemat'] ?? 0) ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Reguler</span>
                        <span class="se-price"><?= format_rupiah($settings['shipping_reguler'] ?? 0) ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Ekspres</span>
                        <span class="se-price"><?= format_rupiah($settings['shipping_ekspres'] ?? 0) ?></span>
                    </div>
                </dd>

                <dt class="text-muted fw-semibold">Batas Stok Menipis</dt>
                <dd class="mb-0 se-mono fw-semibold">&le; <?= (int) ($settings['low_stock_threshold'] ?? 10) ?> unit</dd>
            </dl>
        </div>

        <div class="se-panel p-4">
            <h2 class="h6 fw-bold mb-2">Dampak Perubahan</h2>
            <p class="small text-muted mb-2">Perubahan tarif ongkos kirim berlaku untuk pesanan baru yang dibuat setelah disimpan. Pesanan lama tetap menyimpan snapshot ongkir saat checkout.</p>
            <p class="small text-muted mb-0">Perubahan ambang stok menipis langsung memperbarui peringatan di Dashboard Admin dan filter Manajemen Stok.</p>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
