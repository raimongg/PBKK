<!-- Modal Payment Gateway Demo (QRIS, Virtual Account Bank, E-Wallet) -->
<div class="modal fade" id="demoPaymentModal" tabindex="-1" aria-labelledby="demoPayTitle" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 470px;">
    <div class="modal-content overflow-hidden">
      <!-- Header bergaya Midtrans Snap -->
      <div class="fo-pay-header px-4 py-3 d-flex justify-content-between align-items-center">
        <div>
          <div class="d-flex align-items-center gap-2">
            <span class="fw-bold fo-display" style="font-size: 1rem;">ManganRek Pay</span>
            <span class="fo-pay-demo-pill">DEMO GATEWAY</span>
          </div>
          <div id="demoPaySubtitle" class="small opacity-75 fo-mono" style="font-size: 0.74rem;">Ref: -</div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      <!-- Ringkasan Nominal & Countdown -->
      <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center bg-light">
        <div>
          <div class="text-muted" style="font-size: 0.74rem;">Total Pembayaran</div>
          <div id="demoPayAmount" class="fs-4 fw-bold fo-mono text-brand lh-sm">Rp 0</div>
        </div>
        <div class="text-end">
          <div class="text-muted" style="font-size: 0.72rem;">Selesaikan dalam</div>
          <div id="demoPayTimer" class="fo-badge fo-badge-warning fo-mono"><i class="ti ti-clock"></i>15:00</div>
        </div>
      </div>

      <!-- Tab Switcher Metode Online (QRIS / Transfer Bank / E-Wallet) -->
      <div class="px-4 pt-3">
        <div class="fo-pay-tabs" role="tablist" aria-label="Pilih kanal pembayaran">
          <button type="button" class="fo-pay-tab" data-demo-tab="qris">
            <i class="ti ti-qrcode"></i><span>QRIS</span>
          </button>
          <button type="button" class="fo-pay-tab" data-demo-tab="transfer">
            <i class="ti ti-building-bank"></i><span>Transfer VA</span>
          </button>
          <button type="button" class="fo-pay-tab" data-demo-tab="ewallet">
            <i class="ti ti-device-mobile"></i><span>E-Wallet</span>
          </button>
        </div>
      </div>

      <div class="modal-body px-4 pt-3 pb-4">
        <!-- 1. PANEL QRIS -->
        <div id="demoPanelQris" class="demo-pay-panel">
          <div class="fo-qris-card text-center">
            <div class="d-flex justify-content-between align-items-center pb-2 mb-2 border-bottom">
              <span class="fw-bold tracking-tight" style="color:#141a16; letter-spacing: 0.04em; font-family: var(--font-display);">QRIS</span>
              <span class="small" style="color:#526057; font-size:0.72rem;">QR Code Standar Nasional</span>
            </div>
            <div class="fw-bold small" style="color:#141a16;">MANGANREK FOODORDER</div>
            <div class="fo-mono mb-2" style="color:#526057; font-size:0.7rem;">NMID: ID1026000018089</div>

            <div id="demoQrisCanvas" class="fo-qr-frame mx-auto my-2" aria-label="Kode QRIS Pembayaran"></div>

            <div class="small mt-2" style="color:#526057; font-size:0.74rem;">
              Scan menggunakan GoPay, OVO, DANA, ShopeePay, BCA Mobile, Livin', BRImo, atau m-Banking lainnya.
            </div>
          </div>
        </div>

        <!-- 2. PANEL TRANSFER BANK (VIRTUAL ACCOUNT) -->
        <div id="demoPanelTransfer" class="demo-pay-panel d-none">
          <div class="small fw-semibold mb-2 text-muted">Pilih Bank Tujuan Virtual Account:</div>
          <div class="row g-2 mb-3">
            <?php
              $banks = [
                  'bca_va'     => ['BCA', 'Virtual Account'],
                  'bni_va'     => ['BNI', 'Virtual Account'],
                  'bri_va'     => ['BRI', 'BRIVA'],
                  'echannel'   => ['Mandiri', 'Bill Payment'],
                  'permata_va' => ['Permata', 'Virtual Account'],
                  'cimb_va'    => ['CIMB Niaga', 'Virtual Account'],
              ];
            ?>
            <?php foreach ($banks as $code => [$bankName, $sub]): ?>
              <div class="col-4">
                <button type="button" class="fo-channel-btn w-100" data-demo-bank="<?= $code ?>">
                  <strong class="d-block small"><?= $bankName ?></strong>
                  <span style="font-size:0.68rem;" class="text-muted"><?= $sub ?></span>
                </button>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="p-3 rounded border bg-light mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span id="demoVaBankLabel" class="small fw-bold text-dark">BCA Virtual Account</span>
              <span class="fo-badge fo-badge-neutral fo-mono" style="font-size:0.68rem;">Otomatis</span>
            </div>

            <div id="demoMandiriBillerRow" class="d-none mb-2">
              <div class="text-muted" style="font-size:0.72rem;">Kode Perusahaan (Biller Code)</div>
              <div class="fo-mono fw-bold text-dark">70012</div>
            </div>

            <div class="text-muted" style="font-size:0.72rem;" id="demoVaNumberCaption">Nomor Virtual Account</div>
            <div class="d-flex align-items-center justify-content-between gap-2 mt-1">
              <code id="demoVaNumber" class="fs-6 fw-bold fo-mono text-brand bg-transparent p-0">39010812000000</code>
              <button type="button" id="btnCopyDemoVa" class="btn btn-sm btn-outline-brand px-2 py-1" style="min-height:auto;">
                <i class="ti ti-copy"></i><span>Salin</span>
              </button>
            </div>
          </div>

          <div class="small text-muted" style="font-size:0.76rem;">
            <div class="fw-semibold text-dark mb-1">Panduan Singkat:</div>
            <ol class="ps-3 mb-0">
              <li>Buka m-Banking / ATM bank pilihan Anda, pilih menu <strong>Transfer Virtual Account</strong>.</li>
              <li>Masukkan nomor VA di atas dan pastikan penerima <strong>ManganRek FoodOrder</strong>.</li>
              <li>Selesaikan transfer sesuai nominal, atau klik tombol simulasi di bawah.</li>
            </ol>
          </div>
        </div>

        <!-- 3. PANEL E-WALLET -->
        <div id="demoPanelEwallet" class="demo-pay-panel d-none">
          <div class="small fw-semibold mb-2 text-muted">Pilih Aplikasi E-Wallet:</div>
          <div class="row g-2 mb-3">
            <?php
              $wallets = [
                  'gopay'     => ['GoPay', 'Scan QR / Deep Link'],
                  'shopeepay' => ['ShopeePay', 'Scan QR / Aplikasi'],
                  'dana'      => ['DANA', 'Saldo DANA'],
                  'ovo'       => ['OVO', 'Push Notifikasi HP'],
              ];
            ?>
            <?php foreach ($wallets as $wCode => [$wName, $wSub]): ?>
              <div class="col-6">
                <button type="button" class="fo-channel-btn w-100 text-start px-3" data-demo-wallet="<?= $wCode ?>">
                  <strong class="d-block small"><?= $wName ?></strong>
                  <span style="font-size:0.7rem;" class="text-muted"><?= $wSub ?></span>
                </button>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="p-3 rounded border bg-light text-center">
            <div class="small fw-bold text-dark mb-1" id="demoWalletLabel">Bayar dengan GoPay</div>
            <div class="small text-muted mb-2" style="font-size:0.74rem;">
              Nomor terdaftar: <span id="demoWalletPhone" class="fo-mono fw-semibold text-dark">0812xxxx</span>
            </div>
            <div id="demoWalletQrCanvas" class="fo-qr-frame fo-qr-frame-sm mx-auto my-2" aria-label="Kode QR E-Wallet"></div>
            <div class="small text-muted" style="font-size:0.73rem;">
              Scan QR melalui aplikasi <strong id="demoWalletNameInline">GoPay</strong> atau klik tombol simulasi di bawah untuk konfirmasi instan.
            </div>
          </div>
        </div>

        <!-- 4. STATE SUKSES -->
        <div id="demoPanelSuccess" class="demo-pay-panel d-none text-center py-3">
          <div class="fo-pay-success-icon mx-auto mb-3">
            <i class="ti ti-circle-check"></i>
          </div>
          <h3 class="h5 fw-bold mb-1">Pembayaran Berhasil!</h3>
          <p id="demoSuccessDesc" class="small text-muted mb-3">Status pembayaran telah diperbarui menjadi Lunas.</p>
          <div class="fo-badge fo-badge-success fo-mono mb-1" id="demoSuccessRef">Ref: -</div>
          <div class="small text-muted mt-2">Memuat ulang halaman...</div>
        </div>

        <!-- Footer Aksi Simulasi -->
        <div id="demoPayActions" class="d-grid gap-2 mt-4">
          <button type="button" id="btnDemoConfirmPay" class="btn btn-brand">
            <i class="ti ti-check"></i><span id="btnDemoConfirmLabel">Simulasi Bayar Berhasil (QRIS)</span>
          </button>
          <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">
            Bayar Nanti
          </button>
        </div>
      </div>
    </div>
  </div>
</div>
