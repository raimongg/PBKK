<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="section">
    <div class="container" style="max-width:520px;">
        <div class="card card-body" style="padding:30px;">
            <div style="text-align:center; margin-bottom:22px;">
                <span class="badge badge-primary" style="margin-bottom:8px;">Registrasi Akun</span>
                <h1 style="margin:0 0 6px; font-size:1.55rem;">Daftar di TIKETIN</h1>
                <p style="margin:0; font-size:0.88rem; color:var(--text-muted);">Daftar sebagai <strong>Customer</strong> untuk membeli tiket atau <strong>Event Organizer</strong> untuk menyelenggarakan konser.</p>
            </div>

            <form action="<?= base_url('/register') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label>Jenis Akun</label>
                    <select name="account_type" id="accountType" class="form-control" onchange="toggleOrgField()">
                        <option value="customer" <?= old('account_type') === 'organizer' ? '' : 'selected' ?>>Customer (Pembeli Tiket)</option>
                        <option value="organizer" <?= old('account_type') === 'organizer' ? 'selected' : '' ?>>Event Organizer (Penyelenggara Konser / Promotor)</option>
                    </select>
                </div>

                <div class="form-group" id="orgNameGroup" style="display:none;">
                    <label>Nama Perusahaan / Brand Organizer *</label>
                    <input type="text" name="organizer_name" class="form-control" value="<?= esc(old('organizer_name')) ?>" placeholder="Contoh: Harmoni Live Entertainment">
                    <small style="color:var(--text-muted);">Akun Organizer baru akan diverifikasi oleh Admin TIKETIN terlebih dahulu.</small>
                </div>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="<?= esc(old('name')) ?>" placeholder="Contoh: Raka Pratama" required>
                </div>
                <div class="form-group">
                    <label>Alamat Email</label>
                    <input type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" placeholder="nama@email.com" required>
                </div>
                <div class="form-group">
                    <label>No. HP / WhatsApp</label>
                    <input type="text" name="phone" class="form-control" value="<?= esc(old('phone')) ?>" placeholder="081234567890" required>
                </div>
                <div class="grid-2" style="gap:12px;">
                    <div class="form-group">
                        <label>Kata Sandi</label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Sandi</label>
                        <input type="password" name="password_confirm" class="form-control" placeholder="Ulangi sandi" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-accent btn-lg btn-block">Daftar Sekarang</button>
            </form>

            <p style="text-align:center; margin:18px 0 0; font-size:0.88rem; color:var(--text-muted);">
                Sudah memiliki akun? <a href="<?= base_url('/login') ?>" style="color:var(--accent); font-weight:700;">Masuk</a>
            </p>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function toggleOrgField() {
    const val = document.getElementById('accountType').value;
    document.getElementById('orgNameGroup').style.display = (val === 'organizer') ? 'block' : 'none';
}
toggleOrgField();
</script>
<?= $this->endSection() ?>
