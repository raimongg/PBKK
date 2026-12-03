<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Selamat Datang, <?= esc(session()->get('user_name')) ?>!</h1>
        <p class="small text-muted mb-0">Pantau status pesanan kopi favorit Anda di sini.</p>
    </div>
    <a href="<?= site_url('etalase') ?>" class="btn btn-sm btn-coffee shadow-sm">
        <i class="fas fa-coffee mr-1"></i> Pesan Menu Baru
    </a>
</div>

<!-- Customer Summary Cards -->
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Pesanan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= esc($totalOrders) ?> Transaksi</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-receipt fa-2x text-gray-300"></i>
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
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Sedang Berjalan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= esc($activeOrders) ?> Pesanan</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-hourglass-half fa-2x text-gray-300"></i>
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
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Pesanan Selesai</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= esc($completedOrders) ?> Pesanan</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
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
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Belanja</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= esc(format_rupiah($totalSpent)) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-wallet fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Pesanan Terbaru Saya</h6>
        <a href="<?= site_url('customer/orders') ?>" class="btn btn-sm btn-outline-primary">Semua Riwayat</a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($recentOrders)): ?>
            <div class="text-center py-5">
                <i class="fas fa-mug-hot fa-3x text-gray-300 mb-3"></i>
                <p class="text-muted mb-3">Anda belum pernah membuat pesanan.</p>
                <a href="<?= site_url('etalase') ?>" class="btn btn-coffee btn-sm">Mulai Pesan Sekarang</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Tipe</th>
                            <th class="text-right">Total</th>
                            <th>Status</th>
                            <th>Waktu Pesan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td class="font-weight-bold"><?= esc($order['order_code']) ?></td>
                                <td><?= esc(order_type_label($order['order_type'])) ?></td>
                                <td class="text-right font-weight-bold"><?= esc(format_rupiah($order['total_amount'])) ?></td>
                                <td><?= order_status_badge($order['status']) ?></td>
                                <td class="small text-muted"><?= esc($order['created_at']) ?></td>
                                <td class="text-center">
                                    <a href="<?= site_url('customer/orders/detail/' . (int) $order['id']) ?>" class="btn btn-sm btn-info">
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
