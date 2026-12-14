<?php $pageHeading = 'Dashboard Ringkasan'; ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<!-- KPI Cards (Tabular Mono Numbers, Crisp 1px Surface) -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="fo-surface p-3 h-100 d-flex align-items-center justify-content-between gap-2">
      <div>
        <div class="small text-muted fw-semibold">Total Omzet (Lunas)</div>
        <div class="fs-5 fo-mono fw-bold text-dark mt-1"><?= format_rupiah($totalRevenue) ?></div>
        <div class="small text-brand fo-mono mt-1">Hari ini: <?= format_rupiah($todayRevenue) ?></div>
      </div>
      <div class="fo-kpi-icon fo-badge-accent"><i class="ti ti-cash"></i></div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="fo-surface p-3 h-100 d-flex align-items-center justify-content-between gap-2">
      <div>
        <div class="small text-muted fw-semibold">Pesanan Aktif</div>
        <div class="fs-4 fo-mono fw-bold text-dark mt-1"><?= (int) $activeOrders ?></div>
        <div class="small text-muted fo-mono mt-1">Total: <?= (int) $totalOrders ?> pesanan</div>
      </div>
      <div class="fo-kpi-icon fo-badge-warning"><i class="ti ti-hourglass"></i></div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="fo-surface p-3 h-100 d-flex align-items-center justify-content-between gap-2">
      <div>
        <div class="small text-muted fw-semibold">Daftar Menu</div>
        <div class="fs-4 fo-mono fw-bold text-dark mt-1"><?= (int) $totalMenus ?></div>
        <div class="small text-muted mt-1">Dalam <span class="fo-mono"><?= (int) $totalCategories ?></span> kategori</div>
      </div>
      <div class="fo-kpi-icon fo-badge-info"><i class="ti ti-tools-kitchen-2"></i></div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="fo-surface p-3 h-100 d-flex align-items-center justify-content-between gap-2">
      <div>
        <div class="small text-muted fw-semibold">Pelanggan Terdaftar</div>
        <div class="fs-4 fo-mono fw-bold text-dark mt-1"><?= (int) $totalCustomers ?></div>
        <div class="small text-muted mt-1">Role Customer aktif</div>
      </div>
      <div class="fo-kpi-icon fo-badge-neutral"><i class="ti ti-users"></i></div>
    </div>
  </div>
</div>

<!-- Chart & Status Breakdown -->
<div class="row g-4 mb-4">
  <div class="col-lg-8">
    <div class="fo-surface p-4 h-100">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h2 class="h6 fw-bold mb-0">Grafik Pendapatan 7 Hari Terakhir</h2>
          <div class="small text-muted">Transaksi berstatus lunas dan tidak dibatalkan</div>
        </div>
        <a href="<?= site_url('admin/reports') ?>" class="btn btn-sm btn-outline-brand">Lihat Laporan</a>
      </div>
      <div style="height: 260px;">
        <canvas id="revenueChart"></canvas>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="fo-surface p-4 h-100">
      <h2 class="h6 fw-bold mb-3">Ringkasan Status Pesanan</h2>
      <div class="d-flex flex-column gap-2">
        <?php foreach ($statusCounts as $st => $cnt): ?>
          <?php $meta = order_status_meta($st); ?>
          <a href="<?= site_url('admin/orders?status=' . $st) ?>" class="d-flex align-items-center justify-content-between p-2 rounded bg-light border text-decoration-none text-dark">
            <span class="small fw-semibold d-flex align-items-center gap-2"><i class="ti <?= $meta['icon'] ?> text-brand"></i><?= esc($meta['label']) ?></span>
            <span class="fo-badge fo-badge-neutral fo-mono"><?= (int) $cnt ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<!-- Recent Orders & Low Stock -->
