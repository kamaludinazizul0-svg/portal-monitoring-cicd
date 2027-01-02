<?php
/**
 * @var array<string, mixed> $storeInfo
 * @var array<int, array<string, mixed>> $products
 * @var array<int, string> $categories
 */
$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$productsJson = json_encode($products, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $escape((string) $storeInfo['brand']) ?> — Katalog &amp; Pemesanan Kopi Spesialti</title>
    <style>
        :root { --bg: #faf8f5; --surface: #ffffff; --surface-soft: #f5efe6; --espresso: #1c1917; --espresso-2: #29201b; --espresso-3: #433024; --amber: #d97706; --amber-dark: #b45309; --amber-soft: #fef3c7; --border: #e7e0d6; --text: #1c1917; --muted: #645a50; --success: #15803d; --success-bg: #dcfce7; --warn: #b45309; --warn-bg: #fef3c7; --danger: #b91c1c; --danger-bg: #fee2e2; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; background: var(--bg); color: var(--text); line-height: 1.5; min-height: 100vh; display: flex; flex-direction: column; }
        .navbar { background: var(--espresso); color: #f5f5f4; position: sticky; top: 0; z-index: 50; box-shadow: 0 2px 10px rgba(28, 25, 23, 0.25); }
        .nav-inner { max-width: 1180px; margin: 0 auto; padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .brand { display: flex; align-items: center; gap: 10px; text-decoration: none; color: #ffffff; }
        .brand-mark { width: 34px; height: 34px; border-radius: 9px; background: linear-gradient(135deg, #f59e0b, var(--amber-dark)); display: inline-flex; align-items: center; justify-content: center; font-weight: 900; font-size: 1rem; color: #1c1917; box-shadow: 0 2px 8px rgba(217, 119, 6, 0.35); }
        .brand-name { font-weight: 800; font-size: 1.15rem; letter-spacing: -0.02em; line-height: 1.1; }
        .brand-sub { font-size: 0.72rem; color: #d6c7b2; letter-spacing: 0.02em; }
        .nav-links { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .nav-btn { background: transparent; color: #e7e5e4; border: 1px solid transparent; padding: 7px 14px; border-radius: 8px; font-size: 0.88rem; font-weight: 600; cursor: pointer; transition: all 0.15s ease; }
        .nav-btn:hover { background: rgba(255, 255, 255, 0.08); color: #ffffff; }
        .nav-btn.active { background: var(--amber); color: #1c1917; font-weight: 700; }
        .container { max-width: 1180px; width: 100%; margin: 0 auto; padding: 24px 24px 48px; flex: 1; }
        .hero { background: linear-gradient(125deg, var(--espresso-2) 0%, var(--espresso-3) 62%, #5c3d28 100%); color: #ffffff; border-radius: 16px; padding: 30px 32px; margin-bottom: 24px; display: grid; grid-template-columns: 1.4fr 1fr; gap: 24px; align-items: center; box-shadow: 0 12px 28px rgba(41, 32, 27, 0.22); }
        .hero h1 { font-size: clamp(1.45rem, 2.5vw, 1.95rem); font-weight: 800; line-height: 1.25; letter-spacing: -0.02em; margin-bottom: 10px; }
        .hero p { color: #e7ddd0; font-size: 0.92rem; max-width: 540px; }
        .hero-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
        .stat-box { background: rgba(255, 255, 255, 0.09); border: 1px solid rgba(255, 255, 255, 0.14); border-radius: 12px; padding: 14px 12px; text-align: center; }
        .stat-num { font-size: 1.55rem; font-weight: 800; color: #fbbf24; line-height: 1.15; margin-bottom: 4px; }
        .stat-label { font-size: 0.74rem; color: #e7ddd0; font-weight: 500; }
        .section-header { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; }
        .section-title { font-size: 1.25rem; font-weight: 800; color: var(--espresso); }
        .filter-row { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px; }
        .filter-pill { background: var(--surface); color: var(--muted); border: 1px solid var(--border); padding: 6px 14px; border-radius: 999px; font-size: 0.82rem; font-weight: 600; cursor: pointer; transition: all 0.15s ease; }
        .filter-pill:hover { border-color: var(--amber); color: var(--espresso); }
        .filter-pill.active { background: var(--espresso); border-color: var(--espresso); color: #fbbf24; }
        .product-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
        .product-card { background: var(--surface); border: 1px solid var(--border); border-radius: 14px; padding: 16px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 3px 10px rgba(28, 25, 23, 0.04); transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease; }
        .product-card:hover { transform: translateY(-2px); box-shadow: 0 10px 22px rgba(28, 25, 23, 0.09); border-color: #d6c3a5; }
        .cat-badge { display: inline-block; background: var(--amber-soft); color: var(--amber-dark); font-size: 0.68rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em; padding: 3px 8px; border-radius: 6px; margin-bottom: 10px; width: fit-content; }
        .product-name { font-size: 0.96rem; font-weight: 700; color: var(--espresso); margin-bottom: 6px; line-height: 1.3; }
        .product-desc { font-size: 0.8rem; color: var(--muted); margin-bottom: 14px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.4em; }
        .product-footer { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding-top: 10px; border-top: 1px dashed var(--border); }
        .price-wrap { line-height: 1.15; }
        .price { font-size: 0.94rem; font-weight: 800; color: var(--espresso); }
        .unit { font-size: 0.72rem; color: var(--muted); font-weight: 500; }
        .add-btn { background: var(--amber); color: #1c1917; border: none; border-radius: 8px; padding: 7px 11px; font-size: 0.78rem; font-weight: 700; cursor: pointer; white-space: nowrap; }
        .add-btn:hover { background: #f59e0b; }
        .view-section { display: none; }
        .view-section.active { display: block; }
        .panel { background: var(--surface); border: 1px solid var(--border); border-radius: 14px; padding: 22px; box-shadow: 0 3px 10px rgba(28, 25, 23, 0.04); }
        .checkout-grid { display: grid; grid-template-columns: 1.35fr 1fr; gap: 20px; align-items: start; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px 8px; border-bottom: 1px solid var(--border); text-align: left; font-size: 0.88rem; }
        th { font-size: 0.76rem; text-transform: uppercase; color: var(--muted); letter-spacing: 0.04em; }
        .qty-ctrl { display: inline-flex; align-items: center; gap: 6px; }
        .qty-btn { width: 26px; height: 26px; border-radius: 6px; border: 1px solid var(--border); background: var(--surface-soft); cursor: pointer; font-weight: 700; }
        .del-btn { background: var(--danger-bg); color: var(--danger); border: none; border-radius: 6px; padding: 5px 9px; font-size: 0.76rem; font-weight: 600; cursor: pointer; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 0.82rem; font-weight: 700; margin-bottom: 5px; color: var(--espresso); }
        input, select, textarea { width: 100%; padding: 9px 12px; border: 1px solid var(--border); border-radius: 8px; font-family: inherit; font-size: 0.9rem; background: #fffdfb; }
        .submit-btn { width: 100%; background: var(--espresso); color: #fbbf24; border: none; border-radius: 10px; padding: 12px 16px; font-size: 0.94rem; font-weight: 700; cursor: pointer; }
        .total-row { display: flex; justify-content: space-between; align-items: center; padding: 14px 0 8px; font-size: 1.05rem; font-weight: 800; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; }
        .badge-warn { background: var(--warn-bg); color: var(--warn); }
        .badge-ok { background: var(--success-bg); color: var(--success); }
        .pay-btn { background: var(--success); color: #ffffff; border: none; border-radius: 7px; padding: 6px 12px; font-size: 0.78rem; font-weight: 700; cursor: pointer; }
        .empty-state { text-align: center; padding: 36px 20px; color: var(--muted); font-size: 0.92rem; }
        .toast { position: fixed; bottom: 22px; right: 22px; background: var(--espresso); color: #fef3c7; border-left: 4px solid var(--amber); padding: 12px 18px; border-radius: 10px; font-size: 0.88rem; font-weight: 600; box-shadow: 0 10px 26px rgba(0, 0, 0, 0.28); opacity: 0; transform: translateY(14px); pointer-events: none; transition: all 0.2s ease; z-index: 100; }
        .toast.show { opacity: 1; transform: translateY(0); }
        footer { background: var(--surface); border-top: 1px solid var(--border); color: var(--muted); font-size: 0.82rem; text-align: center; padding: 16px 20px; }
        @media (max-width: 980px) { .hero { grid-template-columns: 1fr; } .product-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } .checkout-grid { grid-template-columns: 1fr; } }
        @media (max-width: 560px) { .product-grid { grid-template-columns: 1fr; } .nav-inner { flex-direction: column; align-items: flex-start; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-inner">
            <a href="#" class="brand" data-view="katalog">
                <span class="brand-mark">NB</span>
                <div>
                    <div class="brand-name"><?= $escape((string) $storeInfo['brand']) ?></div>
                    <div class="brand-sub"><?= $escape((string) $storeInfo['tagline']) ?></div>
                </div>
            </a>
            <div class="nav-links">
                <button type="button" class="nav-btn active" data-view="katalog">Katalog Produk</button>
                <button type="button" class="nav-btn" data-view="pemesanan">Form Pemesanan (<span id="navCartCount">0</span>)</button>
                <button type="button" class="nav-btn" data-view="riwayat">Riwayat Transaksi</button>
            </div>
        </div>
    </nav>
    <main class="container">
        <section class="hero">
            <div>
                <h1><?= $escape((string) $storeInfo['hero_title']) ?></h1>
                <p><?= $escape((string) $storeInfo['hero_subtitle']) ?></p>
            </div>
            <div class="hero-stats">
                <div class="stat-box"><div class="stat-num"><?= count($products) ?></div><div class="stat-label">Pilihan Produk</div></div>
                <div class="stat-box"><div class="stat-num" id="statPending">0</div><div class="stat-label">Menunggu Bayar</div></div>
                <div class="stat-box"><div class="stat-num" id="statPaid">0</div><div class="stat-label">Transaksi Lunas</div></div>
            </div>
        </section>
        <section id="view-katalog" class="view-section active">
            <div class="section-header"><h2 class="section-title">Katalog Kopi &amp; Suplai Usaha</h2></div>
            <div class="filter-row" id="filterRow">
                <?php foreach ($categories as $idx => $cat): ?>
                    <button type="button" class="filter-pill <?= $idx === 0 ? 'active' : '' ?>" data-category="<?= $escape($cat) ?>"><?= $escape($cat) ?></button>
                <?php endforeach; ?>
            </div>
            <div class="product-grid" id="productGrid">
                <?php foreach ($products as $p): ?>
                    <article class="product-card" data-category="<?= $escape((string) $p['category']) ?>">
                        <div>
                            <span class="cat-badge"><?= $escape((string) $p['category']) ?></span>
                            <h3 class="product-name"><?= $escape((string) $p['name']) ?></h3>
                            <p class="product-desc"><?= $escape((string) $p['description']) ?></p>
                        </div>
                        <div class="product-footer">
                            <div class="price-wrap">
                                <div class="price">Rp <?= number_format((int) $p['price'], 0, ',', '.') ?></div>
                                <div class="unit">/ <?= $escape((string) $p['unit']) ?></div>
                            </div>
                            <button type="button" class="add-btn" data-add="<?= $escape((string) $p['id']) ?>">+ Keranjang</button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
        <section id="view-pemesanan" class="view-section">
            <div class="section-header"><h2 class="section-title">Form Pemesanan &amp; Keranjang Belanja</h2></div>
            <div class="checkout-grid">
                <div class="panel"><h3 style="margin-bottom:12px;font-size:1rem;">Ringkasan Keranjang</h3><div id="cartContainer"></div></div>
                <div class="panel">
                    <h3 style="margin-bottom:14px;font-size:1rem;">Data Pemesan</h3>
                    <form id="orderForm">
                        <div class="form-group"><label for="customerName">Nama Pemesan / Nama Usaha</label><input type="text" id="customerName" required placeholder="Contoh: Kedai Kopi Senja"></div>
                        <div class="form-group"><label for="customerPhone">Nomor WhatsApp</label><input type="tel" id="customerPhone" required placeholder="0812xxxxxxxx"></div>
                        <div class="form-group"><label for="paymentMethod">Metode Pembayaran</label><select id="paymentMethod" required><option value="QRIS">QRIS (Instan)</option><option value="Transfer Bank (BCA/BRI/Mandiri)">Transfer Bank (BCA / BRI / Mandiri)</option><option value="COD (Bayar di Tempat)">COD (Bayar di Tempat)</option></select></div>
                        <div class="form-group"><label for="orderNotes">Catatan Pesanan (Opsional)</label><textarea id="orderNotes" rows="2" placeholder="Contoh: Giling medium untuk V60 / kirim besok pagi"></textarea></div>
                        <button type="submit" class="submit-btn">Konfirmasi Pesanan</button>
                    </form>
                </div>
            </div>
        </section>
        <section id="view-riwayat" class="view-section">
            <div class="section-header"><h2 class="section-title">Riwayat Transaksi Pemesanan</h2></div>
            <div class="panel" id="historyContainer"></div>
        </section>
    </main>
    <footer>&copy; <?= $escape((string) $storeInfo['year']) ?> <strong><?= $escape((string) $storeInfo['brand']) ?> Roastery</strong> &bull; <?= $escape((string) $storeInfo['address']) ?> &bull; WhatsApp: <?= $escape((string) $storeInfo['whatsapp']) ?></footer>
    <div class="toast" id="toast"></div>
    <script>
        (function () {
            const PRODUCTS = <?= $productsJson ?: '[]' ?>;
            const CART_KEY = 'nusabean_cart_v1';
            const ORDERS_KEY = 'nusabean_orders_v1';
            let cart = JSON.parse(localStorage.getItem(CART_KEY) || '[]');
            let orders = JSON.parse(localStorage.getItem(ORDERS_KEY) || '[]');
            const formatRp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
            const toastEl = document.getElementById('toast');
            let toastTimer = null;
            function showToast(msg) { toastEl.textContent = msg; toastEl.classList.add('show'); clearTimeout(toastTimer); toastTimer = setTimeout(() => toastEl.classList.remove('show'), 2400); }
            function saveState() { localStorage.setItem(CART_KEY, JSON.stringify(cart)); localStorage.setItem(ORDERS_KEY, JSON.stringify(orders)); updateCounters(); }
            function updateCounters() {
                document.getElementById('navCartCount').textContent = String(cart.reduce((s, i) => s + i.qty, 0));
                document.getElementById('statPending').textContent = String(orders.filter(o => o.status === 'Menunggu Bayar').length);
                document.getElementById('statPaid').textContent = String(orders.filter(o => o.status === 'Lunas').length);
            }
            function switchView(v) {
                document.querySelectorAll('.view-section').forEach(sec => sec.classList.toggle('active', sec.id === 'view-' + v));
                document.querySelectorAll('.nav-btn').forEach(btn => btn.classList.toggle('active', btn.dataset.view === v));
                if (v === 'pemesanan') renderCart();
                if (v === 'riwayat') renderHistory();
            }
            function esc(str) { return String(str).replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m])); }
            document.querySelectorAll('[data-view]').forEach(el => el.addEventListener('click', (e) => { e.preventDefault(); switchView(el.dataset.view); window.scrollTo({ top: 0, behavior: 'smooth' }); }));
            document.querySelectorAll('.filter-pill').forEach(pill => pill.addEventListener('click', () => {
                document.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
                pill.classList.add('active');
                const cat = pill.dataset.category;
                document.querySelectorAll('.product-card').forEach(card => card.style.display = (cat === 'Semua' || card.dataset.category === cat) ? 'flex' : 'none');
            }));
            document.querySelectorAll('[data-add]').forEach(btn => btn.addEventListener('click', () => {
                const prod = PRODUCTS.find(p => p.id === btn.dataset.add);
                if (!prod) return;
                const ex = cart.find(i => i.id === prod.id);
                if (ex) ex.qty += 1; else cart.push({ id: prod.id, name: prod.name, price: prod.price, unit: prod.unit, qty: 1 });
                saveState(); showToast(prod.name + ' ditambahkan ke keranjang');
            }));
            function renderCart() {
                const c = document.getElementById('cartContainer');
                if (!cart.length) { c.innerHTML = '<div class="empty-state">Keranjang belanja masih kosong.<br>Silakan pilih produk kopi dari menu <strong>Katalog Produk</strong>.</div>'; return; }
                let subtotal = 0;
                const rows = cart.map((item, idx) => { const lt = item.price * item.qty; subtotal += lt; return `<tr><td><strong>${esc(item.name)}</strong><br><span style="color:#645a50;font-size:0.78rem;">${formatRp(item.price)} / ${esc(item.unit)}</span></td><td><div class="qty-ctrl"><button type="button" class="qty-btn" data-qty-dec="${idx}">-</button><span>${item.qty}</span><button type="button" class="qty-btn" data-qty-inc="${idx}">+</button></div></td><td style="font-weight:700;">${formatRp(lt)}</td><td><button type="button" class="del-btn" data-del="${idx}">Hapus</button></td></tr>`; }).join('');
                c.innerHTML = `<table><thead><tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th><th>Aksi</th></tr></thead><tbody>${rows}</tbody></table><div class="total-row"><span>Total Pembayaran</span><span style="color:#b45309;">${formatRp(subtotal)}</span></div>`;
                c.querySelectorAll('[data-qty-dec]').forEach(b => b.addEventListener('click', () => { const i = +b.dataset.qtyDec; if (cart[i].qty > 1) cart[i].qty -= 1; else cart.splice(i, 1); saveState(); renderCart(); }));
                c.querySelectorAll('[data-qty-inc]').forEach(b => b.addEventListener('click', () => { cart[+b.dataset.qtyInc].qty += 1; saveState(); renderCart(); }));
                c.querySelectorAll('[data-del]').forEach(b => b.addEventListener('click', () => { cart.splice(+b.dataset.del, 1); saveState(); renderCart(); }));
            }
            function renderHistory() {
                const c = document.getElementById('historyContainer');
                if (!orders.length) { c.innerHTML = '<div class="empty-state">Belum ada transaksi pemesanan.<br>Pesanan yang Anda konfirmasi akan tercatat di halaman ini.</div>'; return; }
                const rows = orders.map((o, idx) => `<tr><td><strong>${esc(o.id)}</strong><br><span style="color:#645a50;font-size:0.76rem;">${esc(o.date)}</span></td><td><strong>${esc(o.customer)}</strong><br><span style="color:#645a50;font-size:0.78rem;">${o.items.map(it => esc(it.name) + ' (' + it.qty + 'x)').join(', ')}</span></td><td>${esc(o.method)}</td><td style="font-weight:700;">${formatRp(o.total)}</td><td><span class="badge ${o.status === 'Lunas' ? 'badge-ok' : 'badge-warn'}">${esc(o.status)}</span></td><td>${o.status === 'Lunas' ? '<span style="color:#15803d;font-weight:700;font-size:0.8rem;">Selesai</span>' : '<button type="button" class="pay-btn" data-pay="' + idx + '">Konfirmasi Bayar</button>'}</td></tr>`).join('');
                c.innerHTML = `<table><thead><tr><th>Kode / Waktu</th><th>Pemesan &amp; Item</th><th>Metode</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead><tbody>${rows}</tbody></table>`;
                c.querySelectorAll('[data-pay]').forEach(b => b.addEventListener('click', () => { orders[+b.dataset.pay].status = 'Lunas'; saveState(); renderHistory(); showToast('Pembayaran berhasil dikonfirmasi!'); }));
            }
            document.getElementById('orderForm').addEventListener('submit', (e) => {
                e.preventDefault();
                if (!cart.length) { showToast('Keranjang masih kosong, pilih produk dulu.'); return; }
                const o = { id: 'NB-' + String(Date.now()).slice(-6), date: new Date().toLocaleString('id-ID'), customer: document.getElementById('customerName').value.trim(), phone: document.getElementById('customerPhone').value.trim(), method: document.getElementById('paymentMethod').value, notes: document.getElementById('orderNotes').value.trim(), items: cart.slice(), total: cart.reduce((s, i) => s + i.price * i.qty, 0), status: 'Menunggu Bayar' };
                orders.unshift(o); cart = []; saveState(); e.target.reset(); showToast('Pesanan ' + o.id + ' berhasil dibuat!'); switchView('riwayat');
            });
            updateCounters();
        })();
    </script>
</body>
</html>
