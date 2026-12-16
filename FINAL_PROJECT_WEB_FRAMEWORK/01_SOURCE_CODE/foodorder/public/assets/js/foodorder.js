document.addEventListener('DOMContentLoaded', function () {
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const root = document.documentElement;

  const csrfTokenName = document.querySelector('meta[name="csrf-name"]')?.getAttribute('content') || 'csrf_test_name';
  let csrfHash = document.querySelector('meta[name="csrf-hash"]')?.getAttribute('content') || '';
  const baseUrl = (document.querySelector('meta[name="base-url"]')?.getAttribute('content') || '/').replace(/\/?$/, '/');
  const isCustomer = document.body.getAttribute('data-is-customer') === '1';
  const isLoggedIn = document.body.getAttribute('data-is-loggedin') === '1';

  function formatRupiah(num) {
    return 'Rp ' + Math.round(Number(num || 0)).toLocaleString('id-ID');
  }

  function escapeHtml(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function syncCsrf(nextHash) {
    if (!nextHash) return;
    csrfHash = nextHash;
    const meta = document.querySelector('meta[name="csrf-hash"]');
    if (meta) meta.setAttribute('content', nextHash);
    document.querySelectorAll(`input[name="${csrfTokenName}"]`).forEach((inp) => {
      inp.value = nextHash;
    });
  }

  // -------------------------------------------------------------------------
  // 1. Toast Notification System (ARIA live polite)
  // -------------------------------------------------------------------------
  const toastStack = document.getElementById('foToastStack');
  window.foToast = function (message, type = 'success') {
    if (!toastStack) return;
    const el = document.createElement('div');
    el.className = 'fo-toast' + (type === 'error' ? ' is-error' : '');
    el.setAttribute('role', type === 'error' ? 'alert' : 'status');
    const icon = type === 'error' ? 'ti-alert-triangle text-danger' : 'ti-circle-check text-brand';
    el.innerHTML = `<i class="ti ${icon} fs-5"></i><span class="flex-grow-1">${escapeHtml(message)}</span>`;
    toastStack.appendChild(el);
    setTimeout(() => {
      el.classList.add('is-leaving');
      setTimeout(() => el.remove(), 180);
    }, 3000);
  };

  // -------------------------------------------------------------------------
  // 2. Dark / Light Theme Toggle
  // -------------------------------------------------------------------------
  const themeButtons = document.querySelectorAll('[data-theme-toggle]');
  function syncThemeIcons(theme) {
    themeButtons.forEach((btn) => {
      const icon = btn.querySelector('i');
      if (icon) icon.className = theme === 'dark' ? 'ti ti-sun' : 'ti ti-moon';
      btn.setAttribute('aria-label', theme === 'dark' ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
    });
  }
  syncThemeIcons(root.getAttribute('data-theme') || 'light');

  themeButtons.forEach((btn) => {
    btn.addEventListener('click', function () {
      const next = (root.getAttribute('data-theme') || 'light') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      try { localStorage.setItem('fo_theme', next); } catch (e) {}
      if (!prefersReducedMotion) {
        btn.classList.add('is-rotating');
        setTimeout(() => btn.classList.remove('is-rotating'), 240);
      }
      syncThemeIcons(next);
      window.dispatchEvent(new CustomEvent('fo:themechange', { detail: { theme: next } }));
    });
  });

  // -------------------------------------------------------------------------
  // 3. Navbar Cart Badge & Mobile Sticky Bottom Cart Bar Sync
  // -------------------------------------------------------------------------
  function updateCartUI(count, total) {
    const navBadge = document.getElementById('navCartCount');
    if (navBadge) {
      navBadge.textContent = String(count);
      navBadge.classList.toggle('d-none', count <= 0);
      if (!prefersReducedMotion && count > 0) {
        navBadge.classList.remove('fo-badge-pop');
        void navBadge.offsetWidth;
        navBadge.classList.add('fo-badge-pop');
      }
    }

    const mobileBar = document.getElementById('mobileCartBar');
    if (mobileBar) {
      const cntEl = document.getElementById('mobileCartCount');
      const totEl = document.getElementById('mobileCartTotal');
      if (cntEl) cntEl.textContent = count + ' item';
      if (totEl) totEl.textContent = formatRupiah(total);
      mobileBar.classList.toggle('is-hidden', count <= 0);
      document.body.classList.toggle('has-mobile-cart', count > 0);
    }
  }

  async function postAjax(path, dataObj) {
    const fd = new FormData();
    fd.append(csrfTokenName, csrfHash);
    Object.entries(dataObj).forEach(([k, v]) => {
      if (Array.isArray(v)) {
        v.forEach((item) => fd.append(k + '[]', item));
      } else if (v !== null && v !== undefined) {
        fd.append(k, String(v));
      }
    });

    const res = await fetch(baseUrl + path.replace(/^\//, ''), {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
      body: fd,
    });
    const json = await res.json();
    if (json.csrfHash) syncCsrf(json.csrfHash);
    return { ok: res.ok && json.ok, data: json };
  }

  // -------------------------------------------------------------------------
  // 4. Inline Stepper (- 1 +) & Quick-Add Delegation on Catalog
  // -------------------------------------------------------------------------
  function renderCardActionHtml(menuId, qty, stok) {
    if (stok <= 0) {
      return '<button type="button" class="btn btn-sm btn-ghost" disabled>Stok Habis</button>';
    }
    if (!isLoggedIn) {
      return `<a href="${baseUrl}login" class="btn btn-sm btn-outline-brand"><i class="ti ti-shopping-cart-plus"></i><span>Pesan</span></a>`;
    }
    if (!isCustomer) {
      return `<button type="button" class="btn btn-sm btn-ghost" data-quickview="${menuId}">Detail</button>`;
    }
    if (qty > 0) {
      return `
        <div class="fo-qty-stepper" data-stepper-menu="${menuId}" data-max-stok="${stok}">
          <button type="button" data-step-delta="-1" aria-label="Kurangi jumlah"><i class="ti ti-minus"></i></button>
          <span class="fo-qty-val">${qty}</span>
          <button type="button" data-step-delta="1" aria-label="Tambah jumlah"><i class="ti ti-plus"></i></button>
        </div>`;
    }
    return `<button type="button" class="btn btn-sm btn-brand" data-quick-add="${menuId}" data-max-stok="${stok}"><i class="ti ti-plus"></i><span>Tambah</span></button>`;
  }

  function syncMenuCardSteppers(menuId, newQty, stok) {
    document.querySelectorAll(`[data-card-action="${menuId}"]`).forEach((wrap) => {
      const maxStok = stok ?? Number(wrap.getAttribute('data-stok') || 99);
      wrap.innerHTML = renderCardActionHtml(menuId, newQty, maxStok);
    });
    // Sync cache for live-search / quickview
    if (window.__FO_MENUS_MAP && window.__FO_MENUS_MAP[menuId]) {
      window.__FO_MENUS_MAP[menuId].cart_qty = newQty;
    }
  }

  document.addEventListener('click', async function (e) {
    // A. Quick Add (+ Tambah) -> transforms into stepper (- 1 +)
    const addBtn = e.target.closest('[data-quick-add]');
    if (addBtn) {
      e.preventDefault();
      const menuId = Number(addBtn.getAttribute('data-quick-add'));
      const stok = Number(addBtn.getAttribute('data-max-stok') || 99);
      addBtn.disabled = true;
      try {
        const { ok, data } = await postAjax('cart/add', { menu_id: menuId, qty: 1 });
        if (ok) {
          syncMenuCardSteppers(menuId, data.itemQty, stok);
          updateCartUI(data.cartCount, data.cartTotal);
          window.foToast(data.message, 'success');
        } else {
          window.foToast(data.message || 'Gagal menambahkan ke keranjang.', 'error');
          addBtn.disabled = false;
        }
      } catch (err) {
        window.foToast('Koneksi bermasalah. Coba lagi.', 'error');
        addBtn.disabled = false;
      }
      return;
    }

    // B. Stepper - / +
    const stepBtn = e.target.closest('[data-step-delta]');
    if (stepBtn) {
      e.preventDefault();
      const stepper = stepBtn.closest('[data-stepper-menu]');
      if (!stepper) return;
      const menuId = Number(stepper.getAttribute('data-stepper-menu'));
      const maxStok = Number(stepper.getAttribute('data-max-stok') || 99);
      const valEl = stepper.querySelector('.fo-qty-val');
      const currentQty = Number(valEl?.textContent || 0);
      const delta = Number(stepBtn.getAttribute('data-step-delta'));
      const nextQty = currentQty + delta;

      if (nextQty > maxStok) {
        window.foToast('Stok tersedia hanya ' + maxStok + ' porsi.', 'error');
        return;
      }

      try {
        const { ok, data } = await postAjax('cart/set-qty', { menu_id: menuId, qty: nextQty });
        if (ok) {
          syncMenuCardSteppers(menuId, data.itemQty, maxStok);
          updateCartUI(data.cartCount, data.cartTotal);
          if (nextQty === 0) window.foToast(data.message, 'success');
        } else {
          window.foToast(data.message || 'Gagal memperbarui jumlah.', 'error');
        }
      } catch (err) {
        window.foToast('Gagal menghubungi server.', 'error');
      }
      return;
    }

    // C. Favorite Toggle Heart
    const favBtn = e.target.closest('[data-fav-toggle]');
    if (favBtn) {
      e.preventDefault();
      if (!isLoggedIn || !isCustomer) {
        window.foToast('Masuk sebagai Customer untuk menyimpan menu favorit.', 'error');
        return;
      }
      const menuId = Number(favBtn.getAttribute('data-fav-toggle'));
      try {
        const { ok, data } = await postAjax('favorites/toggle', { menu_id: menuId });
        if (ok) {
          document.querySelectorAll(`[data-fav-toggle="${menuId}"]`).forEach((b) => {
            b.classList.toggle('is-active', data.isFavorite);
            const ic = b.querySelector('i');
            if (ic) ic.className = data.isFavorite ? 'ti ti-heart-filled' : 'ti ti-heart';
            if (!prefersReducedMotion) {
              b.classList.add('is-pop');
              setTimeout(() => b.classList.remove('is-pop'), 240);
            }
          });
          if (window.__FO_MENUS_MAP && window.__FO_MENUS_MAP[menuId]) {
            window.__FO_MENUS_MAP[menuId].is_favorite = data.isFavorite;
          }
          window.foToast(data.message, 'success');
        }
      } catch (err) {
        window.foToast('Gagal menyimpan favorit.', 'error');
      }
      return;
    }

    // D. Copy Promo Voucher Code
    const copyVoucher = e.target.closest('[data-copy-voucher]');
    if (copyVoucher) {
      const code = copyVoucher.getAttribute('data-copy-voucher');
      if (navigator.clipboard && code) {
        navigator.clipboard.writeText(code).catch(() => {});
      }
      const voucherInput = document.getElementById('voucher_code');
      if (voucherInput && code) {
        voucherInput.value = code;
        const applyBtn = document.getElementById('btnApplyVoucher');
        if (applyBtn) applyBtn.click();
      } else {
        window.foToast('Kode promo ' + code + ' disalin. Gunakan saat checkout.', 'success');
      }
      return;
    }

    // E. Quick-View Modal Trigger (full description + variants + add-ons + note)
    const qvBtn = e.target.closest('[data-quickview]');
    if (qvBtn) {
      e.preventDefault();
      const menuId = Number(qvBtn.getAttribute('data-quickview'));
      openQuickViewModal(menuId);
    }
  });

  // -------------------------------------------------------------------------
  // 5. Quick-View Modal (Full Description, Variants, Add-ons, Notes)
  // -------------------------------------------------------------------------
  const qvModalEl = document.getElementById('menuQuickViewModal');
  let qvModalInstance = null;

  function openQuickViewModal(menuId) {
    if (!qvModalEl || !window.__FO_MENUS_MAP || !window.__FO_MENUS_MAP[menuId]) return;
    const m = window.__FO_MENUS_MAP[menuId];
    const basePrice = Number(m.harga);

    document.getElementById('qvImg').src = m.image_url;
    document.getElementById('qvImg').alt = m.nama_menu;
    document.getElementById('qvCategory').textContent = m.nama_kategori || '';
    document.getElementById('qvTitle').textContent = m.nama_menu;
    document.getElementById('qvDesc').textContent = m.deskripsi || 'Hidangan segar disiapkan sesuai pesanan.';
    document.getElementById('qvDetailLink').href = m.detail_url;
    document.getElementById('qvMenuId').value = m.id;
    document.getElementById('qvQty').value = 1;
    document.getElementById('qvQty').max = Math.max(1, Number(m.stok));
    document.getElementById('qvCatatan').value = '';

    const ratingEl = document.getElementById('qvRating');
    if (ratingEl) {
      ratingEl.innerHTML = m.rating_count > 0
        ? `<i class="ti ti-star-filled fo-star"></i> <span class="fo-mono fw-semibold">${m.rating_avg}</span> <span class="text-muted">(${m.rating_count} ulasan)</span>`
        : '<span class="text-muted small">Belum ada ulasan</span>';
    }

    // Build Variants & Add-ons
    const varWrap = document.getElementById('qvVarianWrap');
    const addonWrap = document.getElementById('qvAddonWrap');
    varWrap.innerHTML = '';
    addonWrap.innerHTML = '';

    if (m.varian_config && Array.isArray(m.varian_config.options) && m.varian_config.options.length > 0) {
      let vHtml = `<div class="form-label">${escapeHtml(m.varian_config.label || 'Pilihan Varian')}</div><div class="d-flex flex-wrap gap-2">`;
      m.varian_config.options.forEach((opt, idx) => {
        const extra = Number(opt.price || 0);
        const label = extra > 0 ? `${opt.name} (+${formatRupiah(extra)})` : opt.name;
        vHtml += `
          <input type="radio" class="btn-check qv-price-trigger" name="varian" id="qvOpt_${idx}" value="${escapeHtml(opt.name)}" data-extra="${extra}" ${idx === 0 ? 'checked' : ''}>
          <label class="btn btn-sm btn-outline-secondary" for="qvOpt_${idx}">${escapeHtml(label)}</label>`;
      });
      vHtml += '</div>';
      varWrap.innerHTML = vHtml;
    }

    if (m.varian_config && Array.isArray(m.varian_config.addons) && m.varian_config.addons.length > 0) {
      let aHtml = '<div class="form-label mt-3">Tambahan (Add-On)</div><div class="d-flex flex-column gap-2">';
      m.varian_config.addons.forEach((ad, idx) => {
        const extra = Number(ad.price || 0);
        aHtml += `
          <label class="d-flex align-items-center justify-content-between p-2 rounded border bg-light small" style="cursor:pointer;">
            <span class="d-flex align-items-center gap-2">
              <input class="form-check-input m-0 qv-price-trigger" type="checkbox" name="addons[]" value="${escapeHtml(ad.name)}" data-extra="${extra}">
              <span>${escapeHtml(ad.name)}</span>
            </span>
            <span class="fo-mono text-brand fw-semibold">+${formatRupiah(extra)}</span>
          </label>`;
      });
      aHtml += '</div>';
      addonWrap.innerHTML = aHtml;
    }

    const submitBtn = document.getElementById('qvSubmitBtn');
    const soldOutNote = document.getElementById('qvSoldOutNote');
    const isSoldOut = Number(m.stok) <= 0;
    if (submitBtn) {
      submitBtn.disabled = isSoldOut || !isCustomer;
      submitBtn.classList.toggle('d-none', !isCustomer && !isSoldOut);
    }
    const loginPrompt = document.getElementById('qvLoginPrompt');
    if (loginPrompt) loginPrompt.classList.toggle('d-none', isCustomer || isSoldOut);
    if (soldOutNote) soldOutNote.classList.toggle('d-none', !isSoldOut);

    function recalcQvPrice() {
      let extra = 0;
      qvModalEl.querySelectorAll('.qv-price-trigger:checked').forEach((inp) => {
        extra += Number(inp.getAttribute('data-extra') || 0);
      });
      const qty = Math.max(1, Number(document.getElementById('qvQty').value || 1));
      document.getElementById('qvPrice').textContent = formatRupiah((basePrice + extra) * qty);
    }

    qvModalEl.querySelectorAll('.qv-price-trigger').forEach((inp) => inp.addEventListener('change', recalcQvPrice));
    document.getElementById('qvQty').oninput = recalcQvPrice;
    recalcQvPrice();

    if (!qvModalInstance && typeof bootstrap !== 'undefined') {
      qvModalInstance = new bootstrap.Modal(qvModalEl);
    }
    if (qvModalInstance) qvModalInstance.show();
  }

  const qvForm = document.getElementById('qvAddForm');
  if (qvForm) {
    qvForm.addEventListener('submit', async function (e) {
      e.preventDefault();
      const menuId = Number(document.getElementById('qvMenuId').value);
      const qty = Number(document.getElementById('qvQty').value || 1);
      const catatan = document.getElementById('qvCatatan').value;
      const varian = qvForm.querySelector('input[name="varian"]:checked')?.value || '';
      const addons = Array.from(qvForm.querySelectorAll('input[name="addons[]"]:checked')).map((el) => el.value);

      try {
        const { ok, data } = await postAjax('cart/add', { menu_id: menuId, qty, catatan, varian, addons });
        if (ok) {
          syncMenuCardSteppers(menuId, data.itemQty);
          updateCartUI(data.cartCount, data.cartTotal);
          if (qvModalInstance) qvModalInstance.hide();
          window.foToast(data.message, 'success');
        } else {
          window.foToast(data.message || 'Gagal menambahkan ke keranjang.', 'error');
        }
      } catch (err) {
        window.foToast('Gagal menghubungi server.', 'error');
      }
    });
  }

  // -------------------------------------------------------------------------
  // 6. Live Search (Debounced), Category, Price Range Filter & Skeleton Loader
  // -------------------------------------------------------------------------
  const catalogGrid = document.getElementById('catalogGrid');
  const searchInput = document.getElementById('searchMenu');
  const sortSelect = document.getElementById('sortMenu');
  const minPriceInput = document.getElementById('minPriceInput');
  const maxPriceInput = document.getElementById('maxPriceInput');
  const catalogCountLabel = document.getElementById('catalogResultCount');

  if (catalogGrid) {
    let activeCategory = catalogGrid.getAttribute('data-active-category') || '';
    let activePricePreset = catalogGrid.getAttribute('data-active-price') || '';
    let activeFavorites = catalogGrid.getAttribute('data-active-fav') === '1';
    let searchTimer = null;

    function renderSkeletons(count = 4) {
      let html = '';
      for (let i = 0; i < count; i++) {
        html += `
          <div class="col-sm-6 col-lg-4 col-xl-3">
            <div class="fo-menu-card">
              <div class="fo-skeleton-block" style="aspect-ratio:16/10;border-radius:0;"></div>
              <div class="p-3">
                <div class="fo-skeleton-block mb-2" style="height:18px;width:45%;"></div>
                <div class="fo-skeleton-block mb-2" style="height:20px;width:82%;"></div>
                <div class="fo-skeleton-block mb-3" style="height:34px;width:100%;"></div>
                <div class="d-flex justify-content-between pt-2 border-top">
                  <div class="fo-skeleton-block" style="height:24px;width:38%;"></div>
                  <div class="fo-skeleton-block" style="height:32px;width:36%;"></div>
                </div>
              </div>
            </div>
          </div>`;
      }
      catalogGrid.innerHTML = html;
    }

    function buildCardHtml(m) {
      const soldOut = Number(m.stok) <= 0;
      const lowStock = !soldOut && Number(m.stok) <= 10;
      const favClass = m.is_favorite ? 'is-active' : '';
      const favIcon = m.is_favorite ? 'ti-heart-filled' : 'ti-heart';

      let badges = `<span class="fo-badge fo-badge-neutral">${escapeHtml(m.nama_kategori)}</span>`;
      if (m.is_terlaris) badges += '<span class="fo-badge fo-badge-accent"><i class="ti ti-flame"></i>Terlaris</span>';
      if (m.is_baru) badges += '<span class="fo-badge fo-badge-info">Baru</span>';
      if (soldOut) badges += '<span class="fo-badge fo-badge-danger">Habis</span>';
      else if (lowStock) badges += `<span class="fo-badge fo-badge-warning fo-mono">Sisa ${m.stok}</span>`;

      const ratingHtml = m.rating_count > 0
        ? `<span class="small text-muted d-inline-flex align-items-center gap-1"><i class="ti ti-star-filled fo-star"></i><span class="fo-mono fw-semibold text-dark">${m.rating_avg}</span><span>(${m.rating_count})</span></span>`
        : '';

      return `
        <div class="col-sm-6 col-lg-4 col-xl-3">
          <article class="fo-menu-card ${soldOut ? 'is-soldout' : ''}">
            <a href="${escapeHtml(m.detail_url)}" class="fo-menu-img-wrap" data-quickview="${m.id}">
              <img src="${escapeHtml(m.image_url)}" alt="${escapeHtml(m.nama_menu)}" loading="lazy">
            </a>
            <div class="p-3 d-flex flex-column flex-grow-1">
              <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                <div class="d-flex flex-wrap gap-1">${badges}</div>
                <button type="button" class="fo-fav-btn ${favClass}" data-fav-toggle="${m.id}" aria-label="Simpan favorit">
                  <i class="ti ${favIcon}"></i>
                </button>
              </div>
              <a href="${escapeHtml(m.detail_url)}" class="text-decoration-none text-dark" data-quickview="${m.id}">
                <h3 class="h6 fw-bold mb-1">${escapeHtml(m.nama_menu)}</h3>
              </a>
              ${ratingHtml ? `<div class="mb-2">${ratingHtml}</div>` : ''}
              <p class="text-muted small mb-2 flex-grow-1" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                ${escapeHtml(m.deskripsi || 'Hidangan segar disiapkan sesuai pesanan.')}
              </p>
              <div class="mb-3">
                <button type="button" class="btn btn-link p-0 small text-brand text-decoration-none fw-semibold" style="min-height:auto;" data-quickview="${m.id}">
                  Lihat detail &amp; varian
                </button>
              </div>
              <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                <div class="fo-mono fw-bold text-brand fs-6">${formatRupiah(m.harga)}</div>
                <div data-card-action="${m.id}" data-stok="${m.stok}">
                  ${renderCardActionHtml(m.id, Number(m.cart_qty || 0), Number(m.stok))}
                </div>
              </div>
            </div>
          </article>
        </div>`;
    }

    async function fetchCatalog() {
      const params = new URLSearchParams();
      if (activeCategory) params.set('category', activeCategory);
      if (activeFavorites) params.set('favorites', '1');
      if (searchInput && searchInput.value.trim() !== '') params.set('q', searchInput.value.trim());
      if (sortSelect && sortSelect.value !== '') params.set('sort', sortSelect.value);
      if (activePricePreset) {
        params.set('price_range', activePricePreset);
      } else {
        if (minPriceInput && minPriceInput.value !== '') params.set('min_price', minPriceInput.value);
        if (maxPriceInput && maxPriceInput.value !== '') params.set('max_price', maxPriceInput.value);
      }

      renderSkeletons(4);
      try {
        const res = await fetch(baseUrl + 'api/menus?' + params.toString(), {
          headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
        });
        const json = await res.json();
        if (!json.ok) return;

        window.__FO_MENUS_MAP = window.__FO_MENUS_MAP || {};
        json.menus.forEach((m) => { window.__FO_MENUS_MAP[m.id] = m; });

        if (catalogCountLabel) catalogCountLabel.textContent = json.count + ' menu ditemukan';

        if (json.menus.length === 0) {
          catalogGrid.innerHTML = `
            <div class="col-12">
              <div class="fo-surface p-5 text-center">
                <i class="ti ti-search-off fs-1 text-muted d-block mb-2"></i>
                <h3 class="h5 fw-bold mb-1">Tidak ada menu yang cocok</h3>
                <p class="text-muted small mb-3">Coba ubah kata kunci pencarian, kategori, atau rentang harga yang dipilih.</p>
                <button type="button" class="btn btn-outline-brand px-4" id="btnResetFiltersEmpty">Reset Semua Filter</button>
              </div>
            </div>`;
          document.getElementById('btnResetFiltersEmpty')?.addEventListener('click', resetAllFilters);
        } else {
          catalogGrid.innerHTML = json.menus.map(buildCardHtml).join('');
        }
      } catch (err) {
        window.foToast('Gagal memuat daftar menu.', 'error');
      }
    }

    function resetAllFilters() {
      activeCategory = '';
      activePricePreset = '';
      activeFavorites = false;
      if (searchInput) searchInput.value = '';
      if (sortSelect) sortSelect.value = '';
      if (minPriceInput) minPriceInput.value = '';
      if (maxPriceInput) maxPriceInput.value = '';
      document.querySelectorAll('[data-cat-filter]').forEach((b) => b.classList.toggle('active', b.getAttribute('data-cat-filter') === ''));
      document.querySelectorAll('[data-price-preset]').forEach((b) => b.classList.toggle('active', b.getAttribute('data-price-preset') === ''));
      document.getElementById('btnFavFilter')?.classList.remove('active');
      fetchCatalog();
    }

    if (searchInput) {
      searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(fetchCatalog, 280);
      });
    }
    if (sortSelect) {
      sortSelect.addEventListener('change', fetchCatalog);
    }

    document.querySelectorAll('[data-cat-filter]').forEach((el) => {
      el.addEventListener('click', function (e) {
        e.preventDefault();
        activeCategory = el.getAttribute('data-cat-filter') || '';
        activeFavorites = false;
        document.querySelectorAll('[data-cat-filter]').forEach((b) => b.classList.remove('active'));
        document.getElementById('btnFavFilter')?.classList.remove('active');
        el.classList.add('active');
        fetchCatalog();
      });
    });

    const favFilterBtn = document.getElementById('btnFavFilter');
    if (favFilterBtn) {
      favFilterBtn.addEventListener('click', function (e) {
        e.preventDefault();
        activeFavorites = !activeFavorites;
        if (activeFavorites) {
          activeCategory = '';
          document.querySelectorAll('[data-cat-filter]').forEach((b) => b.classList.remove('active'));
        }
        favFilterBtn.classList.toggle('active', activeFavorites);
        fetchCatalog();
      });
    }

    document.querySelectorAll('[data-price-preset]').forEach((btn) => {
      btn.addEventListener('click', function () {
        activePricePreset = btn.getAttribute('data-price-preset') || '';
        document.querySelectorAll('[data-price-preset]').forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        if (minPriceInput) minPriceInput.value = '';
        if (maxPriceInput) maxPriceInput.value = '';
        fetchCatalog();
      });
    });

    [minPriceInput, maxPriceInput].forEach((inp) => {
      if (!inp) return;
      inp.addEventListener('input', function () {
        activePricePreset = '';
        document.querySelectorAll('[data-price-preset]').forEach((b) => b.classList.remove('active'));
        clearTimeout(searchTimer);
        searchTimer = setTimeout(fetchCatalog, 350);
      });
    });

    const catalogForm = document.getElementById('catalogFilterForm');
    if (catalogForm) {
      catalogForm.addEventListener('submit', function (e) {
        e.preventDefault();
        fetchCatalog();
      });
    }
  }

  // -------------------------------------------------------------------------
  // 7. Storefront Order-Type Bar & QR Meja Picker
  // -------------------------------------------------------------------------
  document.querySelectorAll('[data-store-ordertype]').forEach((btn) => {
    btn.addEventListener('click', function () {
      const type = btn.getAttribute('data-store-ordertype');
      document.querySelectorAll('[data-store-ordertype]').forEach((b) => b.classList.toggle('active', b === btn));
      try { localStorage.setItem('fo_order_type', type); } catch (e) {}
      const infoEl = document.getElementById('storeOrderTypeInfo');
      if (infoEl) {
        if (type === 'dine_in') infoEl.textContent = 'Dine In - makan di tempat tanpa antre, dukung scan QR meja dan booking tempat ber-DP.';
        else if (type === 'take_away') infoEl.textContent = 'Online Order - pesan dulu lewat aplikasi, ambil sendiri di kasir tanpa antre.';
        else infoEl.textContent = 'Delivery Order - diantar ke rumah, ongkir Rp 10.000 (Gratis min. Rp 100.000).';
      }
    });
  });

  // QR Meja Simulator buttons (both on Storefront & Checkout)
  document.querySelectorAll('[data-pick-table]').forEach((btn) => {
    btn.addEventListener('click', function () {
      const tableName = btn.getAttribute('data-pick-table');
      const mejaInput = document.getElementById('nomor_meja');
      if (mejaInput) {
        mejaInput.value = tableName;
        const dineRadio = document.getElementById('typeDineIn');
        if (dineRadio) {
          dineRadio.checked = true;
          dineRadio.dispatchEvent(new Event('change'));
        }
      }
      try {
        localStorage.setItem('fo_order_type', 'dine_in');
        localStorage.setItem('fo_table_number', tableName);
      } catch (e) {}
      const qrModalEl = document.getElementById('qrTableModal');
      if (qrModalEl && typeof bootstrap !== 'undefined') {
        bootstrap.Modal.getInstance(qrModalEl)?.hide();
      }
      window.foToast('QR Meja terdeteksi: ' + tableName, 'success');
    });
  });

  // -------------------------------------------------------------------------
  // 8. Checkout Dynamic Shipping, Saved Order Type, & Live Voucher Check
  // -------------------------------------------------------------------------
  const orderTypeInputs = document.querySelectorAll('input[name="tipe_pesanan"]');
  const tableField = document.getElementById('fieldNomorMeja');
  const addressField = document.getElementById('fieldAlamatPengiriman');
  const checkoutSummary = document.getElementById('checkoutSummaryBox');

  if (checkoutSummary) {
    const subtotalVal = Number(checkoutSummary.getAttribute('data-subtotal') || 0);
    const deliveryFee = Number(checkoutSummary.getAttribute('data-delivery-fee') || 10000);
    const freeMin = Number(checkoutSummary.getAttribute('data-free-min') || 100000);
    let currentDiscount = 0;

    // Restore saved choice from storefront if user picked one
    try {
      const savedType = localStorage.getItem('fo_order_type');
      const savedTable = localStorage.getItem('fo_table_number');
      if (savedType) {
        const targetRadio = document.querySelector(`input[name="tipe_pesanan"][value="${savedType}"]`);
        if (targetRadio) targetRadio.checked = true;
      }
      const mejaInp = document.getElementById('nomor_meja');
      if (savedTable && mejaInp && (!mejaInp.value || mejaInp.value === 'Meja 01')) {
        mejaInp.value = savedTable;
      }
    } catch (e) {}

    function recalcCheckoutTotals() {
      const checked = document.querySelector('input[name="tipe_pesanan"]:checked');
      const type = checked ? checked.value : 'dine_in';
      if (tableField) tableField.classList.toggle('d-none', type !== 'dine_in');
      if (addressField) addressField.classList.toggle('d-none', type !== 'delivery');

      const ongkir = type === 'delivery' ? (subtotalVal >= freeMin ? 0 : deliveryFee) : 0;
      const grand = Math.max(0, subtotalVal + ongkir - currentDiscount);

      const ongkirEl = document.getElementById('summaryOngkir');
      const diskonRow = document.getElementById('summaryDiskonRow');
      const diskonEl = document.getElementById('summaryDiskon');
      const grandEl = document.getElementById('summaryGrandTotal');

      if (ongkirEl) {
        if (type === 'delivery' && ongkir === 0) ongkirEl.textContent = 'Gratis (Min. Rp 100rb)';
        else if (ongkir === 0) ongkirEl.textContent = 'Gratis';
        else ongkirEl.textContent = formatRupiah(ongkir);
      }
      if (diskonRow && diskonEl) {
        diskonRow.classList.toggle('d-none', currentDiscount <= 0);
        diskonEl.textContent = '-' + formatRupiah(currentDiscount);
      }
      if (grandEl) grandEl.textContent = formatRupiah(grand);
    }

    orderTypeInputs.forEach((el) => el.addEventListener('change', recalcCheckoutTotals));
    recalcCheckoutTotals();

    const btnApplyVoucher = document.getElementById('btnApplyVoucher');
    const voucherFeedback = document.getElementById('voucherFeedback');
    if (btnApplyVoucher) {
      btnApplyVoucher.addEventListener('click', async function () {
        const code = (document.getElementById('voucher_code')?.value || '').trim();
        const type = document.querySelector('input[name="tipe_pesanan"]:checked')?.value || 'dine_in';
        try {
          const { ok, data } = await postAjax('voucher/check', { voucher_code: code, tipe_pesanan: type });
          currentDiscount = ok ? Number(data.discount || 0) : 0;
          recalcCheckoutTotals();
          if (voucherFeedback) {
            voucherFeedback.className = 'small mt-2 ' + (ok ? 'text-brand fw-semibold' : 'text-danger');
            voucherFeedback.textContent = data.message;
          }
          window.foToast(data.message, ok ? 'success' : 'error');
        } catch (err) {
          window.foToast('Gagal memeriksa voucher.', 'error');
        }
      });
    }
  }

  // -------------------------------------------------------------------------
  // 9. Backoffice Sidebar Drawer, Scroll Reveal, Blur Validation, Image Preview
  // -------------------------------------------------------------------------
  const sidebarToggle = document.getElementById('sidebarToggle');
  const sidebar = document.getElementById('adminSidebar');
  const backdrop = document.getElementById('sidebarBackdrop');
  if (sidebarToggle && sidebar) {
    const toggleSidebar = () => {
      sidebar.classList.toggle('show');
      if (backdrop) backdrop.classList.toggle('d-none');
    };
    sidebarToggle.addEventListener('click', toggleSidebar);
    if (backdrop) backdrop.addEventListener('click', toggleSidebar);
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && sidebar.classList.contains('show')) toggleSidebar();
    });
  }

  const revealEls = document.querySelectorAll('.fo-reveal');
  if (revealEls.length > 0) {
    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
      revealEls.forEach((el) => el.classList.add('is-visible'));
    } else {
      const observer = new IntersectionObserver(
        (entries, obs) => {
          entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const delay = Number(el.getAttribute('data-reveal-delay') || 0);
            if (delay > 0) el.style.transitionDelay = `${delay}ms`;
            el.classList.add('is-visible');
            obs.unobserve(el);
          });
        },
        { threshold: 0.08 }
      );
      revealEls.forEach((el) => observer.observe(el));
    }
  }

  document.querySelectorAll('form input[required], form textarea[required], form select[required]').forEach((field) => {
    field.addEventListener('blur', function () {
      if (!field.checkValidity()) {
        field.classList.add('is-invalid');
        if (!prefersReducedMotion) {
          field.classList.remove('fo-shake');
          void field.offsetWidth;
          field.classList.add('fo-shake');
        }
      } else {
        field.classList.remove('is-invalid');
      }
    });
    field.addEventListener('input', function () {
      if (field.classList.contains('is-invalid') && field.checkValidity()) field.classList.remove('is-invalid');
    });
  });

  document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', function (e) {
      const msg = form.getAttribute('data-confirm') || 'Apakah Anda yakin?';
      if (!window.confirm(msg)) e.preventDefault();
    });
  });

  const imageInput = document.getElementById('gambarInput');
  const imagePreview = document.getElementById('gambarPreview');
  if (imageInput && imagePreview) {
    imageInput.addEventListener('change', function () {
      const file = this.files && this.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = (ev) => { imagePreview.src = ev.target.result; };
      reader.readAsDataURL(file);
    });
  }

  // Booking Tempat: sinkronkan minimal DP sesuai area tempat duduk
  const dpInput = document.getElementById('dp_nominal');
  const dpHint = document.getElementById('dpMinHint');
  const bookingAreaRadios = document.querySelectorAll('.booking-area-radio');
  if (dpInput && bookingAreaRadios.length > 0) {
    bookingAreaRadios.forEach((radio) => {
      radio.addEventListener('change', function () {
        if (!radio.checked) return;
        const minDp = Number(radio.getAttribute('data-min-dp') || 50000);
        dpInput.min = String(minDp);
        if (Number(dpInput.value || 0) < minDp || minDp === 50000 || minDp === 150000) {
          dpInput.value = String(minDp);
        }
        if (dpHint) {
          dpHint.textContent = 'Minimal DP area terpilih: ' + formatRupiah(minDp);
        }
      });
    });
  }

  // -------------------------------------------------------------------------
  // 10. Halaman Pembayaran: Copy Nominal/Rekening, QRIS Canvas, E-Wallet, Timer
  // -------------------------------------------------------------------------
  document.querySelectorAll('[data-copy-text]').forEach((btn) => {
    btn.addEventListener('click', function () {
      const val = btn.getAttribute('data-copy-text') || '';
      const label = btn.getAttribute('data-copy-label') || 'Teks';
      if (navigator.clipboard) {
        navigator.clipboard.writeText(val).catch(() => {});
      }
      window.foToast(label + ' disalin: ' + val, 'success');
    });
  });

  document.querySelectorAll('[data-ewallet-provider]').forEach((btn) => {
    btn.addEventListener('click', function () {
      const provider = btn.getAttribute('data-ewallet-provider') || 'GoPay';
      document.querySelectorAll('[data-ewallet-provider]').forEach((b) => b.classList.toggle('active', b === btn));
      const lbl = document.getElementById('ewalletProviderLabel');
      const step = document.getElementById('ewalletStepApp');
      if (lbl) lbl.textContent = provider;
      if (step) step.textContent = provider;
    });
  });

  const qrisCanvas = document.getElementById('qrisCanvas');
  if (qrisCanvas && qrisCanvas.getContext) {
    const ctx = qrisCanvas.getContext('2d');
    const seedStr = qrisCanvas.getAttribute('data-qr-seed') || 'MANGANREK';
    const size = 25;
    const cell = Math.floor(qrisCanvas.width / size);
    let hash = 2166136261;
    for (let i = 0; i < seedStr.length; i++) {
      hash ^= seedStr.charCodeAt(i);
      hash = Math.imul(hash, 16777619);
    }

    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, qrisCanvas.width, qrisCanvas.height);
    ctx.fillStyle = '#141a16';

    const drawFinder = (ox, oy) => {
      for (let r = 0; r < 7; r++) {
        for (let c = 0; c < 7; c++) {
          const border = r === 0 || r === 6 || c === 0 || c === 6;
          const center = r >= 2 && r <= 4 && c >= 2 && c <= 4;
          if (border || center) {
            ctx.fillRect((ox + c) * cell, (oy + r) * cell, cell, cell);
          }
        }
      }
    };

    drawFinder(0, 0);
    drawFinder(size - 7, 0);
    drawFinder(0, size - 7);

    let state = hash >>> 0;
    for (let r = 0; r < size; r++) {
      for (let c = 0; c < size; c++) {
        const inFinder =
          (r < 8 && c < 8) ||
          (r < 8 && c >= size - 8) ||
          (r >= size - 8 && c < 8);
        if (inFinder) continue;
        state = (Math.imul(state, 1664525) + 1013904223) >>> 0;
        if ((state & 1) === 1) {
          ctx.fillRect(c * cell, r * cell, cell, cell);
        }
      }
    }
  }

  const countdownEl = document.getElementById('paymentCountdown');
  if (countdownEl) {
    let remaining = Number(countdownEl.getAttribute('data-minutes') || 15) * 60;
    const tick = () => {
      const m = String(Math.floor(remaining / 60)).padStart(2, '0');
      const s = String(remaining % 60).padStart(2, '0');
      countdownEl.textContent = m + ':' + s;
      if (remaining > 0) remaining -= 1;
    };
    tick();
    setInterval(tick, 1000);
  }
});
