<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="section">
    <div class="container" style="max-width:520px;">
        <div class="card card-body" style="padding:30px;">
            <div style="text-align:center; margin-bottom:22px;">
                <span class="badge badge-primary" style="margin-bottom:8px;">TIKETIN 4-Role Portal</span>
                <h1 style="margin:0 0 6px; font-size:1.55rem;">Masuk ke Akun TIKETIN</h1>
                <p style="margin:0; font-size:0.88rem; color:var(--text-muted);">Satu pintu login untuk Customer, Event Organizer, Admin, dan Ticket Officer.</p>
            </div>

            <form action="<?= base_url('/login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label>Alamat Email</label>
                    <input type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" placeholder="nama@tiketin.id" required autofocus>
                </div>
                <div class="form-group">
                    <label>Kata Sandi</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary btn-lg btn-block">Masuk Sekarang</button>
            </form>

            <div style="margin-top:20px; padding:14px; border-radius:12px; background:#f8fafc; border:1px dashed var(--border); font-size:0.82rem;">
                <strong style="display:block; margin-bottom:8px; color:var(--text-main);">Akun Demo 4 Peran (Sesuai Diagram Alur):</strong>
                <div style="display:flex; justify-content:space-between; margin-bottom:5px;">
                    <span><strong>Customer</strong> (Pembeli):</span>
                    <code>budi@tiketin.id / user123</code>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:5px;">
                    <span><strong>Organizer</strong> (Promotor Event):</span>
                    <code>organizer@tiketin.id / organizer123</code>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:5px;">
                    <span><strong>Admin</strong> (Pengelola Sistem):</span>
                    <code>admin@tiketin.id / admin123</code>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <span><strong>Ticket Officer</strong> (Scan QR Lokasi):</span>
                    <code>officer@tiketin.id / officer123</code>
                </div>
            </div>

            <p style="text-align:center; margin:18px 0 0; font-size:0.88rem; color:var(--text-muted);">
                Belum punya akun? <a href="<?= base_url('/register') ?>" style="color:var(--accent); font-weight:700;">Daftar sebagai Customer / Organizer</a>
            </p>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
