<?php
require_once __DIR__ . '/../config/config.php';
require_admin();
require_once __DIR__ . '/../includes/cart.php';

$pageTitle = 'POS - Barkod ile Satış';
$details   = cart_details($pdo);
include __DIR__ . '/_header.php';
?>
<div class="admin-page-header">
  <div>
    <h2 class="h3 fw-bold m-0"><i class="bi bi-upc-scan text-primary me-1"></i> POS / Barkod ile Satış</h2>
    <p class="text-muted small mb-0">Barkodu okutun, elle girin veya isimle arayın. Onaylandığında stok otomatik düşer.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= url('admin/sales.php') ?>" class="btn btn-outline-primary"><i class="bi bi-receipt"></i> Satış Geçmişi</a>
    <a href="<?= url('admin/products.php') ?>" class="btn btn-outline-secondary"><i class="bi bi-box-seam"></i> Ürünler</a>
  </div>
</div>

<div class="row g-4">
  <!-- Sol panel: barkod / arama -->
  <div class="col-xl-4 col-lg-5">
    <div class="card mb-3">
      <div class="card-header bg-primary text-white fw-semibold d-flex align-items-center gap-2">
        <i class="bi bi-upc-scan"></i> Barkod / Kod Girişi
      </div>
      <div class="card-body">
        <form id="barcodeForm" autocomplete="off">
          <label class="form-label">Barkod veya ürün kodu</label>
          <div class="input-group input-group-lg">
            <input type="text" id="barcodeInput" class="form-control" placeholder="Barkodu okutun veya yazın" autofocus>
            <button type="submit" class="btn btn-primary" title="Sepete Ekle"><i class="bi bi-plus-lg"></i></button>
          </div>
          <small class="text-muted d-block mt-1">Enter'a bastığınızda otomatik sepete eklenir.</small>
        </form>

        <hr class="my-3">

        <button type="button" id="startScanBtn" class="btn btn-success w-100 mb-2">
          <i class="bi bi-camera-video"></i> Kamera ile Tara
        </button>
        <button type="button" id="stopScanBtn" class="btn btn-outline-danger w-100 mb-2 d-none">
          <i class="bi bi-camera-video-off"></i> Kamerayı Durdur
        </button>
        <div id="reader" class="rounded overflow-hidden" style="width:100%;"></div>
        <div id="scanStatus" class="small text-muted mt-2"></div>
      </div>
    </div>

    <div class="card">
      <div class="card-header fw-semibold d-flex align-items-center gap-2">
        <i class="bi bi-search text-primary"></i> Ürün Ara
      </div>
      <div class="card-body">
        <input type="text" id="searchInput" class="form-control mb-2" placeholder="Ürün adı veya barkod parçası...">
        <div id="searchResults" class="list-group list-group-flush small" style="max-height:280px;overflow:auto"></div>
      </div>
    </div>
  </div>

  <!-- Sağ panel: sepet -->
  <div class="col-xl-8 col-lg-7">
    <div class="table-card">
      <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <span class="fw-bold"><i class="bi bi-basket text-primary me-1"></i> Sepet</span>
        <span class="badge badge-soft-primary rounded-pill" id="cartCountBadge"><?= (int)$details['count'] ?> ürün</span>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="cartTable">
          <thead>
            <tr>
              <th>Ürün</th>
              <th>Barkod</th>
              <th class="text-end">Birim</th>
              <th style="width:140px" class="text-center">Adet</th>
              <th class="text-end">Ara Toplam</th>
              <th></th>
            </tr>
          </thead>
          <tbody id="cartBody"></tbody>
          <tfoot>
            <tr>
              <td colspan="4" class="text-end fw-bold">Toplam:</td>
              <td class="text-end fw-bold fs-5 text-primary" id="cartTotal"><?= format_price($details['total']) ?></td>
              <td></td>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="p-3 border-top d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <button type="button" class="btn btn-outline-secondary" id="clearCartBtn">
          <i class="bi bi-trash"></i> Sepeti Boşalt
        </button>
        <div class="d-flex gap-2 align-items-center flex-wrap">
          <input type="text" id="saleNote" class="form-control form-control-sm" placeholder="Satış notu (opsiyonel)" style="max-width:220px">
          <button type="button" class="btn btn-success btn-lg" id="checkoutBtn">
            <i class="bi bi-check2-circle"></i> Satışı Tamamla
          </button>
        </div>
      </div>
    </div>

    <?php if (isset($_GET['done'])): $sid = (int)$_GET['done']; ?>
      <div class="alert alert-success mt-3 d-flex justify-content-between align-items-center">
        <span><i class="bi bi-check-circle"></i> Satış <strong>#<?= $sid ?></strong> başarıyla kaydedildi.</span>
        <a href="<?= url('admin/sale_view.php?id=' . $sid) ?>" class="btn btn-sm btn-outline-success">Fişi Görüntüle</a>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Toast -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:1080">
  <div id="cartToast" class="toast align-items-center text-bg-success border-0" role="alert">
    <div class="d-flex">
      <div class="toast-body" id="cartToastMsg"></div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
