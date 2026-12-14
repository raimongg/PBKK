<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?= esc($title) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @media print { .no-print { display: none !important; } }
  </style>
</head>
<body class="p-4">
<div class="container">
  <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
    <div>
      <h1 class="h4 fw-bold mb-1">LAPORAN TRANSAKSI - MANGANREK (FOODORDER)</h1>
      <div class="small text-muted">Periode: <?= esc($filters['start_date']) ?> s/d <?= esc($filters['end_date']) ?> | Dicetak: <?= date('d M Y, H:i') ?> WIB</div>
    </div>
    <button onclick="window.print()" class="btn btn-dark btn-sm no-print">Cetak / Simpan PDF</button>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-3"><div class="border rounded p-2"><div class="small text-muted">Pendapatan Lunas</div><div class="fw-bold"><?= format_rupiah($paidRevenue) ?></div></div></div>
    <div class="col-3"><div class="border rounded p-2"><div class="small text-muted">Total Transaksi</div><div class="fw-bold"><?= (int) $totalOrders ?></div></div></div>
    <div class="col-3"><div class="border rounded p-2"><div class="small text-muted">Rata-Rata</div><div class="fw-bold"><?= format_rupiah($avgOrder) ?></div></div></div>
    <div class="col-3"><div class="border rounded p-2"><div class="small text-muted">Porsi Terjual</div><div class="fw-bold"><?= (int) $totalQty ?></div></div></div>
  </div>

  <table class="table table-bordered table-sm small">
    <thead class="table-light">
      <tr>
        <th>No</th>
        <th>Kode Pesanan</th>
        <th>Tanggal</th>
        <th>Customer</th>
        <th>Tipe</th>
        <th>Metode</th>
        <th>Bayar</th>
        <th>Status</th>
        <th class="text-end">Total</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1; foreach ($orders as $o): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= esc($o['kode_pesanan']) ?></td>
          <td><?= date('d/m/Y H:i', strtotime((string) $o['created_at'])) ?></td>
          <td><?= esc($o['customer_nama']) ?></td>
          <td><?= esc(order_type_label($o['tipe_pesanan'])) ?></td>
          <td><?= esc(payment_method_label($o['metode_pembayaran'])) ?></td>
          <td><?= $o['status_pembayaran'] === 'lunas' ? 'Lunas' : 'Belum Bayar' ?></td>
          <td><?= esc(ucfirst($o['status_pesanan'])) ?></td>
          <td class="text-end"><?= format_rupiah($o['total_harga']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