<div class="row g-4">
  <div class="col-lg-8">
    <div class="fo-surface p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 fw-bold mb-0">Pesanan Terbaru</h2>
        <a href="<?= site_url('admin/orders') ?>" class="small text-brand fw-semibold text-decoration-none">Kelola Semua</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
          <thead>
            <tr>
              <th>Kode</th>
              <th>Customer</th>
              <th>Total</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($recentOrders)): ?>
              <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
            <?php else: ?>
              <?php foreach ($recentOrders as $order): ?>
                <tr>
                  <td class="fo-mono fw-bold"><?= esc($order['kode_pesanan']) ?></td>
                  <td>
                    <div class="fw-semibold"><?= esc($order['customer_nama']) ?></div>
                    <div class="text-muted fo-mono" style="font-size:0.75rem;"><?= date('d M H:i', strtotime((string) $order['created_at'])) ?></div>
                  </td>
                  <td class="fo-mono fw-semibold"><?= format_rupiah($order['total_harga']) ?></td>
                  <td><?= order_status_badge($order['status_pesanan']) ?></td>
                  <td class="text-end">
                    <a href="<?= site_url('admin/orders/' . $order['id']) ?>" class="btn btn-sm btn-ghost">Proses</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="fo-surface p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 fw-bold mb-0"><i class="ti ti-alert-triangle text-brand me-1"></i>Stok Menipis (&le; 10)</h2>
        <?php if (session()->get('user_role') === 'admin'): ?>
          <a href="<?= site_url('admin/menus') ?>" class="small text-brand fw-semibold text-decoration-none">Atur Stok</a>
        <?php endif; ?>
      </div>
      <?php if (empty($lowStockMenus)): ?>
        <div class="text-center text-muted small py-4">
          <i class="ti ti-circle-check text-brand fs-2 d-block mb-1"></i>
          Semua stok menu dalam kondisi aman.
        </div>
      <?php else: ?>
        <div class="list-group list-group-flush">
          <?php foreach ($lowStockMenus as $m): ?>
            <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
              <div>
                <div class="fw-semibold small"><?= esc($m['nama_menu']) ?></div>
                <div class="text-muted" style="font-size:0.75rem;"><?= esc($m['nama_kategori']) ?></div>
              </div>
              <span class="fo-badge <?= (int) $m['stok'] === 0 ? 'fo-badge-danger' : 'fo-badge-warning' ?> fo-mono">
                Sisa <?= (int) $m['stok'] ?>
              </span>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
  (function () {
    const ctx = document.getElementById('revenueChart');
    if (!ctx || typeof Chart === 'undefined') return;

    function getThemeColors() {
      const dark = document.documentElement.getAttribute('data-theme') === 'dark';
      return {
        bar: dark ? '#2ca870' : '#1b6b48',
        grid: dark ? 'rgba(157, 176, 164, 0.14)' : 'rgba(20, 26, 22, 0.08)',
        tick: dark ? '#9db0a4' : '#526057'
      };
    }

    const palette = getThemeColors();
    const chart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: <?= json_encode($chartLabels) ?>,
        datasets: [{
          label: 'Pendapatan (Rp)',
          data: <?= json_encode($chartValues) ?>,
          backgroundColor: palette.bar,
          borderRadius: 6,
          maxBarThickness: 40
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: (item) => 'Rp ' + Number(item.raw).toLocaleString('id-ID')
            }
          }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { color: palette.tick }
          },
          y: {
            beginAtZero: true,
            grid: { color: palette.grid },
            ticks: {
              color: palette.tick,
              callback: (v) => 'Rp ' + Number(v).toLocaleString('id-ID')
            }
          }
        }
      }
    });

    window.addEventListener('fo:themechange', function () {
      const next = getThemeColors();
      chart.data.datasets[0].backgroundColor = next.bar;
      chart.options.scales.x.ticks.color = next.tick;
      chart.options.scales.y.ticks.color = next.tick;
      chart.options.scales.y.grid.color = next.grid;
      chart.update();
    });
  })();
</script>
<?= $this->endSection() ?>
