# NusaBean Roastery — Web Bisnis Kopi Spesialti & Suplai Kafe (CI/CD GitHub Actions via FTP)

Aplikasi web bisnis e-commerce **NusaBean Roastery** berbasis **PHP MVC modular + Composer PSR-4** yang dilengkapi otomatisasi **CI/CD GitHub Actions** menuju *shared hosting* **InfinityFree** melalui protokol **FTP (`lftp`)**.

## Identitas Mahasiswa
- **Nama:** Muhammad Azizul Kamaludin
- **NIM:** 2202041125
- **Kelas:** IF-7A
- **Mata Kuliah:** Cloud Computing (UAS)

## Tautan Aktif Projek
- **Website Bisnis (Live):** https://azz-projek.fwh.is/
- **Endpoint JSON API Katalog:** https://azz-projek.fwh.is/?api=catalog
- **Repositori GitHub:** https://github.com/kamaludinazizul0-svg/web-bisnis-cicd
- **Halaman GitHub Actions:** https://github.com/kamaludinazizul0-svg/web-bisnis-cicd/actions

## Fitur Utama Aplikasi
- Halaman *landing page* editorial (*split hero*, foto kopi asli, metrik kepercayaan, 4 pilar keunggulan).
- Katalog 12 produk dalam 5 kategori (*Single Origin, House Blend, Cold Brew, Alat Seduh, Paket Usaha*) dengan pencarian *real-time*, filter kategori, dan pengurutan harga/terlaris.
- Modal detail produk dengan spesifikasi (*origin, roast, altitude, process*) dan pilihan ukuran gilingan (*Whole Bean, Espresso, V60/Drip, Cold Brew/French Press*).
- Keranjang belanja geser (*slide-over drawer*), perhitungan ongkir, serta kode voucher diskon aktif (`NUSABEAN15` diskon 15%, `KAFE20` diskon 20% min. Rp 500.000).
- Banner kemitraan B2B, testimoni pelanggan & mitra kafe, serta **Struk / Invoice Resmi** siap cetak PDF.
- *Fallback* SVG otomatis sehingga gambar produk tetap rapi jika koneksi CDN lambat.

## Struktur Folder (Arsitektur PHP MVC *Split-Folder*)
```text
.
├── .github/workflows/deploy.yml   # Pipeline CI/CD GitHub Actions -> FTP (lftp)
├── app/
│   ├── Controllers/
│   │   └── HomeController.php     # Controller utama & endpoint JSON API (?api=catalog)
│   ├── Models/
│   │   └── CatalogRepository.php  # Model data 12 produk, promo voucher, testimoni & invoice
│   └── Views/
│       └── storefront.php         # View editorial storefront NusaBean Roastery
├── public/
│   ├── index.php                  # Front controller (di-rewrite otomatis saat deploy oleh sed -i)
│   └── assets/
│       ├── style.css              # Stylesheet kustom responsif & print stylesheet invoice
│       └── app.js                 # Logika interaktif keranjang, voucher, detail & invoice
├── .htaccess                      # Proteksi akses HTTP langsung ke folder inti htdocs/portal_cicd/
├── composer.json                  # Konfigurasi PSR-4 autoloading
└── README.md
```

## Alur CI/CD (GitHub Actions -> FTP)
1. **Checkout repository** (`actions/checkout@v4`)
2. **Setup PHP 8.3** (`shivammathur/setup-php@v2` dengan ekstensi `intl, mbstring, mysqli`)
3. **Install Composer dependencies** (`composer install --no-dev --optimize-autoloader --no-interaction`)
4. **Adjust `public/index.php` path** (`sed -i` mengarahkan *autoloader* dan folder `app/` ke `./portal_cicd/`)
5. **Upload via FTP (`lftp`)** menggunakan 4 **GitHub Repository Secrets** (`FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`, `FTP_PORT`) dengan mode pasif (`--parallel=1 --only-newer --no-perms`) agar aman dari pembatasan *firewall* dan penolakan `SITE CHMOD` pada *shared hosting*.
