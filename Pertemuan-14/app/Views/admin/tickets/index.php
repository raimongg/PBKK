<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
        <h1 style="margin:0; font-size:1.45rem;">Kelola Kategori Tiket</h1>
        <p style="margin:4px 0 0; color:var(--text-muted); font-size:0.88rem;">Atur tier harga (VVIP, VIP, Festival, Tribune), kuota, dan gate masuk untuk setiap konser.</p>
    </div>
    <form method="get" action="<?= base_url('/admin/tiket') ?>" style="display:flex; gap:8px; align-items:center;">
        <select name="event_id" class="form-control" onchange="this.form.submit()" style="min-width:260px;">
            <option value="">- Semua Acara Konser -</option>
            <?php foreach ($events as $ev): ?>
                <option value="<?= esc($ev['id']) ?>" <?= (int) $selectedEventId === (int) $ev['id'] ? 'selected' : '' ?>>
                    <?= esc($ev['title']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<!-- Form Tambah Kategori Tiket -->
<div class="card card-body" style="margin-bottom:24px;">
    <h3 style="margin:0 0 14px; font-size:1.05rem;">+ Tambah Kategori Tiket Baru</h3>
    <form action="<?= base_url('/admin/tiket/simpan') ?>" method="post">
        <?= csrf_field() ?>
        <div class="grid-3" style="gap:14px;">
            <div class="form-group">
                <label>Pilih Acara *</label>
                <select name="event_id" class="form-control" required>
                    <?php foreach ($events as $ev): ?>
                        <option value="<?= esc($ev['id']) ?>" <?= (int) $selectedEventId === (int) $ev['id'] ? 'selected' : '' ?>>
                            <?= esc($ev['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Nama Kategori Tiket *</label>
                <input type="text" name="name" class="form-control" placeholder="Contoh: VVIP Front Row / CAT 1" required>
            </div>
            <div class="form-group">
                <label>Info Gate / Zona</label>
                <input type="text" name="gate_info" class="form-control" placeholder="Contoh: Gate A - Utara">
            </div>
        </div>
        <div class="grid-4" style="gap:14px;">
            <div class="form-group">
                <label>Harga (Rp) *</label>
                <input type="number" name="price" class="form-control" min="0" step="5000" placeholder="500000" required>
            </div>
            <div class="form-group">
                <label>Kuota Tiket *</label>
                <input type="number" name="quota" class="form-control" min="1" value="100" required>
            </div>
            <div class="form-group">
                <label>Maks / Pesanan</label>
                <input type="number" name="max_per_order" class="form-control" min="1" max="20" value="5">
            </div>
            <div class="form-group">
                <label>Fasilitas / Deskripsi Singkat</label>
                <input type="text" name="description" class="form-control" placeholder="Benefit & akses zona">
            </div>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Simpan Kategori Tiket</button>
    </form>
</div>

<!-- Tabel Daftar Kategori Tiket -->
<div class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Acara Konser</th>
                    <th>Nama Kategori &amp; Gate</th>
                    <th>Harga (Rp)</th>
                    <th>Kuota / Terjual / Sisa</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ticketTypes as $tt): ?>
                    <?php
                    $sisa   = max(0, (int) $tt['quota'] - (int) $tt['sold']);
                    $formId = 'edit-tt-' . (int) $tt['id'];
                    ?>
                    <tr>
                        <td>
                            <strong><?= esc($tt['event_title']) ?></strong>
                            <div style="font-size:0.78rem; color:var(--text-muted);"><?= esc(format_tanggal_id($tt['event_date'])) ?> • <?= esc($tt['city']) ?></div>
                        </td>
                        <td>
                            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                <input type="text" form="<?= $formId ?>" name="name" value="<?= esc($tt['name']) ?>" class="form-control" style="width:170px; padding:6px 8px; font-size:0.84rem;">
                                <input type="text" form="<?= $formId ?>" name="gate_info" value="<?= esc($tt['gate_info']) ?>" class="form-control" style="width:130px; padding:6px 8px; font-size:0.84rem;" placeholder="Gate">
                            </div>
                        </td>
                        <td>
                            <input type="number" form="<?= $formId ?>" name="price" value="<?= (int) $tt['price'] ?>" class="form-control" style="width:115px; padding:6px 8px; font-size:0.84rem;">
                        </td>
                        <td>
                            <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                                <input type="number" form="<?= $formId ?>" name="quota" value="<?= (int) $tt['quota'] ?>" min="<?= (int) $tt['sold'] ?>" class="form-control" style="width:82px; padding:6px 8px; font-size:0.84rem;">
                                <span style="font-size:0.8rem; color:var(--text-muted);">Terjual: <strong><?= (int) $tt['sold'] ?></strong> • Sisa: <strong style="color:<?= $sisa > 0 ? 'var(--success)' : 'var(--danger)' ?>"><?= $sisa ?></strong></span>
                            </div>
                        </td>
                        <td>
                            <label style="font-size:0.82rem; display:inline-flex; align-items:center; gap:5px;">
                                <input type="checkbox" form="<?= $formId ?>" name="is_active" value="1" <?= (int) $tt['is_active'] === 1 ? 'checked' : '' ?>> Aktif
                            </label>
                            <input type="hidden" form="<?= $formId ?>" name="max_per_order" value="<?= (int) $tt['max_per_order'] ?>">
                        </td>
                        <td>
                            <div style="display:flex; gap:6px;">
                                <form id="<?= $formId ?>" action="<?= base_url('/admin/tiket/update/' . $tt['id']) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-primary btn-sm">Update</button>
                                </form>
                                <form action="<?= base_url('/admin/tiket/hapus/' . $tt['id']) ?>" method="post" onsubmit="return confirm('Hapus kategori tiket ini?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
