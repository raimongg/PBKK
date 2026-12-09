<?= $this->extend('layouts/organizer') ?>

<?= $this->section('content') ?>
<?php
$isEdit = ! empty($event);
$action = $isEdit ? base_url('/organizer/acara/update/' . $event['id']) : base_url('/organizer/acara/simpan');
?>
<div style="margin-bottom:18px;">
    <a href="<?= base_url('/organizer/acara') ?>" style="font-size:0.86rem; color:var(--accent); font-weight:600;">← Kembali ke Event Saya</a>
    <h1 style="margin:6px 0 0; font-size:1.45rem;"><?= $isEdit ? 'Edit Event Konser' : 'Buat Event Konser Baru' ?></h1>
</div>

<div class="card card-body" style="max-width:880px;">
    <form action="<?= $action ?>" method="post">
        <?= csrf_field() ?>
        <div class="grid-2" style="gap:14px;">
            <div class="form-group">
                <label>Judul Konser / Pertunjukan *</label>
                <input type="text" name="title" class="form-control" value="<?= esc(old('title', $event['title'] ?? '')) ?>" required>
            </div>
            <div class="form-group">
                <label>Sub-Jenis Pertunjukan</label>
                <select name="sub_type" class="form-control">
                    <?php foreach ($subTypes as $st): ?>
                        <option value="<?= esc($st) ?>" <?= old('sub_type', $event['sub_type'] ?? 'Konser Musik') === $st ? 'selected' : '' ?>><?= esc($st) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Artis / Line-up Penampil *</label>
            <input type="text" name="performers" class="form-control" value="<?= esc(old('performers', $event['performers'] ?? '')) ?>" required>
        </div>

        <div class="grid-3" style="gap:14px;">
            <div class="form-group">
                <label>Tanggal Acara *</label>
                <input type="date" name="event_date" class="form-control" value="<?= esc(old('event_date', $event['event_date'] ?? date('Y-m-d', strtotime('+30 days')))) ?>" required>
            </div>
            <div class="form-group">
                <label>Jam Mulai</label>
                <input type="text" name="start_time" class="form-control" value="<?= esc(old('start_time', $event['start_time'] ?? '19:00')) ?>">
            </div>
            <div class="form-group">
                <label>Jam Selesai</label>
                <input type="text" name="end_time" class="form-control" value="<?= esc(old('end_time', $event['end_time'] ?? '23:00')) ?>">
            </div>
        </div>

        <div class="grid-2" style="gap:14px;">
            <div class="form-group">
                <label>Venue / Lokasi *</label>
                <input type="text" name="venue_name" class="form-control" value="<?= esc(old('venue_name', $event['venue_name'] ?? '')) ?>" required>
            </div>
            <div class="form-group">
                <label>Kota *</label>
                <input type="text" name="city" class="form-control" value="<?= esc(old('city', $event['city'] ?? '')) ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label>Deskripsi Acara *</label>
            <textarea name="description" class="form-control" required><?= esc(old('description', $event['description'] ?? '')) ?></textarea>
        </div>

        <div class="form-group">
            <label>Syarat &amp; Ketentuan</label>
            <textarea name="terms" class="form-control"><?= esc(old('terms', $event['terms'] ?? '')) ?></textarea>
        </div>

        <div class="grid-2" style="gap:14px;">
            <div class="form-group">
                <label>Poster Konser</label>
                <select name="preset_poster" class="form-control">
                    <option value="assets/img/posters/concert-1.jpg">Violet Stage Concert</option>
                    <option value="assets/img/posters/concert-2.jpg">Midnight Synth Festival</option>
                    <option value="assets/img/posters/concert-3.jpg">Golden Orchestra Hall</option>
                    <option value="assets/img/posters/concert-4.jpg">Musical Theater Stage</option>
                    <option value="assets/img/posters/concert-5.jpg">Emerald Acoustic Night</option>
                    <option value="assets/img/posters/concert-6.jpg">Indigo Stand-Up Stage</option>
                </select>
            </div>
            <div class="form-group">
                <label>Status Publikasi</label>
                <select name="status" class="form-control">
                    <option value="published" <?= ($event['status'] ?? 'published') === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= ($event['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan & Atur Tiket' ?></button>
    </form>
</div>
<?= $this->endSection() ?>
