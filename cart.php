<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/cart.php';
$pageTitle = 'Sepet & Barkod Okuyucu';
$details = cart_details($pdo);
include __DIR__ . '/includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h1 class="m-0"><i class="bi bi-cart3"></i> Alışveriş Sepeti</h1>
    <p class="text-muted mb-0">Barkod okuyucu ile hızlı satış yapın.</p>
  </div>
  <a href="<?= url('urunler.php') ?>" class="btn btn-outline-primary"><i class="bi bi-plus-circle"></i> Ürünlere Göz At</a>
</div>

<div class="row g-4">
  <!-- Barkod okuyucu paneli -->
  <div class="col-lg-4">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <i class="bi bi-upc-scan"></i> Barkod Okuyucu
      </div>
      <div class="card-body">
        <form id="barcodeForm" class="mb-3" autocomplete="off">
          <label class="form-label">Barkod Numarası</label>
          <div class="input-group">
            <input type="text" id="barcodeInput" class="form-control form-control-lg" placeholder="Barkodu tarayın veya yazın" autofocus>
            <button type="submit" class="btn btn-primary"><i class="bi bi-plus-lg"></i></button>
          </div>
          <small class="text-muted">Elle giriş veya kamera ile tarama.</small>
        </form>

        <button type="button" id="startScanBtn" class="btn btn-success w-100 mb-2">
          <i class="bi bi-camera-video"></i> Kamera ile Tara
        </button>
        <button type="button" id="stopScanBtn" class="btn btn-outline-danger w-100 mb-2 d-none">
          <i class="bi bi-camera-video-off"></i> Kamerayı Durdur
        </button>

        <div id="reader" class="border rounded" style="width:100%; min-height:0;"></div>
        <div id="scanStatus" class="small text-muted mt-2"></div>
      </div>
    </div>
  </div>

  <!-- Sepet tablosu -->
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-basket"></i> Sepet İçeriği</span>
        <span class="badge bg-primary" id="cartCountBadge"><?= (int)$details['count'] ?> ürün</span>
      </div>
      <div class="table-responsive">
        <table class="table align-middle mb-0" id="cartTable">
          <thead class="table-light">
            <tr>
              <th style="width:70px">Görsel</th>
              <th>Ürün</th>
              <th>Barkod</th>
              <th class="text-end">Birim</th>
              <th style="width:130px" class="text-center">Adet</th>
              <th class="text-end">Ara Toplam</th>
              <th></th>
            </tr>
          </thead>
          <tbody id="cartBody">
            <!-- JS ile doldurulur -->
          </tbody>
          <tfoot>
            <tr>
              <td colspan="5" class="text-end fw-bold">Toplam:</td>
              <td class="text-end fw-bold fs-5 text-primary" id="cartTotal"><?= format_price($details['total']) ?></td>
              <td></td>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="card-footer d-flex justify-content-between gap-2 flex-wrap">
        <button type="button" class="btn btn-outline-secondary" id="clearCartBtn">
          <i class="bi bi-trash"></i> Sepeti Boşalt
        </button>
        <button type="button" class="btn btn-success btn-lg" id="checkoutBtn">
          <i class="bi bi-check2-circle"></i> Sepeti Onayla & Satışı Tamamla
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Bildirim toast -->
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
  const UPLOAD = <?= json_encode(url(UPLOAD_URL . '/')) ?>;

  const $ = (s) => document.querySelector(s);
  const cartBody   = $('#cartBody');
  const cartTotal  = $('#cartTotal');
  const cartBadge  = $('#cartCountBadge');
  const navBadge   = document.getElementById('navCartBadge');
  const toastEl    = $('#cartToast');
  const toastMsg   = $('#cartToastMsg');
  const toast      = new bootstrap.Toast(toastEl, { delay: 2200 });

  function notify(msg, ok = true) {
    toastEl.classList.remove('text-bg-success','text-bg-danger');
    toastEl.classList.add(ok ? 'text-bg-success' : 'text-bg-danger');
    toastMsg.textContent = msg;
    toast.show();
  }

  function fmt(n){ return new Intl.NumberFormat('tr-TR',{minimumFractionDigits:2}).format(n)+' ₺'; }

  function render(cart) {
    cartBody.innerHTML = '';
    if (!cart.items.length) {
      cartBody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-5"><i class="bi bi-basket display-4 d-block mb-2"></i>Sepetiniz boş. Barkod okutun veya ürünler sayfasından ekleyin.</td></tr>';
    } else {
      for (const it of cart.items) {
        const img = it.image ? UPLOAD + it.image : 'https://placehold.co/70x70?text=%20';
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td><img src="${img}" alt="" style="width:60px;height:60px;object-fit:cover;border-radius:.5rem"></td>
          <td><div class="fw-semibold">${it.name}</div></td>
          <td><span class="badge bg-secondary-subtle text-secondary-emphasis"><i class="bi bi-upc"></i> ${it.barcode || '-'}</span></td>
          <td class="text-end">${it.unit_price_fmt}</td>
          <td class="text-center">
            <div class="input-group input-group-sm">
              <button class="btn btn-outline-secondary qty-dec" data-id="${it.id}">−</button>
              <input class="form-control text-center qty-input" data-id="${it.id}" type="number" min="1" value="${it.quantity}" style="max-width:60px">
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
    if (navBadge) { navBadge.textContent = cart.count; navBadge.classList.toggle('d-none', cart.count === 0); }
  }

  async function api(action, data = {}) {
    const method = action === 'get' ? 'GET' : 'POST';
    const body = new FormData();
    body.append('action', action);
    body.append('csrf_token', CSRF);
    for (const [k,v] of Object.entries(data)) body.append(k, v);
    const url = method === 'GET' ? `${API}?action=${action}` : API;
    const res = await fetch(url, { method, body: method==='GET'?undefined:body, credentials:'same-origin' });
    return res.json();
  }

  async function refresh() {
    const r = await api('get');
    if (r.ok) render(r.cart);
  }

  // Barkod ekleme (elle veya taramadan)
  async function lookupBarcode(barcode) {
    const r = await api('lookup', { barcode });
    if (r.ok) { render(r.cart); notify(r.message, true); }
    else notify(r.error, false);
  }

  $('#barcodeForm').addEventListener('submit', (e) => {
    e.preventDefault();
    const val = $('#barcodeInput').value.trim();
    if (!val) return;
    lookupBarcode(val);
    $('#barcodeInput').value = '';
    $('#barcodeInput').focus();
  });

  // Kart tablosu etkileşim
  cartBody.addEventListener('click', async (e) => {
    const b = e.target.closest('button');
    if (!b) return;
    const id = b.dataset.id;
    if (b.classList.contains('row-del')) {
      const r = await api('remove', { product_id: id }); if (r.ok) render(r.cart);
    } else if (b.classList.contains('qty-inc') || b.classList.contains('qty-dec')) {
      const input = cartBody.querySelector(`.qty-input[data-id="${id}"]`);
      let q = parseInt(input.value,10) || 1;
      q += b.classList.contains('qty-inc') ? 1 : -1;
      if (q < 1) q = 1;
      const r = await api('qty', { product_id: id, quantity: q });
      if (r.ok) render(r.cart); else notify(r.error, false);
    }
  });
  cartBody.addEventListener('change', async (e) => {
    const i = e.target.closest('.qty-input');
    if (!i) return;
    const q = Math.max(0, parseInt(i.value,10) || 0);
    const r = await api('qty', { product_id: i.dataset.id, quantity: q });
    if (r.ok) render(r.cart); else notify(r.error, false);
  });

  $('#clearCartBtn').addEventListener('click', async () => {
    if (!confirm('Sepeti boşaltmak istediğinize emin misiniz?')) return;
    const r = await api('clear'); if (r.ok) render(r.cart);
  });

  $('#checkoutBtn').addEventListener('click', async () => {
    if (!confirm('Satışı tamamlamak istediğinize emin misiniz? Stoklar güncellenecektir.')) return;
    const r = await api('checkout');
    if (r.ok) {
      notify(r.message + ' - Toplam: ' + r.total_fmt, true);
      setTimeout(() => location.href = '<?= url("cart.php") ?>?done=' + r.sale_id, 900);
    } else {
      notify(r.error, false);
    }
  });

  // Kamera barkod okuyucu
  let scanner = null;
  const readerDiv = $('#reader');
  const status    = $('#scanStatus');
  let lastCode = ''; let lastTs = 0;

  $('#startScanBtn').addEventListener('click', async () => {
    try {
      readerDiv.style.minHeight = '240px';
      $('#startScanBtn').classList.add('d-none');
      $('#stopScanBtn').classList.remove('d-none');
      scanner = new Html5Qrcode('reader');
      status.textContent = 'Kamera başlatılıyor...';
      await scanner.start({ facingMode: 'environment' },
        { fps: 10, qrbox: { width: 250, height: 120 } },
        (decoded) => {
          const now = Date.now();
          if (decoded === lastCode && now - lastTs < 2000) return;
          lastCode = decoded; lastTs = now;
          status.textContent = 'Okundu: ' + decoded;
          $('#barcodeInput').value = decoded;
          lookupBarcode(decoded);
        },
        () => {}
      );
    } catch (err) {
      status.textContent = 'Kamera hatası: ' + err;
      $('#startScanBtn').classList.remove('d-none');
      $('#stopScanBtn').classList.add('d-none');
    }
  });
  $('#stopScanBtn').addEventListener('click', async () => {
    if (scanner) { try { await scanner.stop(); await scanner.clear(); } catch(e){} scanner = null; }
    readerDiv.innerHTML = ''; readerDiv.style.minHeight = '0';
    status.textContent = 'Kamera durduruldu.';
    $('#startScanBtn').classList.remove('d-none');
    $('#stopScanBtn').classList.add('d-none');
  });

  refresh();

  // ?done=ID -> teşekkür bildirimi
  const params = new URLSearchParams(location.search);
  if (params.get('done')) {
    notify('Satış #' + params.get('done') + ' başarıyla kaydedildi. Teşekkürler!', true);
  }
})();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
