<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Detail Pesanan: <?= esc($order['order_code']) ?></h1>
    <a href="<?= site_url('admin/orders') ?>" class="btn btn-sm btn-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Rincian Item Pesanan</h6>
                <?= order_status_badge($order['status']) ?>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Menu</th>
                                <th class="text-right">Harga Satuan</th>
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
                                            <span class="font-weight-bold"><?= esc($item['menu_name'] ?? 'Menu Terhapus') ?></span>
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
        <!-- Customer Info -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Pelanggan &amp; Pesanan</h6>
            </div>
            <div class="card-body small">
                <p class="mb-2"><strong>Pelanggan:</strong> <?= esc($order['customer_name'] ?? '-') ?></p>
                <p class="mb-2"><strong>Email:</strong> <?= esc($order['customer_email'] ?? '-') ?></p>
                <p class="mb-2"><strong>Telepon:</strong> <?= esc($order['customer_phone'] ?? '-') ?></p>
                <p class="mb-2"><strong>Alamat:</strong> <?= esc($order['customer_address'] ?? '-') ?></p>
                <hr>
                <p class="mb-2"><strong>Tipe Pesanan:</strong> <?= esc(order_type_label($order['order_type'])) ?></p>
                <p class="mb-2"><strong>Waktu Pesan:</strong> <?= esc($order['created_at']) ?></p>
                <p class="mb-0"><strong>Catatan:</strong> <?= esc($order['notes'] ?? 'Tidak ada catatan') ?></p>
            </div>
        </div>

        <!-- Update Status -->
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Perbarui Status Pesanan</h6>
            </div>
            <div class="card-body">
                <form action="<?= site_url('admin/orders/status/' . (int) $order['id']) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="status" class="small font-weight-bold">Status Saat Ini</label>
                        <select name="status" id="status" class="form-control">
                            <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Menunggu (Pending)</option>
                            <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Sedang Diproses (Processing)</option>
                            <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>Selesai (Completed)</option>
                            <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Dibatalkan (Cancelled)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-coffee btn-block">
                        <i class="fas fa-sync-alt mr-1"></i> Simpan Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
