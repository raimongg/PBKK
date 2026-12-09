<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$isEdit = ! empty($event);
$action = $isEdit ? base_url('/admin/acara/update/' . $event['id']) : base_url('/admin/acara/simpan');
?>
<div style="margin-bottom:20px;">
    <a href="<?= base_url('/admin/acara') ?>" style="font-size:0.86rem; color:var(--accent); font-weight:600;">← Kembali ke Daftar Acara</a>
    <h1 style="margin:6px 0 0; font-size:1.5rem;"><?= $isEdit ? 'Edit Acara Konser / Pertunjukan' : 'Tambah Acara Konser / Pertunjukan Baru' ?></h1>
</div>

<div class="card card-body" style="max-width:920px;">
    <form action="<?= $action ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="grid-2" style="gap:16px;">
            <div class="form-group">
                <label>Judul Acara / Konser *</label>
                <input type="text" name="title" class="form-control" value="<?= esc(old('title', $event['title'] ?? '')) ?>" placeholder="Contoh: Jakarta Rock Symphony 2027" required>
            </div>
            <div class="form-group">
                <label>Kategori Utama TIKETIN</label>
                <select name="category_id" class="form-control">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= esc($cat['id']) ?>" <?= (int) old('category_id', $event['category_id'] ?? 1) === (int) $cat['id'] ? 'selected' : '' ?>>
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="grid-2" style="gap:16px;">
            <div class="form-group">
                <label>Sub-Jenis Konser / Pertunjukan</label>
                <select name="sub_type" class="form-control">
                    <?php foreach ($subTypes as $st): ?>
                        <option value="<?= esc($st) ?>" <?= old('sub_type', $event['sub_type'] ?? 'Konser Musik') === $st ? 'selected' : '' ?>>
                            <?= esc($st) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Penyelenggara / Promotor</label>
                <input type="text" name="promoter" class="form-control" value="<?= esc(old('promoter', $event['promoter'] ?? '')) ?>" placeholder="Contoh: Harmoni Live Entertainment">
            </div>
        </div>

        <div class="form-group">
            <label>Artis / Line-Up Penampil *</label>
            <input type="text" name="performers" class="form-control" value="<?= esc(old('performers', $event['performers'] ?? '')) ?>" placeholder="Contoh: Tulus, Raisa, Hindia" required>
        </div>

        <div class="grid-3" style="gap:16px;">
            <div class="form-group">
                <label>Tanggal Acara *</label>
                <input type="date" name="event_date" class="form-control" value="<?= esc(old('event_date', $event['event_date'] ?? date('Y-m-d', strtotime('+30 days')))) ?>" required>
            </div>
            <div class="form-group">
                <label>Jam Mulai (WIB)</label>
                <input type="text" name="start_time" class="form-control" value="<?= esc(old('start_time', $event['start_time'] ?? '19:00')) ?>" placeholder="19:00">
            </div>
            <div class="form-group">
                <label>Jam Selesai (WIB)</label>
                <input type="text" name="end_time" class="form-control" value="<?= esc(old('end_time', $event['end_time'] ?? '23:00')) ?>" placeholder="23:00">
            </div>
        </div>

        <div class="grid-2" style="gap:16px;">
            <div class="form-group">
                <label>Nama Venue / Gedung *</label>
                <input type="text" name="venue_name" class="form-control" value="<?= esc(old('venue_name', $event['venue_name'] ?? '')) ?>" placeholder="Contoh: Stadion Madya GBK" required>
            </div>
            <div class="form-group">
                <label>Kota *</label>
                <input type="text" name="city" class="form-control" value="<?= esc(old('city', $event['city'] ?? '')) ?>" placeholder="Contoh: Jakarta" required>
            </div>
        </div>

        <div class="form-group">
            <label>Alamat Lengkap Venue</label>
            <input type="text" name="address" class="form-control" value="<?= esc(old('address', $event['address'] ?? '')) ?>" placeholder="Jl. Asia Afrika, Senayan, Jakarta Pusat">
        </div>

        <div class="form-group">
            <label>Deskripsi Acara *</label>
            <textarea name="description" class="form-control" required><?= esc(old('description', $event['description'] ?? '')) ?></textarea>
        </div>

        <div class="form-group">
            <label>Syarat &amp; Ketentuan Masuk Venue</label>
            <textarea name="terms" class="form-control"><?= esc(old('terms', $event['terms'] ?? '')) ?></textarea>
        </div>

        <div class="grid-2" style="gap:16px;">
            <div class="form-group">
                <label>Pilih Poster Preset Konser</label>
                <select name="preset_poster" class="form-control">
                    <?php
                    $presets = [
                        'assets/img/posters/concert-1.jpg' => 'Poster Tema 1 | Violet Stage Concert',
                        'assets/img/posters/concert-2.jpg' => 'Poster Tema 2 | Midnight Synth Festival',
                        'assets/img/posters/concert-3.jpg' => 'Poster Tema 3 | Golden Orchestra Hall',
                        'assets/img/posters/concert-4.jpg' => 'Poster Tema 4 | Musical Theater Stage',
                        'assets/img/posters/concert-5.jpg' => 'Poster Tema 5 | Emerald Acoustic Night',
                        'assets/img/posters/concert-6.jpg' => 'Poster Tema 6 | Indigo Stand-Up Stage',
                    ];
                    $curPoster = old('preset_poster', $event['poster'] ?? 'assets/img/posters/concert-1.jpg');
                    foreach ($presets as $path => $label):
                    ?>
                        <option value="<?= esc($path) ?>" <?= $curPoster === $path ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Atau Upload Poster Custom (JPG/PNG/WEBP)</label>
                <input type="file" name="poster_file" class="form-control" accept=".jpg,.jpeg,.png,.webp">
            </div>
        </div>

        <div class="grid-2" style="gap:16px; align-items:center;">
            <div class="form-group">
                <label>Status Publikasi</label>
                <select name="status" class="form-control">
                    <?php $stVal = old('status', $event['status'] ?? 'published'); ?>
                    <option value="published" <?= $stVal === 'published' ? 'selected' : '' ?>>Published (Tampil di Katalog)</option>
                    <option value="draft" <?= $stVal === 'draft' ? 'selected' : '' ?>>Draft (Disembunyikan)</option>
                    <option value="ended" <?= $stVal === 'ended' ? 'selected' : '' ?>>Ended (Selesai)</option>
                    <option value="cancelled" <?= $stVal === 'cancelled' ? 'selected' : '' ?>>Cancelled (Dibatalkan)</option>
                </select>
            </div>
            <div class="form-group" style="padding-top:18px;">
                <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer;">
                    <input type="checkbox" name="is_featured" value="1" <?= old('is_featured', $event['is_featured'] ?? 0) ? 'checked' : '' ?>>
                    Jadikan Acara Unggulan (Tampil di Hero Beranda)
                </label>
            </div>
        </div>

        <div style="display:flex; gap:10px; margin-top:12px;">
            <button type="submit" class="btn btn-primary btn-lg"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan & Lanjut Tambah Tiket' ?></button>
            <a href="<?= base_url('/admin/acara') ?>" class="btn btn-outline btn-lg">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
