<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc(($title ?? 'Invoice Pesanan') . ' | ' . ($store['store_name'] ?? 'ShopEase')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/shopease.css') ?>" rel="stylesheet">
    <style>
        .se-invoice-sheet {
            max-width: 860px;
            margin: 0 auto;
            background: #FFFDF9;
            color: #1C1917;
            border: 1px solid #E5DED4;
            border-radius: 12px;
        }
        @media print {
            body {
                background: #FFFFFF !important;
                padding: 0 !important;
            }
            .se-no-print {
                display: none !important;
            }
            .se-invoice-sheet {
                border: none !important;
                box-shadow: none !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="py-4 px-3">

<?php
$payStatus = (string) ($order['payment_status'] ?? 'unpaid');
$ordStatus = (string) $order['order_status'];
?>

<div class="se-no-print mb-3 mx-auto d-flex justify-content-between align-items-center gap-2" style="max-width: 860px;">
    <a href="<?= esc($backUrl ?? base_url('/orders'), 'attr') ?>" class="btn btn-se-secondary btn-sm">
        <i class="ti ti-arrow-left" aria-hidden="true"></i>
        <span>Kembali ke Detail Pesanan</span>
    </a>
    <button type="button" class="btn btn-se-primary btn-sm" onclick="window.print()">
        <i class="ti ti-printer" aria-hidden="true"></i>
        <span>Cetak / Simpan PDF</span>
    </button>
</div>

<article class="se-invoice-sheet p-4 p-md-5">
    <header class="d-flex flex-wrap justify-content-between align-items-start gap-3 pb-4 mb-4 border-bottom">
        <div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="se-wordmark-rule" aria-hidden="true"></span>
                <span class="fw-bold fs-4" style="font-family: var(--se-font-display);"><?= esc($store['store_name'] ?? 'ShopEase') ?></span>
            </div>
            <div class="small text-muted"><?= esc($store['store_address'] ?? '') ?></div>
            <div class="small text-muted">
                <?= esc($store['store_email'] ?? '') ?> | <span class="se-mono"><?= esc($store['store_phone'] ?? '') ?></span>
            </div>
        </div>
        <div class="text-md-end">
            <h1 class="h4 fw-bold mb-1">INVOICE PESANAN</h1>
            <div class="se-mono fw-semibold"><?= esc($order['order_number']) ?></div>
            <div class="small text-muted">Tanggal: <?= esc(date('d M Y, H:i', strtotime($order['order_date']))) ?> WIB</div>
        </div>
    </header>

    <section class="row g-4 mb-4">
        <div class="col-md-6">
            <h2 class="h6 fw-bold mb-2">Ditagihkan &amp; Dikirim Kepada</h2>
            <div class="fw-semibold"><?= esc($order['recipient_name']) ?></div>
            <div class="small text-muted se-mono"><?= esc($order['recipient_phone']) ?></div>
            <div class="small mt-1"><?= esc($order['shipping_address']) ?></div>
            <div class="small text-muted"><?= esc($order['city']) ?>, <?= esc($order['province']) ?> <?= esc($order['postal_code']) ?></div>
        </div>
        <div class="col-md-6 text-md-end">
            <h2 class="h6 fw-bold mb-2">Status Transaksi</h2>
            <div class="d-flex flex-wrap justify-content-md-end gap-2 mb-2">
                <?= payment_status_badge($payStatus) ?>
                <?= order_status_badge($ordStatus) ?>
            </div>
            <div class="small text-muted">Metode: <strong><?= esc($order['payment_method'] ?? 'Transfer Bank Manual') ?></strong></div>
            <div class="small text-muted">Layanan Kirim: <strong><?= esc(ucfirst((string) ($order['shipping_service'] ?? 'reguler'))) ?></strong></div>
            <?php if (! empty($order['courier']) || ! empty($order['tracking_number'])) : ?>
                <div class="small text-muted">Resi: <span class="se-mono fw-semibold"><?= esc(($order['courier'] ?? '') . ' ' . ($order['tracking_number'] ?? '')) ?></span></div>
            <?php endif ?>
        </div>
    </section>

    <section class="table-responsive mb-4">
        <table class="table align-middle mb-0">
            <thead>
            <tr>
                <th>Produk</th>
                <th class="text-end">Harga Satuan</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Subtotal</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($order['items'] as $item) : ?>
                <tr>
                    <td class="fw-medium"><?= esc($item['product_name']) ?></td>
                    <td class="text-end se-price"><?= format_rupiah($item['price']) ?></td>
                    <td class="text-center se-mono"><?= (int) $item['quantity'] ?></td>
                    <td class="text-end se-price"><?= format_rupiah($item['subtotal']) ?></td>
                </tr>
            <?php endforeach ?>
            </tbody>
            <tfoot>
            <tr>
                <td colspan="3" class="text-end text-muted">Subtotal Produk</td>
                <td class="text-end se-price"><?= format_rupiah($order['subtotal']) ?></td>
            </tr>
            <tr>
                <td colspan="3" class="text-end text-muted">Ongkos Kirim (<?= esc(ucfirst((string) ($order['shipping_service'] ?? 'reguler'))) ?>)</td>
                <td class="text-end se-price"><?= format_rupiah($order['shipping_cost']) ?></td>
            </tr>
            <tr>
                <td colspan="3" class="text-end fw-bold fs-6">Total Pembayaran</td>
                <td class="text-end se-price fs-5 fw-bold" style="color: var(--se-accent-ink);"><?= format_rupiah($order['total']) ?></td>
            </tr>
            </tfoot>
        </table>
    </section>

    <?php if (! empty($order['notes'])) : ?>
        <div class="se-subtle-box p-3 small mb-4">
            <strong>Catatan Pembeli:</strong> <?= esc($order['notes']) ?>
        </div>
    <?php endif ?>

    <footer class="pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
        <div>Dokumen ini diterbitkan secara elektronik oleh <?= esc($store['store_name'] ?? 'ShopEase') ?> dan sah tanpa tanda tangan basah.</div>
        <div class="se-mono">Dicetak: <?= date('d M Y H:i') ?> WIB</div>
    </footer>
</article>

</body>
</html>
