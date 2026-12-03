<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Kelola Data Anggota</h1>
    <a href="<?= base_url('/admin/members/create') ?>" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-user-plus fa-sm mr-1"></i> Tambah Anggota
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <form action="<?= base_url('/admin/members') ?>" method="get" class="form-inline">
            <input type="text" name="q" value="<?= esc($keyword) ?>" class="form-control form-control-sm mr-2" placeholder="Cari nama, email, kode anggota...">
            <button type="submit" class="btn btn-sm btn-primary mr-1"><i class="fas fa-search"></i> Cari</button>
            <?php if ($keyword !== ''): ?>
                <a href="<?= base_url('/admin/members') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 60px;">Foto</th>
                        <th>Kode Anggota</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th style="width: 140px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($members)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data anggota terdaftar.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($members as $member): ?>
                            <tr>
                                <td class="text-center">
                                    <img src="<?= base_url('uploads/members/' . ($member['photo'] ?: 'avatar-member1.png')) ?>" alt="<?= esc($member['name']) ?>" class="avatar-mini">
                                </td>
                                <td><span class="badge badge-primary px-2 py-1"><?= esc((string) ($member['member_code'] ?: '-')) ?></span></td>
                                <td class="font-weight-bold"><?= esc($member['name']) ?></td>
                                <td><?= esc($member['email']) ?></td>
                                <td><?= esc((string) ($member['phone'] ?: '-')) ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('/admin/members/edit/' . (int) $member['id']) ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?= base_url('/admin/members/delete/' . (int) $member['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus data anggota ini?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            <?= $pager->links('members', 'bootstrap_full') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
