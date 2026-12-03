<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Kelola Pengguna</h1>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Pengguna Terdaftar</h6>
        <form action="<?= base_url('admin/users') ?>" method="get" class="form-inline mt-2 mt-sm-0">
            <input type="text" name="q" class="form-control form-control-sm mr-2"
                   placeholder="Cari nama / email..." value="<?= esc($keyword ?? '', 'attr') ?>">
            <button type="submit" class="btn btn-sm btn-primary">
                <i class="fas fa-search"></i>
            </button>
            <?php if (! empty($keyword)): ?>
                <a href="<?= base_url('admin/users') ?>" class="btn btn-sm btn-outline-secondary ml-1">Reset</a>
            <?php endif; ?>
        </form>
    </div>
    <div class="card-body">
        <?php if (empty($users)): ?>
            <p class="text-center text-muted my-4">Tidak ada pengguna ditemukan.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th width="60">#</th>
                            <th>Pengguna</th>
                            <th>Email</th>
                            <th width="110" class="text-center">Role</th>
                            <th width="120" class="text-center">Artikel</th>
                            <th width="140">Terdaftar</th>
                            <th width="100" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $index => $user): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if (! empty($user['avatar']) && is_file(FCPATH . 'uploads/avatars/' . $user['avatar'])): ?>
                                            <img src="<?= base_url('uploads/avatars/' . rawurlencode($user['avatar'])) ?>"
                                                 class="avatar-circle mr-2" alt="<?= esc($user['name']) ?>">
                                        <?php else: ?>
                                            <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center font-weight-bold mr-2" style="width:34px;height:34px;font-size:0.85rem;">
                                                <?= esc(strtoupper(substr($user['name'], 0, 1))) ?>
                                            </div>
                                        <?php endif; ?>
                                        <span class="font-weight-bold text-dark"><?= esc($user['name']) ?></span>
                                    </div>
                                </td>
                                <td><?= esc($user['email']) ?></td>
                                <td class="text-center">
                                    <span class="badge badge-<?= $user['role'] === 'admin' ? 'primary' : 'info' ?> text-uppercase px-2 py-1">
                                        <?= esc($user['role']) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-light border"><?= esc((string) $user['article_count']) ?> artikel</span>
                                </td>
                                <td class="small text-muted">
                                    <?= esc(date('d M Y', strtotime($user['created_at']))) ?>
                                </td>
                                <td class="text-center">
                                    <?php if ((int) $user['id'] === (int) session()->get('user_id')): ?>
                                        <span class="badge badge-secondary">Akun Anda</span>
                                    <?php else: ?>
                                        <form action="<?= base_url('admin/users/delete/' . $user['id']) ?>" method="post"
                                              onsubmit="return confirm('Hapus pengguna ini beserta seluruh artikelnya?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus Pengguna">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
