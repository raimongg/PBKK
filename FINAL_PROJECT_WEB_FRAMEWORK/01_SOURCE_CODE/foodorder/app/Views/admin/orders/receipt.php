<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?= esc($title) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f6f7f5; color: #141a16; font-family: 'JetBrains Mono', 'Courier New', monospace; }
    .receipt { max-width: 380px; margin: 24px auto; background: #fcfdfb; padding: 24px; border: 1px dashed #94a3b8; border-radius: 10px; }
    @media print { .no-print { display: none !important; } body { background: #fff; } .receipt { margin: 0; border: none; max-width: 100%; } }
  </style>
</head>
<body>
<div class="receipt">
  <div class="text-center mb-3">
    <div class="fw-bold fs-5">MANGANREK (FOODORDER)</div>
    <div class="small">Jl. Tunjungan Kuliner No. 18, Surabaya</div>
    <div class="small">Telp: (031) 555-0199</div>
    <hr class="my-2">
  </div>

  <div class="small mb-2">
    <div class="d-flex justify-content-between"><span>No. Nota</span><strong><?= esc($order['kode_pesanan']) ?></strong></div>
    <div class="d-flex justify-content-between"><span>Tanggal</span><span><?= date('d/m/Y H:i', strtotime((string) $order['created_at'])) ?></span></div>
    <div class="d-flex justify-content-between"><span>Customer</span><span><?= esc($order['customer_nama']) ?></span></div>
    <div class="d-flex justify-content-between"><span>Tipe</span><span><?= esc(order_type_label($order['tipe_pesanan'])) ?></span></div>
    <?php if (! empty($order['nomor_meja'])): ?>
      <div class="d-flex justify-content-between"><span>Meja</span><span><?= esc($order['nomor_meja']) ?></span></div>
    <?php endif; ?>
    <div class="d-flex justify-content-between"><span>Kasir</span><span><?= esc($order['handler_nama'] ?: '-') ?></span></div>
  </div>

  <hr class="my-2">

  <div class="small">
    <?php foreach ($items as $item): ?>
      <div class="mb-2">
        <div class="fw-bold"><?= esc($item['nama_menu_snapshot']) ?></div>
        <div class="d-flex justify-content-between">
          <span><?= (int) $item['qty'] ?> x <?= format_rupiah($item['harga_satuan']) ?></span>
          <span><?= format_rupiah($item['subtotal']) ?></span>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <hr class="my-2">

  <?php if ((float) ($order['ongkir'] ?? 0) > 0): ?>
    <div class="small d-flex justify-content-between"><span>Ongkir</span><span><?= format_rupiah($order['ongkir']) ?></span></div>
  <?php endif; ?>
  <?php if ((float) ($order['diskon'] ?? 0) > 0): ?>
    <div class="small d-flex justify-content-between"><span>Diskon (<?= esc($order['voucher_code']) ?>)</span><span>-<?= format_rupiah($order['diskon']) ?></span></div>
  <?php endif; ?>
  <div class="d-flex justify-content-between fw-bold fs-6 mb-1">
    <span>TOTAL</span>
    <span><?= format_rupiah($order['total_harga']) ?></span>
  </div>
  <div class="small d-flex justify-content-between">
    <span>Pembayaran</span>
    <span><?= esc(payment_method_label($order['metode_pembayaran'])) ?> (<?= $order['status_pembayaran'] === 'lunas' ? 'LUNAS' : 'BELUM BAYAR' ?>)</span>
  </div>

  <hr class="my-3">
  <div class="text-center small">
    Matur nuwun telah memesan di ManganRek.<br>Satu restoran, banyak cita rasa dunia.
  </div>

  <div class="text-center mt-4 no-print d-flex gap-2 justify-content-center">
    <button onclick="window.print()" class="btn btn-dark btn-sm px-3">Cetak Struk</button>
    <button onclick="window.close()" class="btn btn-outline-secondary btn-sm px-3">Tutup</button>
  </div>
</div>
</body>
</html>