(() => {
  const CSRF = <?= json_encode(csrf_token()) ?>;
  const API  = <?= json_encode(url('api/cart.php')) ?>;

  const $ = (s) => document.querySelector(s);
  const cartBody = $('#cartBody');
  const cartTotal = $('#cartTotal');
  const cartBadge = $('#cartCountBadge');
  const toastEl = $('#cartToast');
  const toastMsg = $('#cartToastMsg');
  const toast = new bootstrap.Toast(toastEl, { delay: 2000 });

  function notify(msg, ok = true) {
    toastEl.classList.remove('text-bg-success', 'text-bg-danger');
    toastEl.classList.add(ok ? 'text-bg-success' : 'text-bg-danger');
    toastMsg.textContent = msg;
    toast.show();
  }

  async function api(action, data = {}) {
    const method = action === 'get' ? 'GET' : 'POST';
    let url = API;
    let opts = { method, credentials: 'same-origin' };
    if (method === 'POST') {
      const body = new FormData();
      body.append('action', action);
      body.append('csrf_token', CSRF);
      for (const [k, v] of Object.entries(data)) body.append(k, v);
      opts.body = body;
    } else {
      url += '?action=' + encodeURIComponent(action);
    }
    try {
      const res = await fetch(url, opts);
      return await res.json();
    } catch (e) {
      return { ok: false, error: 'Sunucu hatası: ' + e.message };
    }
  }

  function render(cart) {
    cartBody.innerHTML = '';
    if (!cart.items.length) {
      cartBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-5"><i class="bi bi-basket display-4 d-block mb-2"></i>Sepet boş. Barkod okutun veya ürün arayın.</td></tr>';
    } else {
      for (const it of cart.items) {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td><div class="fw-semibold">${escapeHtml(it.name)}</div><small class="text-muted">Stok: ${it.stock}</small></td>
          <td><span class="badge badge-soft-neutral"><i class="bi bi-upc"></i> ${escapeHtml(it.barcode || '-')}</span></td>
          <td class="text-end">${it.unit_price_fmt}</td>
          <td class="text-center">
            <div class="input-group input-group-sm">
              <button class="btn btn-outline-secondary qty-dec" data-id="${it.id}">−</button>
              <input class="form-control text-center qty-input" data-id="${it.id}" type="number" min="1" value="${it.quantity}" style="max-width:64px">
              <button class="btn btn-outline-secondary qty-inc" data-id="${it.id}">+</button>
            </div>
          </td>
          <td class="text-end fw-semibold">${it.subtotal_fmt}</td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-danger row-del" data-id="${it.id}" title="Kaldır"><i class="bi bi-x-lg"></i></button>
          </td>`;
        cartBody.appendChild(tr);
      }
    }
    cartTotal.textContent = cart.total_fmt;
    cartBadge.textContent = cart.count + ' ürün';
  }

  function escapeHtml(s) {
    return String(s).replace(/[&<>"']/g, c => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[c]));
  }

  async function refresh() {
    const r = await api('get');
    if (r.ok) render(r.cart);
  }

  async function lookup(code) {
    if (!code) return;
    const r = await api('lookup', { code });
    if (r.ok) { render(r.cart); notify(r.message, true); }
    else notify(r.error || 'Hata', false);
  }

  // Barkod form
  const bcInput = $('#barcodeInput');
  $('#barcodeForm').addEventListener('submit', (e) => {
    e.preventDefault();
    const val = bcInput.value.trim();
    if (!val) return;
    lookup(val);
    bcInput.value = '';
    bcInput.focus();
  });

  // Sepet etkileşim
  cartBody.addEventListener('click', async (e) => {
    const b = e.target.closest('button');
    if (!b) return;
    const id = b.dataset.id;
    if (b.classList.contains('row-del')) {
      const r = await api('remove', { product_id: id }); if (r.ok) render(r.cart);
    } else if (b.classList.contains('qty-inc') || b.classList.contains('qty-dec')) {
      const input = cartBody.querySelector(`.qty-input[data-id="${id}"]`);
      let q = parseInt(input.value, 10) || 1;
      q += b.classList.contains('qty-inc') ? 1 : -1;
      if (q < 1) q = 1;
      const r = await api('qty', { product_id: id, quantity: q });
      if (r.ok) render(r.cart); else notify(r.error, false);
    }
  });
  cartBody.addEventListener('change', async (e) => {
    const i = e.target.closest('.qty-input');
    if (!i) return;
    const q = Math.max(0, parseInt(i.value, 10) || 0);
    const r = await api('qty', { product_id: i.dataset.id, quantity: q });
    if (r.ok) render(r.cart); else notify(r.error, false);
  });

  $('#clearCartBtn').addEventListener('click', async () => {
    if (!confirm('Sepeti boşaltmak istediğinize emin misiniz?')) return;
    const r = await api('clear'); if (r.ok) render(r.cart);
  });

  $('#checkoutBtn').addEventListener('click', async () => {
    if (!confirm('Satışı tamamlamak istediğinize emin misiniz? Stoklar güncellenecektir.')) return;
    const note = $('#saleNote').value.trim();
    const r = await api('checkout', note ? { note } : {});
    if (r.ok) {
      notify(r.message + ' - Toplam: ' + r.total_fmt, true);
      setTimeout(() => location.href = '<?= url("admin/pos.php") ?>?done=' + r.sale_id, 700);
    } else {
      notify(r.error, false);
    }
  });

  // Ürün arama (canlı)
  const sInput = $('#searchInput');
  const sList  = $('#searchResults');
  let sTimer = null;
  sInput.addEventListener('input', () => {
    clearTimeout(sTimer);
    sTimer = setTimeout(async () => {
      const q = sInput.value.trim();
      if (!q) { sList.innerHTML = ''; return; }
      const r = await api('search', { q });
      if (!r.ok) return;
      if (!r.results.length) { sList.innerHTML = '<div class="text-muted p-2">Sonuç yok.</div>'; return; }
      sList.innerHTML = r.results.map(p => `
        <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" data-id="${p.id}">
          <span>
            <div class="fw-semibold">${escapeHtml(p.name)}</div>
            <small class="text-muted"><i class="bi bi-upc"></i> ${escapeHtml(p.barcode || '-')} · Stok: ${p.stock}</small>
          </span>
          <span class="badge bg-primary rounded-pill">${p.price_fmt}</span>
        </button>`).join('');
    }, 200);
  });
  sList.addEventListener('click', async (e) => {
    const b = e.target.closest('button[data-id]');
    if (!b) return;
    const r = await api('add', { product_id: b.dataset.id, quantity: 1 });
    if (r.ok) { render(r.cart); notify(r.message, true); }
    else notify(r.error, false);
  });

  // Kamera tarama
  let scanner = null;
  const readerDiv = $('#reader');
  const status = $('#scanStatus');
  let lastCode = ''; let lastTs = 0;

  $('#startScanBtn').addEventListener('click', async () => {
    try {
      readerDiv.style.minHeight = '240px';
      $('#startScanBtn').classList.add('d-none');
      $('#stopScanBtn').classList.remove('d-none');
      scanner = new Html5Qrcode('reader');
      status.textContent = 'Kamera başlatılıyor...';
      await scanner.start(
        { facingMode: 'environment' },
        { fps: 10, qrbox: { width: 250, height: 150 } },
        (decoded) => {
          const now = Date.now();
          if (decoded === lastCode && now - lastTs < 1500) return;
          lastCode = decoded; lastTs = now;
          status.textContent = 'Okundu: ' + decoded;
          lookup(decoded);
        },
        () => {}
      );
      status.textContent = 'Barkodu kameranın önüne tutun.';
    } catch (err) {
      status.textContent = 'Kamera açılamadı: ' + err.message;
      $('#startScanBtn').classList.remove('d-none');
      $('#stopScanBtn').classList.add('d-none');
    }
  });
  $('#stopScanBtn').addEventListener('click', async () => {
    if (scanner) { try { await scanner.stop(); await scanner.clear(); } catch (e) {} scanner = null; }
    readerDiv.innerHTML = '';
    readerDiv.style.minHeight = '0';
    status.textContent = '';
    $('#startScanBtn').classList.remove('d-none');
    $('#stopScanBtn').classList.add('d-none');
  });

  refresh();
})();
</script>
<?php include __DIR__ . '/_footer.php'; ?>
