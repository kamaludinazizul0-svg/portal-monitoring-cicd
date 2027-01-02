(function () {
const DATA = window.__NUSABEAN_DATA__ || {};
const PRODUCTS = DATA.products || [];
const PROMOS = (DATA.store && DATA.store.promos) || [];
const SAMPLE_ORDER = DATA.store ? DATA.store.sample_order : null;
const CART_KEY = 'nusabean_v2_cart';
const ORDERS_KEY = 'nusabean_v2_orders';
const VOUCHER_KEY = 'nusabean_v2_voucher';
let cart = JSON.parse(localStorage.getItem(CART_KEY) || '[]');
let orders = JSON.parse(localStorage.getItem(ORDERS_KEY) || 'null');
if (!Array.isArray(orders) || orders.length === 0) {
orders = SAMPLE_ORDER ? [SAMPLE_ORDER] : [];
}
let activeVoucher = localStorage.getItem(VOUCHER_KEY) || '';
let activeCategory = 'Semua';
const rp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
const esc = (s) => String(s || '').replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
const fallbackSvg = (label) => {
const safe = esc(label).slice(0, 26);
const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="700" height="420"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#14281d"/><stop offset="100%" stop-color="#5c3a21"/></linearGradient></defs><rect width="700" height="420" fill="url(#g)"/><circle cx="350" cy="180" r="64" fill="rgba(246,196,83,0.16)" stroke="#f6c453" stroke-width="2"/><text x="350" y="190" text-anchor="middle" fill="#f6c453" font-family="Georgia,serif" font-size="38" font-weight="bold">NB</text><text x="350" y="290" text-anchor="middle" fill="#f5efe6" font-family="sans-serif" font-size="22" font-weight="bold">${safe}</text></svg>`;
return 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(svg);
};
document.querySelectorAll('img[data-fallback]').forEach(img => {
img.addEventListener('error', () => { img.src = fallbackSvg(img.dataset.fallback); }, { once: true });
});
let toastTimer;
function toast(msg) {
const el = document.getElementById('toast');
el.textContent = msg;
el.classList.add('show');
clearTimeout(toastTimer);
toastTimer = setTimeout(() => el.classList.remove('show'), 2500);
}
function save() {
localStorage.setItem(CART_KEY, JSON.stringify(cart));
localStorage.setItem(ORDERS_KEY, JSON.stringify(orders));
localStorage.setItem(VOUCHER_KEY, activeVoucher);
updateHeaderCart();
}
function calcTotals() {
const subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);
const promo = PROMOS.find(p => p.code === activeVoucher);
let discount = 0;
let voucherError = '';
if (activeVoucher && promo) {
if (subtotal < promo.min_spend) {
voucherError = `Minimum belanja ${rp(promo.min_spend)} untuk kode ${promo.code}.`;
} else {
discount = Math.round(subtotal * (promo.value / 100));
}
} else if (activeVoucher) {
voucherError = 'Kode voucher tidak ditemukan.';
}
const courierSel = document.getElementById('cCourier');
const shipping = cart.length > 0 && courierSel ? Number(courierSel.value) : 0;
const total = Math.max(0, subtotal - discount) + shipping;
return { subtotal, discount, shipping, total, voucherError, promo };
}
function updateHeaderCart() {
const qty = cart.reduce((s, i) => s + i.qty, 0);
const { total } = calcTotals();
document.getElementById('cartBadge').textContent = String(qty);
document.getElementById('cartMiniTotal').textContent = rp(total);
}
function addToCart(productId, grindLabel, qty) {
const p = PRODUCTS.find(x => x.id === productId);
if (!p) return;
const grind = grindLabel || (p.needs_grind ? 'Biji Utuh (Whole Bean)' : 'Standar Kemasan');
const ex = cart.find(i => i.id === p.id && i.grind === grind);
if (ex) ex.qty += (qty || 1);
else cart.push({ id: p.id, name: p.name, price: p.price, unit: p.unit, grind, qty: qty || 1 });
save();
toast(`${p.name} masuk ke keranjang`);
}
function applyFilters() {
const q = document.getElementById('searchInput').value.trim().toLowerCase();
const sort = document.getElementById('sortSelect').value;
const grid = document.getElementById('catalogGrid');
const cards = Array.from(grid.querySelectorAll('.prod-card'));
let visible = 0;
cards.forEach(c => {
const matchCat = activeCategory === 'Semua' || c.dataset.cat === activeCategory;
const matchQ = !q || c.dataset.search.includes(q);
c.style.display = (matchCat && matchQ) ? 'flex' : 'none';
if (matchCat && matchQ) visible++;
});
cards.sort((a, b) => {
if (sort === 'price_asc') return Number(a.dataset.price) - Number(b.dataset.price);
if (sort === 'price_desc') return Number(b.dataset.price) - Number(a.dataset.price);
if (sort === 'bestseller') return Number(b.dataset.sold) - Number(a.dataset.sold);
return a.dataset.id.localeCompare(b.dataset.id);
});
cards.forEach(c => grid.appendChild(c));
document.getElementById('resultCounter').textContent = `Menampilkan ${visible} produk`;
}
document.querySelectorAll('#filterRow .pill').forEach(btn => btn.addEventListener('click', () => {
document.querySelectorAll('#filterRow .pill').forEach(b => b.classList.remove('active'));
btn.classList.add('active');
activeCategory = btn.dataset.cat;
applyFilters();
}));
document.getElementById('searchInput').addEventListener('input', applyFilters);
document.getElementById('sortSelect').addEventListener('change', applyFilters);
document.querySelectorAll('[data-quick-add]').forEach(b => b.addEventListener('click', () => addToCart(b.dataset.quickAdd)));
document.querySelectorAll('[data-copy-voucher]').forEach(b => b.addEventListener('click', () => {
activeVoucher = b.dataset.copyVoucher;
document.getElementById('voucherInput').value = activeVoucher;
save();
toast(`Voucher ${activeVoucher} siap dipakai di keranjang!`);
}));
document.querySelectorAll('[data-apply-voucher]').forEach(b => b.addEventListener('click', () => {
activeVoucher = b.dataset.applyVoucher;
document.getElementById('voucherInput').value = activeVoucher;
save();
renderCart();
document.getElementById('cartDrawerBackdrop').classList.add('open');
toast(`Voucher ${activeVoucher} diterapkan!`);
}));
function openDetail(id) {
const p = PRODUCTS.find(x => x.id === id);
if (!p) return;
let selectedGrind = p.needs_grind ? 'Biji Utuh (Whole Bean)' : 'Standar Kemasan';
const grinds = ['Biji Utuh (Whole Bean)', 'Halus (Espresso)', 'Medium (V60 / Drip)', 'Kasar (Cold Brew / FP)'];
const grindHtml = p.needs_grind ? `
<div style="font-size:0.78rem;font-weight:800;color:var(--forest);">Pilih Ukuran Gilingan:</div>
<div class="grind-options" id="grindChoices">
${grinds.map((g, i) => `<button type="button" class="grind-btn ${i===0?'active':''}" data-grind="${esc(g)}">${esc(g)}</button>`).join('')}
</div>` : `<div style="font-size:0.78rem;color:var(--muted);margin-bottom:12px;">Kemasan: <strong>Standar Original (${esc(p.unit)})</strong></div>`;
document.getElementById('detailContent').innerHTML = `
<div class="detail-img"><img src="${esc(p.image_url)}" alt="${esc(p.name)}"></div>
<div class="detail-body">
<div class="prod-cat">${esc(p.category)} &bull; ${esc(p.badge)}</div>
<h3 style="font-family:Georgia,serif;font-size:1.35rem;color:var(--forest);margin-bottom:6px;">${esc(p.name)}</h3>
<div style="font-size:0.8rem;color:var(--muted);margin-bottom:8px;">&#9733; ${p.rating} &bull; ${p.sold} terjual</div>
<p style="font-size:0.85rem;color:var(--text);margin-bottom:10px;">${esc(p.description)}</p>
<div class="note-row">${p.notes.map(n => `<span class="note-chip">${esc(n)}</span>`).join('')}</div>
<div class="spec-grid">
<div><div class="spec-lbl">Asal / Bahan</div><div class="spec-val">${esc(p.origin)}</div></div>
<div><div class="spec-lbl">Profil / Tipe</div><div class="spec-val">${esc(p.roast)}</div></div>
<div><div class="spec-lbl">Ketinggian / Spek</div><div class="spec-val">${esc(p.altitude)}</div></div>
<div><div class="spec-lbl">Proses</div><div class="spec-val">${esc(p.process)}</div></div>
</div>
${grindHtml}
<div style="display:flex;align-items:baseline;gap:8px;margin-bottom:12px;">
<span style="font-size:1.3rem;font-weight:900;color:var(--espresso);">${rp(p.price)}</span>
<span style="font-size:0.8rem;color:var(--muted);">/ ${esc(p.unit)}</span>
<span class="price-old">${rp(p.original_price)}</span>
</div>
<button type="button" class="btn-primary" style="width:100%;justify-content:center;" id="detailAddBtn">+ Tambah ke Keranjang</button>
</div>`;
const dImg = document.querySelector('#detailContent img');
dImg.addEventListener('error', () => { dImg.src = fallbackSvg(p.name); }, { once: true });
document.querySelectorAll('#grindChoices .grind-btn').forEach(gb => gb.addEventListener('click', () => {
document.querySelectorAll('#grindChoices .grind-btn').forEach(x => x.classList.remove('active'));
gb.classList.add('active');
selectedGrind = gb.dataset.grind;
}));
document.getElementById('detailAddBtn').addEventListener('click', () => {
addToCart(p.id, selectedGrind, 1);
document.getElementById('detailBackdrop').classList.remove('open');
});
document.getElementById('detailBackdrop').classList.add('open');
}
document.querySelectorAll('[data-open-detail]').forEach(b => b.addEventListener('click', () => openDetail(b.dataset.openDetail)));
function renderCart() {
const wrap = document.getElementById('cartItemsWrap');
if (!cart.length) {
wrap.innerHTML = '<div style="text-align:center;padding:24px 12px;color:var(--muted);font-size:0.86rem;">Keranjang masih kosong.<br>Tambahkan produk kopi dari katalog terlebih dahulu.</div>';
} else {
wrap.innerHTML = cart.map((it, idx) => `
<div class="cart-item">
<div>
<strong>${esc(it.name)}</strong>
<div style="font-size:0.74rem;color:var(--muted);">${esc(it.grind)} &bull; ${rp(it.price)}/${esc(it.unit)}</div>
<div class="qty-ctrl">
<button type="button" class="qty-btn" data-dec="${idx}">-</button>
<span>${it.qty}</span>
<button type="button" class="qty-btn" data-inc="${idx}">+</button>
<button type="button" style="border:none;background:none;color:var(--danger);font-size:0.74rem;font-weight:700;cursor:pointer;margin-left:6px;" data-rem="${idx}">Hapus</button>
</div>
</div>
<strong style="white-space:nowrap;">${rp(it.price * it.qty)}</strong>
</div>`).join('');
wrap.querySelectorAll('[data-dec]').forEach(b => b.addEventListener('click', () => { const i = +b.dataset.dec; if (cart[i].qty > 1) cart[i].qty--; else cart.splice(i, 1); save(); renderCart(); }));
wrap.querySelectorAll('[data-inc]').forEach(b => b.addEventListener('click', () => { cart[+b.dataset.inc].qty++; save(); renderCart(); }));
wrap.querySelectorAll('[data-rem]').forEach(b => b.addEventListener('click', () => { cart.splice(+b.dataset.rem, 1); save(); renderCart(); }));
}
document.getElementById('voucherInput').value = activeVoucher;
const { subtotal, discount, shipping, total, voucherError, promo } = calcTotals();
const fb = document.getElementById('voucherFeedback');
if (voucherError) { fb.style.color = 'var(--danger)'; fb.textContent = voucherError; }
else if (promo && discount > 0) { fb.style.color = 'var(--ok)'; fb.textContent = `Voucher ${promo.code} aktif — hemat ${rp(discount)}!`; }
else { fb.textContent = ''; }
document.getElementById('cartSummaryBox').innerHTML = `
<div class="sum-line"><span>Subtotal</span><span>${rp(subtotal)}</span></div>
<div class="sum-line" style="color:var(--ok);"><span>Potongan Voucher ${activeVoucher && discount > 0 ? '('+esc(activeVoucher)+')' : ''}</span><span>- ${rp(discount)}</span></div>
<div class="sum-line"><span>Ongkos Kirim</span><span>${rp(shipping)}</span></div>
<div class="sum-total"><span>Total Bayar</span><span>${rp(total)}</span></div>`;
}
document.getElementById('openCartBtn').addEventListener('click', () => { renderCart(); document.getElementById('cartDrawerBackdrop').classList.add('open'); });
document.getElementById('applyVoucherBtn').addEventListener('click', () => {
activeVoucher = document.getElementById('voucherInput').value.trim().toUpperCase();
save(); renderCart();
});
document.getElementById('cCourier').addEventListener('change', () => { updateHeaderCart(); renderCart(); });
document.getElementById('checkoutForm').addEventListener('submit', (e) => {
e.preventDefault();
if (!cart.length) { toast('Keranjang masih kosong, pilih produk dulu!'); return; }
const { subtotal, discount, shipping, total, voucherError } = calcTotals();
const courierSel = document.getElementById('cCourier');
const order = {
id: 'INV-NB' + String(Date.now()).slice(-4),
date: new Date().toLocaleString('id-ID') + ' WIB',
customer: document.getElementById('cName').value.trim(),
phone: document.getElementById('cPhone').value.trim(),
address: document.getElementById('cAddress').value.trim(),
courier: courierSel.options[courierSel.selectedIndex].dataset.label,
shipping,
method: document.getElementById('cMethod').value,
voucher: (!voucherError && discount > 0) ? activeVoucher : '-',
discount: (!voucherError && discount > 0) ? discount : 0,
subtotal,
total,
notes: document.getElementById('cNotes').value.trim() || '-',
status: 'Menunggu Bayar',
items: cart.slice()
};
orders.unshift(order);
cart = [];
save();
e.target.reset();
document.getElementById('cartDrawerBackdrop').classList.remove('open');
renderOrders();
openInvoice(0);
toast(`Pesanan ${order.id} berhasil dibuat!`);
});
function renderOrders() {
const wrap = document.getElementById('ordersTableWrap');
if (!orders.length) {
wrap.innerHTML = '<div style="text-align:center;padding:24px;color:var(--muted);">Belum ada pesanan tercatat.</div>';
return;
}
const rows = orders.map((o, i) => `
<tr>
<td><strong>${esc(o.id)}</strong><br><span style="font-size:0.74rem;color:var(--muted);">${esc(o.date)}</span></td>
<td><strong>${esc(o.customer)}</strong><br><span style="font-size:0.76rem;color:var(--muted);">${o.items.length} jenis produk &bull; ${esc(o.phone)}</span></td>
<td>${esc(o.method)}</td>
<td style="font-weight:800;">${rp(o.total)}</td>
<td><span class="badge ${o.status === 'Lunas' ? 'badge-ok' : 'badge-warn'}">${esc(o.status)}</span></td>
<td><button type="button" class="btn-receipt" data-inv="${i}">Lihat / Cetak Struk</button></td>
</tr>`).join('');
wrap.innerHTML = `<table><thead><tr><th>No. Invoice / Waktu</th><th>Pemesan</th><th>Pembayaran</th><th>Total</th><th>Status</th><th>Struk</th></tr></thead><tbody>${rows}</tbody></table>`;
wrap.querySelectorAll('[data-inv]').forEach(b => b.addEventListener('click', () => openInvoice(+b.dataset.inv)));
}
function openInvoice(index) {
const o = orders[index];
if (!o) return;
const rows = o.items.map(it => `
<tr>
<td><strong>${esc(it.name)}</strong><br><span style="font-size:0.74rem;color:var(--muted);">${esc(it.grind || 'Standar')}</span></td>
<td style="text-align:center;">${it.qty}</td>
<td style="text-align:right;">${rp(it.price)}</td>
<td style="text-align:right;font-weight:700;">${rp(it.price * it.qty)}</td>
</tr>`).join('');
document.getElementById('invoiceContent').innerHTML = `
<div class="inv-header">
<div>
<div class="inv-brand">NusaBean Roastery</div>
<div style="font-size:0.78rem;color:var(--muted);">Jl. KH. Wahid Hasyim No. 88, Jombang &bull; WA: 0812-3456-7890</div>
</div>
<div style="text-align:right;">
<div style="font-size:0.72rem;font-weight:800;color:var(--copper);letter-spacing:0.08em;">INVOICE RESMI</div>
<div style="font-size:1.05rem;font-weight:900;color:var(--forest);">${esc(o.id)}</div>
<span class="badge ${o.status === 'Lunas' ? 'badge-ok' : 'badge-warn'}">${esc(o.status.toUpperCase())}</span>
</div>
</div>
<div class="inv-meta">
<div><strong>Pemesan:</strong> ${esc(o.customer)}<br><strong>WhatsApp:</strong> ${esc(o.phone)}<br><strong>Alamat:</strong> ${esc(o.address)}</div>
<div><strong>Tanggal:</strong> ${esc(o.date)}<br><strong>Kurir:</strong> ${esc(o.courier)}<br><strong>Metode Bayar:</strong> ${esc(o.method)}</div>
</div>
<table style="min-width:100%;">
<thead><tr><th>Produk &amp; Gilingan</th><th style="text-align:center;">Qty</th><th style="text-align:right;">Harga</th><th style="text-align:right;">Subtotal</th></tr></thead>
<tbody>${rows}</tbody>
</table>
<div class="sum-box" style="margin-top:14px;">
<div class="sum-line"><span>Subtotal Produk</span><span>${rp(o.subtotal)}</span></div>
<div class="sum-line" style="color:var(--ok);"><span>Diskon Voucher (${esc(o.voucher || '-')})</span><span>- ${rp(o.discount || 0)}</span></div>
<div class="sum-line"><span>Ongkos Kirim</span><span>${rp(o.shipping || 0)}</span></div>
<div class="sum-total"><span>TOTAL TAGIHAN</span><span>${rp(o.total)}</span></div>
</div>
<div style="font-size:0.78rem;color:var(--muted);margin-top:10px;">Catatan: ${esc(o.notes || '-')}</div>
<div class="inv-actions">
${o.status !== 'Lunas' ? `<button type="button" class="btn-outline" id="markPaidBtn">Tandai Lunas</button>` : ''}
<button type="button" class="btn-primary" id="printInvBtn">Cetak Struk / PDF</button>
<button type="button" class="btn-detail" data-close="invoiceModalBackdrop">Tutup</button>
</div>`;
const mp = document.getElementById('markPaidBtn');
if (mp) mp.addEventListener('click', () => { orders[index].status = 'Lunas'; save(); renderOrders(); openInvoice(index); toast(`Invoice ${o.id} ditandai LUNAS!`); });
document.getElementById('printInvBtn').addEventListener('click', () => window.print());
document.querySelector('#invoiceContent [data-close]').addEventListener('click', () => document.getElementById('invoiceModalBackdrop').classList.remove('open'));
document.getElementById('invoiceModalBackdrop').classList.add('open');
}
document.querySelectorAll('[data-close]').forEach(btn => btn.addEventListener('click', () => {
document.getElementById(btn.dataset.close).classList.remove('open');
}));
document.querySelectorAll('.backdrop, .drawer-backdrop').forEach(bd => bd.addEventListener('click', (e) => {
if (e.target === bd) bd.classList.remove('open');
}));
renderOrders();
updateHeaderCart();
})();
