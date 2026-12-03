<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Dashboard Kopi Nusantara</h1>
    <a href="<?= site_url('admin/menus/create') ?>" class="btn btn-sm btn-coffee shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Tambah Menu Baru
    </a>
</div>

<!-- 4 KPI Cards -->
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Menu</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= esc($totalMenus) ?> Item</div>
                        <small class="text-muted"><?= esc($totalCategories) ?> Kategori</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-coffee fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pesanan Masuk</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= esc($totalOrders) ?> Pesanan</div>
                        <small class="text-muted"><?= esc($pendingOrders) ?> menunggu diproses</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-receipt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Omzet</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= esc(format_rupiah($totalRevenue)) ?></div>
                        <small class="text-muted">Pesanan aktif &amp; selesai</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-coins fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Pelanggan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= esc($totalCustomers) ?> Orang</div>
                        <small class="text-muted">Akun terdaftar</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders Table -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Pesanan Terbaru</h6>
        <a href="<?= site_url('admin/orders') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua Pesanan</a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($recentOrders)): ?>
            <p class="text-center text-muted py-4 mb-0">Belum ada pesanan masuk.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tipe</th>
                            <th class="text-right">Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td class="font-weight-bold"><?= esc($order['order_code']) ?></td>
                                <td><?= esc($order['customer_name'] ?? '-') ?></td>
                                <td><?= esc(order_type_label($order['order_type'])) ?></td>
                                <td class="text-right font-weight-bold"><?= esc(format_rupiah($order['total_amount'])) ?></td>
                                <td><?= order_status_badge($order['status']) ?></td>
                                <td class="small text-muted"><?= esc($order['created_at']) ?></td>
                                <td class="text-center">
                                    <a href="<?= site_url('admin/orders/detail/' . (int) $order['id']) ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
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
