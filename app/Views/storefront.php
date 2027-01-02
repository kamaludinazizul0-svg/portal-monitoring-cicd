<?php
$e = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$rp = static fn (int $n): string => 'Rp ' . number_format($n, 0, ',', '.');
$payload = json_encode(['store' => $storeInfo, 'products' => $products, 'categories' => $categories], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $e((string) $storeInfo['brand']) ?> Roastery — Katalog Kopi Spesialti &amp; Suplai Kafe</title>
<link rel="stylesheet" href="assets/style.css?v=3">
</head>
<body>
<div class="promo-bar">
<span>Promo Spesial Roastery: Gunakan <strong>NUSABEAN15</strong> (Diskon 15% semua produk) atau <strong>KAFE20</strong> (Diskon 20% B2B min. Rp 500.000)</span>
<button type="button" class="copy-voucher-btn" data-copy-voucher="NUSABEAN15">Salin NUSABEAN15</button>
</div>
<header class="header">
<div class="header-inner">
<a href="#beranda" class="brand"><span class="brand-mark">NB</span><div><div class="brand-title"><?= $e((string) $storeInfo['brand']) ?></div><div class="brand-sub"><?= $e((string) $storeInfo['subbrand']) ?></div></div></a>
<nav class="nav-menu" aria-label="Navigasi Utama">
<a href="#beranda">Beranda</a><a href="#keunggulan">Keunggulan</a><a href="#katalog">Katalog</a><a href="#promo-b2b">Promo B2B</a><a href="#testimoni">Testimoni</a><a href="#riwayat">Riwayat &amp; Invoice</a>
</nav>
<button type="button" class="cart-trigger" id="openCartBtn"><span>Keranjang</span><span class="cart-count-badge" id="cartBadge">0</span><span id="cartMiniTotal">Rp 0</span></button>
</div>
</header>
<main class="wrap">
<section id="beranda" class="hero-sec">
<div class="hero-grid">
<div>
<div class="eyebrow"><?= $e((string) $storeInfo['hero_eyebrow']) ?></div>
<h1 class="hero-title"><?= $e((string) $storeInfo['hero_title']) ?></h1>
<p class="hero-desc"><?= $e((string) $storeInfo['hero_subtitle']) ?></p>
<div class="hero-actions"><a href="#katalog" class="btn-primary">Jelajahi Katalog (<?= count($products) ?> Produk) &rarr;</a><a href="#promo-b2b" class="btn-outline">Klaim Voucher Promo</a></div>
<div class="trust-strip"><?php foreach ($storeInfo['metrics'] as $m): ?><div><div class="trust-val"><?= $e((string) $m['value']) ?></div><div class="trust-lbl"><?= $e((string) $m['label']) ?></div></div><?php endforeach; ?></div>
</div>
<div class="hero-visual">
<img src="<?= $e((string) $storeInfo['hero_image']) ?>" alt="Seduhan Kopi Spesialti NusaBean Roastery" loading="eager">
<div class="hero-float-top">Fresh Roast • Siap Kirim</div>
<div class="hero-float-bottom"><div><div class="hero-float-title"><?= $e((string) $storeInfo['hero_feature_title']) ?></div><div class="hero-float-sub"><?= $e((string) $storeInfo['hero_feature_score']) ?></div></div><button type="button" class="btn-primary" style="padding:8px 14px;font-size:0.78rem;" data-open-detail="nb-01">Lihat Detail</button></div>
</div>
</div>
</section>
<section id="keunggulan" class="section">
<div class="sec-head"><div><div class="sec-kicker">Mengapa NusaBean Roastery</div><h2 class="sec-title">Standar Sangrai Profesional untuk Rumah &amp; Bisnis</h2></div></div>
<div class="pillars-grid">
<?php foreach ($storeInfo['pillars'] as $pil): ?>
<article class="pillar-card">
<div class="pillar-icon" aria-hidden="true">
<?php if ($pil['icon'] === 'leaf'): ?><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
<?php elseif ($pil['icon'] === 'flame'): ?><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
<?php elseif ($pil['icon'] === 'sliders'): ?><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>
<?php else: ?><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg><?php endif; ?>
</div>
<h3><?= $e((string) $pil['title']) ?></h3>
<p><?= $e((string) $pil['desc']) ?></p>
</article>
<?php endforeach; ?>
</div>
</section>
<section id="katalog" class="section">
<div class="sec-head"><div><div class="sec-kicker">Koleksi Unggulan 2027</div><h2 class="sec-title">Katalog Kopi, Cold Brew, Alat Seduh &amp; Paket Usaha</h2></div><span style="font-size:0.84rem;color:var(--muted);font-weight:600;" id="resultCounter">Menampilkan <?= count($products) ?> produk</span></div>
<div class="toolbar">
<div class="search-box"><input type="search" id="searchInput" placeholder="Cari kopi, daerah asal, rasa (contoh: Gayo, karamel, V60, blend)..."></div>
<select id="sortSelect" class="sort-select" aria-label="Urutkan produk"><option value="featured">Urutkan: Unggulan</option><option value="price_asc">Harga: Terendah &rarr; Tertinggi</option><option value="price_desc">Harga: Tertinggi &rarr; Terendah</option><option value="bestseller">Terlaris</option></select>
</div>
<div class="filter-row" id="filterRow">
<?php foreach ($categories as $idx => $cat): $cnt = $cat === 'Semua' ? count($products) : count(array_filter($products, static fn (array $x): bool => $x['category'] === $cat)); ?>
<button type="button" class="pill <?= $idx === 0 ? 'active' : '' ?>" data-cat="<?= $e($cat) ?>"><?= $e($cat) ?> (<?= $cnt ?>)</button>
<?php endforeach; ?>
</div>
<div class="catalog-grid" id="catalogGrid">
<?php foreach ($products as $p): ?>
<article class="prod-card" data-id="<?= $e((string) $p['id']) ?>" data-cat="<?= $e((string) $p['category']) ?>" data-price="<?= (int) $p['price'] ?>" data-sold="<?= (int) $p['sold'] ?>" data-search="<?= $e(strtolower($p['name'] . ' ' . $p['category'] . ' ' . $p['origin'] . ' ' . implode(' ', $p['notes']) . ' ' . $p['description'])) ?>">
<div class="prod-media">
<img src="<?= $e((string) $p['image_url']) ?>" alt="<?= $e((string) $p['name']) ?>" loading="lazy" data-fallback="<?= $e((string) $p['name']) ?>">
<span class="prod-badge"><?= $e((string) $p['badge']) ?></span>
<span class="prod-rating"><span>&#9733;</span> <?= number_format((float) $p['rating'], 1) ?> &bull; <?= (int) $p['sold'] ?> terjual</span>
<span class="prod-origin"><?= $e((string) $p['origin']) ?> &bull; <?= $e((string) $p['roast']) ?></span>
</div>
<div class="prod-body">
<div class="prod-cat"><?= $e((string) $p['category']) ?></div>
<h3 class="prod-name"><?= $e((string) $p['name']) ?></h3>
<div class="note-row"><?php foreach ($p['notes'] as $note): ?><span class="note-chip"><?= $e((string) $note) ?></span><?php endforeach; ?></div>
<p class="prod-desc"><?= $e((string) $p['description']) ?></p>
<div class="price-line"><span class="price-now"><?= $e($rp((int) $p['price'])) ?></span><span class="price-unit">/ <?= $e((string) $p['unit']) ?></span><span class="price-old"><?= $e($rp((int) $p['original_price'])) ?></span></div>
<div class="prod-actions"><button type="button" class="btn-detail" data-open-detail="<?= $e((string) $p['id']) ?>">Detail &amp; Gilingan</button><button type="button" class="btn-add" data-quick-add="<?= $e((string) $p['id']) ?>">+ Keranjang</button></div>
</div>
</article>
<?php endforeach; ?>
</div>
</section>
<section id="promo-b2b" class="section">
<div class="b2b-banner">
<div><div class="sec-kicker" style="color:#f6c453;">Program Kemitraan &amp; Voucher</div><h2>Hemat Lebih Besar untuk Kebutuhan Rumah &amp; Suplai Kafe</h2><p>Klaim voucher resmi NusaBean Roastery langsung ke keranjang Anda. Mendukung pemesanan grosir rutin, invoice digital otomatis, serta konsultasi profil sangrai dan kalibrasi espresso.</p></div>
<div class="voucher-cards">
<?php foreach ($storeInfo['promos'] as $pr): ?>
<div class="voucher-card"><div><div class="voucher-code"><?= $e((string) $pr['code']) ?> — <?= $e((string) $pr['label']) ?></div><div class="voucher-desc"><?= $e((string) $pr['desc']) ?></div></div><button type="button" class="apply-btn" data-apply-voucher="<?= $e((string) $pr['code']) ?>">Pakai</button></div>
<?php endforeach; ?>
</div>
</div>
</section>
<section id="testimoni" class="section">
<div class="sec-head"><div><div class="sec-kicker">Ulasan Pelanggan &amp; Mitra</div><h2 class="sec-title">Dipercaya Home Brewer hingga Pemilik Kedai Kopi</h2></div></div>
<div class="testi-grid">
<?php foreach ($storeInfo['testimonials'] as $t): ?>
<article class="testi-card"><div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div><p class="testi-quote">&ldquo;<?= $e((string) $t['quote']) ?>&rdquo;</p><div class="testi-name"><?= $e((string) $t['name']) ?></div><div class="testi-role"><?= $e((string) $t['role']) ?></div></article>
<?php endforeach; ?>
</div>
</section>
<section id="riwayat" class="section">
<div class="sec-head"><div><div class="sec-kicker">Riwayat Transaksi &amp; Bukti Pembayaran</div><h2 class="sec-title">Lacak Pesanan &amp; Cetak Struk Invoice Digital</h2></div></div>
<div class="panel" id="ordersTableWrap"></div>
</section>
</main>
<footer class="footer">
<div class="footer-grid">
<div><h4>NusaBean Roastery</h4><p><?= $e((string) $storeInfo['tagline']) ?>. Melayani eceran maupun suplai B2B ke seluruh Indonesia.</p><p style="margin-top:8px;">API Katalog JSON: <a href="?api=catalog" style="display:inline;color:#f6c453;">/?api=catalog</a></p></div>
<div><h4>Lokasi &amp; Jam Roastery</h4><p><?= $e((string) $storeInfo['address']) ?></p><p><?= $e((string) $storeInfo['hours']) ?></p><p>WhatsApp: <?= $e((string) $storeInfo['whatsapp']) ?></p><p>Email: <?= $e((string) $storeInfo['email']) ?></p></div>
<div><h4>Navigasi Cepat</h4><a href="#beranda">Beranda</a><a href="#katalog">Katalog Produk</a><a href="#promo-b2b">Promo &amp; Kemitraan B2B</a><a href="#riwayat">Cetak Struk Invoice</a></div>
<div><h4>Pembayaran &amp; Ekspedisi</h4><div class="pay-pills" style="margin-bottom:10px;"><span class="pay-pill">QRIS</span><span class="pay-pill">BCA VA</span><span class="pay-pill">Mandiri</span><span class="pay-pill">COD</span></div><div class="pay-pills"><span class="pay-pill">JNE</span><span class="pay-pill">J&amp;T</span><span class="pay-pill">SiCepat</span><span class="pay-pill">Instant</span></div></div>
</div>
<div class="footer-bottom">&copy; <?= $e((string) $storeInfo['year']) ?> <strong>NusaBean Roastery</strong> &bull; Deployed automatically via GitHub Actions CI/CD (FTP)</div>
</footer>
<div class="backdrop" id="detailBackdrop" role="dialog" aria-modal="true"><div class="modal"><button type="button" class="modal-close" data-close="detailBackdrop">&times;</button><div class="detail-grid" id="detailContent"></div></div></div>
<div class="drawer-backdrop" id="cartDrawerBackdrop" role="dialog" aria-modal="true">
<aside class="drawer">
<div class="drawer-head"><h3 style="color:var(--forest);font-size:1.1rem;">Keranjang &amp; Checkout</h3><button type="button" class="modal-close" style="position:static;box-shadow:none;background:var(--bg);" data-close="cartDrawerBackdrop">&times;</button></div>
<div id="cartItemsWrap"></div>
<div><label for="voucherInput">Kode Voucher Promo</label><div class="voucher-row"><input type="text" id="voucherInput" placeholder="NUSABEAN15 atau KAFE20"><button type="button" class="btn-primary" style="padding:8px 14px;font-size:0.82rem;white-space:nowrap;" id="applyVoucherBtn">Pakai</button></div><div id="voucherFeedback" style="font-size:0.76rem;margin-top:5px;font-weight:700;"></div></div>
<div class="sum-box" id="cartSummaryBox"></div>
<form id="checkoutForm">
<label for="cName">Nama Pemesan / Nama Usaha</label><input type="text" id="cName" required placeholder="Contoh: Kedai Kopi Senja">
<label for="cPhone">Nomor WhatsApp</label><input type="tel" id="cPhone" required placeholder="0812xxxxxxxx">
<label for="cAddress">Alamat Pengiriman Lengkap</label><textarea id="cAddress" rows="2" required placeholder="Nama jalan, nomor, kota"></textarea>
<label for="cCourier">Kurir Pengiriman</label><select id="cCourier"><option value="18000" data-label="JNE Regular (Rp 18.000)">JNE Regular — Rp 18.000</option><option value="22000" data-label="J&T Express (Rp 22.000)">J&amp;T Express — Rp 22.000</option><option value="15000" data-label="Ambil di Roastery / Cargo (Rp 15.000)">Cargo / Kurir Lokal — Rp 15.000</option><option value="0" data-label="Ambil Langsung di Roastery (Gratis)">Ambil Langsung di Roastery — Gratis</option></select>
<label for="cMethod">Metode Pembayaran</label><select id="cMethod"><option value="QRIS (Instan)">QRIS (Instan)</option><option value="Transfer Bank / VA BCA">Transfer Bank / VA BCA</option><option value="Transfer Bank / VA Mandiri">Transfer Bank / VA Mandiri</option><option value="COD (Bayar di Tempat)">COD (Bayar di Tempat)</option></select>
<label for="cNotes">Catatan Pesanan (Opsional)</label><input type="text" id="cNotes" placeholder="Contoh: Pisahkan kemasan per 250g">
<button type="submit" class="btn-primary" style="width:100%;justify-content:center;margin-top:14px;">Buat Pesanan &amp; Cetak Struk</button>
</form>
</aside>
</div>
<div class="backdrop" id="invoiceModalBackdrop" role="dialog" aria-modal="true"><div class="modal invoice-modal"><button type="button" class="modal-close" data-close="invoiceModalBackdrop">&times;</button><div id="invoiceContent"></div></div></div>
<div class="toast" id="toast"></div>
<script>window.__NUSABEAN_DATA__ = <?= $payload ?: "{}" ?>;</script>
<script src="assets/app.js?v=2"></script>
</body>
</html>
