<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 font-weight-bold mb-1"><i class="fas fa-shopping-cart text-coffee mr-2"></i>Keranjang Belanja</h1>
            <p class="text-muted mb-0">Periksa kembali menu pilihan Anda sebelum menyelesaikan pesanan.</p>
        </div>
        <a href="<?= site_url('etalase') ?>" class="btn btn-outline-coffee btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Lanjut Belanja
        </a>
    </div>

    <?php if (empty($cart)): ?>
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <i class="fas fa-shopping-basket fa-4x text-muted mb-3"></i>
                <h4 class="font-weight-bold">Keranjang Anda masih kosong</h4>
                <p class="text-muted mb-4">Yuk, pilih kopi hangat atau pastry favorit Anda di etalase Kopi Nusantara!</p>
                <a href="<?= site_url('etalase') ?>" class="btn btn-coffee px-4">
                    <i class="fas fa-coffee mr-2"></i>Lihat Etalase Menu
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <!-- Cart Items -->
            <div class="col-lg-8 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white font-weight-bold">
                        Daftar Item di Keranjang (<?= esc(cart_total_items()) ?> item)
                    </div>
                    <div class="card-body p-0">
                        <form action="<?= site_url('keranjang/update') ?>" method="post" id="cartUpdateForm">
                            <?= csrf_field() ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0 align-middle">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Menu</th>
                                            <th class="text-right">Harga</th>
                                            <th class="text-center" style="width: 120px;">Qty</th>
                                            <th class="text-right">Subtotal</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($cart as $menuId => $item): ?>
                                            <?php $subtotal = (int) $item['price'] * (int) $item['quantity']; ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="<?= esc(menu_image_url($item['image'] ?? null)) ?>" alt="<?= esc($item['name']) ?>" class="rounded mr-3" style="width: 55px; height: 55px; object-fit: cover;">
                                                        <div>
                                                            <a href="<?= site_url('menu/' . (int) $menuId) ?>" class="font-weight-bold text-dark">
                                                                <?= esc($item['name']) ?>
                                                            </a>
                                                            <div class="small text-muted">Stok tersedia: <?= esc($item['stock'] ?? 20) ?></div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-right align-middle"><?= esc(format_rupiah($item['price'])) ?></td>
                                                <td class="text-center align-middle">
                                                    <input type="number" name="quantities[<?= (int) $menuId ?>]" value="<?= (int) $item['quantity'] ?>" min="1" max="<?= max(1, (int) ($item['stock'] ?? 20)) ?>" class="form-control form-control-sm text-center">
                                                </td>
                                                <td class="text-right align-middle font-weight-bold text-coffee"><?= esc(format_rupiah($subtotal)) ?></td>
                                                <td class="text-center align-middle">
                                                    <button type="submit" form="removeForm-<?= (int) $menuId ?>" class="btn btn-outline-danger btn-sm" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                                <span class="small text-muted">Ubah jumlah lalu klik tombol perbarui.</span>
                                <button type="submit" class="btn btn-outline-coffee btn-sm">
                                    <i class="fas fa-sync-alt mr-1"></i> Perbarui Keranjang
                                </button>
                            </div>
                        </form>

                        <!-- Hidden Delete Forms (avoids nested forms) -->
                        <?php foreach ($cart as $menuId => $item): ?>
                            <form id="removeForm-<?= (int) $menuId ?>" action="<?= site_url('keranjang/hapus/' . (int) $menuId) ?>" method="post" class="d-none">
                                <?= csrf_field() ?>
                            </form>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Checkout Box -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-coffee-dark text-white font-weight-bold">
                        <i class="fas fa-receipt mr-2 text-warning"></i>Ringkasan &amp; Checkout
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Item</span>
                            <span class="font-weight-bold"><?= esc(cart_total_items()) ?> pcs</span>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-3 mb-4">
                            <span class="h5 font-weight-bold mb-0">Total Bayar</span>
                            <span class="h5 font-weight-bold text-coffee mb-0"><?= esc(format_rupiah($total)) ?></span>
                        </div>

                        <?php if (session()->get('isLoggedIn') && session()->get('user_role') === 'customer'): ?>
                            <form action="<?= site_url('customer/checkout') ?>" method="post">
                                <?= csrf_field() ?>
                                <div class="form-group">
                                    <label for="order_type" class="small font-weight-bold">Tipe Pemesanan</label>
                                    <select name="order_type" id="order_type" class="form-control" required>
                                        <option value="dine_in" <?= old('order_type') === 'dine_in' ? 'selected' : '' ?>>Dine-In (Makan di Tempat)</option>
                                        <option value="takeaway" <?= old('order_type') === 'takeaway' ? 'selected' : '' ?>>Takeaway (Bawa Pulang)</option>
                                        <option value="delivery" <?= old('order_type') === 'delivery' ? 'selected' : '' ?>>Delivery (Antar ke Alamat)</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="notes" class="small font-weight-bold">Catatan untuk Barista (Opsional)</label>
                                    <textarea name="notes" id="notes" rows="3" class="form-control" placeholder="Contoh: less ice, gula sedikit, atau nomor meja..."><?= esc(old('notes')) ?></textarea>
                                </div>
                                <button type="submit" class="btn btn-coffee btn-block btn-lg font-weight-bold">
                                    <i class="fas fa-check-circle mr-2"></i>Buat Pesanan Sekarang
                                </button>
                            </form>
                        <?php elseif (session()->get('isLoggedIn') && session()->get('user_role') === 'admin'): ?>
                            <div class="alert alert-info small mb-0">
                                <i class="fas fa-info-circle mr-1"></i> Anda sedang masuk sebagai <strong>Admin</strong>. Untuk melakukan checkout sebagai pelanggan, silakan masuk menggunakan akun pelanggan.
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning small">
                                <i class="fas fa-lock mr-1"></i> Silakan masuk atau daftar sebagai pelanggan terlebih dahulu untuk menyelesaikan checkout.
                            </div>
                            <a href="<?= site_url('login') ?>" class="btn btn-coffee btn-block font-weight-bold mb-2">
                                <i class="fas fa-sign-in-alt mr-1"></i> Masuk untuk Checkout
                            </a>
                            <a href="<?= site_url('register') ?>" class="btn btn-outline-coffee btn-block btn-sm">
                                Belum punya akun? Daftar Sekarang
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
