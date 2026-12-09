<?= $this->extend('layouts/organizer') ?>

<?= $this->section('content') ?>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px;">
    <div>
        <h1 style="margin:0; font-size:1.45rem;">Atur Kategori &amp; Kuota Tiket</h1>
        <p style="margin:4px 0 0; color:var(--text-muted); font-size:0.88rem;">Kelola harga, kuota, dan gate masuk untuk event konser milik Anda.</p>
    </div>
    <form method="get" action="<?= base_url('/organizer/tiket') ?>">
        <select name="event_id" class="form-control" onchange="this.form.submit()" style="min-width:250px;">
            <option value="">- Semua Event Saya -</option>
            <?php foreach ($events as $ev): ?>
                <option value="<?= esc($ev['id']) ?>" <?= (int) $selectedEventId === (int) $ev['id'] ? 'selected' : '' ?>><?= esc($ev['title']) ?></option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<?php if (! empty($events)): ?>
<div class="card card-body" style="margin-bottom:20px;">
    <h3 style="margin:0 0 12px; font-size:1.05rem;">+ Tambah Kategori Tiket</h3>
    <form action="<?= base_url('/organizer/tiket/simpan') ?>" method="post">
        <?= csrf_field() ?>
        <div class="grid-3" style="gap:12px;">
            <div class="form-group">
                <label>Event *</label>
                <select name="event_id" class="form-control" required>
                    <?php foreach ($events as $ev): ?>
                        <option value="<?= esc($ev['id']) ?>" <?= (int) $selectedEventId === (int) $ev['id'] ? 'selected' : '' ?>><?= esc($ev['title']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Nama Kategori *</label>
                <input type="text" name="name" class="form-control" placeholder="Regular / VIP / Early Bird" required>
            </div>
            <div class="form-group">
                <label>Gate Masuk</label>
                <input type="text" name="gate_info" class="form-control" placeholder="Gate A">
            </div>
        </div>
        <div class="grid-3" style="gap:12px;">
            <div class="form-group">
                <label>Harga (Rp) *</label>
                <input type="number" name="price" class="form-control" min="0" required>
            </div>
            <div class="form-group">
                <label>Kuota *</label>
                <input type="number" name="quota" class="form-control" min="1" value="100" required>
            </div>
            <div class="form-group">
                <label>Deskripsi Benefit</label>
                <input type="text" name="description" class="form-control" placeholder="Benefit kategori tiket">
            </div>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Simpan Kategori Tiket</button>
    </form>
</div>
<?php endif; ?>

<div class="card">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Kategori &amp; Gate</th>
                    <th>Harga</th>
                    <th>Kuota / Terjual</th>
                    <th>Status</th>
                    <th>Simpan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ticketTypes as $tt): $fid = 'org-tt-' . (int) $tt['id']; ?>
                    <tr>
                        <td><strong><?= esc($tt['event_title']) ?></strong></td>
                        <td>
                            <div style="display:flex; gap:6px;">
                                <input type="text" form="<?= $fid ?>" name="name" value="<?= esc($tt['name']) ?>" class="form-control" style="width:160px; padding:6px;">
                                <input type="text" form="<?= $fid ?>" name="gate_info" value="<?= esc($tt['gate_info']) ?>" class="form-control" style="width:120px; padding:6px;">
                            </div>
                        </td>
                        <td><input type="number" form="<?= $fid ?>" name="price" value="<?= (int) $tt['price'] ?>" class="form-control" style="width:110px; padding:6px;"></td>
                        <td>
                            <input type="number" form="<?= $fid ?>" name="quota" value="<?= (int) $tt['quota'] ?>" min="<?= (int) $tt['sold'] ?>" class="form-control" style="width:80px; padding:6px; display:inline-block;">
                            <span style="font-size:0.8rem; color:var(--text-muted);">Terjual: <strong><?= (int) $tt['sold'] ?></strong></span>
                        </td>
                        <td>
                            <label style="font-size:0.82rem;"><input type="checkbox" form="<?= $fid ?>" name="is_active" value="1" <?= (int) $tt['is_active'] === 1 ? 'checked' : '' ?>> Aktif</label>
                        </td>
                        <td>
                            <form id="<?= $fid ?>" action="<?= base_url('/organizer/tiket/update/' . $tt['id']) ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-primary btn-sm">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
