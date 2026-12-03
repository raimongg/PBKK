<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Struk Pesanan: <?= esc($order['order_code']) ?></h1>
    <a href="<?= site_url('customer/orders') ?>" class="btn btn-sm btn-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Riwayat
    </a>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Item yang Dipesan</h6>
                <?= order_status_badge($order['status']) ?>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Menu</th>
                                <th class="text-right">Harga</th>
                                <th class="text-center">Qty</th>
                                <th class="text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['items'] as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="<?= esc(menu_image_url($item['menu_image'] ?? null)) ?>" alt="<?= esc($item['menu_name'] ?? '') ?>" class="rounded mr-3" style="width: 48px; height: 48px; object-fit: cover;">
                                            <span class="font-weight-bold"><?= esc($item['menu_name'] ?? 'Menu') ?></span>
                                        </div>
                                    </td>
                                    <td class="text-right align-middle"><?= esc(format_rupiah($item['price'])) ?></td>
                                    <td class="text-center align-middle"><?= esc($item['quantity']) ?></td>
                                    <td class="text-right align-middle font-weight-bold"><?= esc(format_rupiah($item['subtotal'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="bg-light">
                                <th colspan="3" class="text-right h5 font-weight-bold mb-0">Total Pembayaran</th>
                                <th class="text-right h5 font-weight-bold text-primary mb-0"><?= esc(format_rupiah($order['total_amount'])) ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Ringkasan Pesanan</h6>
            </div>
            <div class="card-body small">
                <p class="mb-2"><strong>Kode Pesanan:</strong><br><?= esc($order['order_code']) ?></p>
                <p class="mb-2"><strong>Status:</strong><br><?= order_status_badge($order['status']) ?></p>
                <p class="mb-2"><strong>Tipe Pesanan:</strong><br><?= esc(order_type_label($order['order_type'])) ?></p>
                <p class="mb-2"><strong>Tanggal Pesan:</strong><br><?= esc($order['created_at']) ?></p>
                <p class="mb-0"><strong>Catatan Barista:</strong><br><?= esc($order['notes'] ?? 'Tidak ada catatan') ?></p>
            </div>
            <div class="card-footer bg-white">
                <a href="<?= site_url('etalase') ?>" class="btn btn-coffee btn-block btn-sm">
                    <i class="fas fa-coffee mr-1"></i> Pesan Menu Lainnya
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
