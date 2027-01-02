<?php

declare(strict_types=1);

namespace App\Models;

final class CatalogRepository
{
    public static function getStoreInfo(): array
    {
        return [
            'brand' => 'NusaBean',
            'subbrand' => 'Roastery & Coffee Supply',
            'tagline' => 'Sangrai Segar dari Petani Nusantara untuk Rumah & Kafe Anda',
            'hero_eyebrow' => 'DIRECT TRADE • FRESH ROAST < 48 JAM • JOMBANG, JAWA TIMUR',
            'hero_title' => 'Seni Sangrai Kopi Nusantara untuk Setiap Cangkir & Bisnis Kafe',
            'hero_subtitle' => 'Koleksi biji kopi spesialti single origin, espresso blend komersial, cold brew siap minum, hingga alat seduh dan suplai grosir B2B dengan sertifikasi profil sangrai konsisten.',
            'hero_image' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1000&q=80',
            'hero_feature_title' => 'Arabika Gayo Wine Process',
            'hero_feature_score' => 'SCA 86.75 • Batch #2027-01',
            'whatsapp' => '0812-3456-7890',
            'email' => 'order@nusabean.id',
            'address' => 'Jl. KH. Wahid Hasyim No. 88, Jombang, Jawa Timur',
            'hours' => 'Senin – Sabtu, 08.00 – 20.00 WIB',
            'year' => date('Y'),
            'metrics' => [
                ['value' => '4.9/5', 'label' => 'Rating Pelanggan'],
                ['value' => '1.200+', 'label' => 'Kg Roast / Bulan'],
                ['value' => '85+', 'label' => 'Mitra Kedai & Kafe'],
                ['value' => '< 48 Jam', 'label' => 'Fresh Roast Order'],
            ],
            'promos' => [
                ['code' => 'NUSABEAN15', 'label' => 'Diskon 15% Semua Produk', 'type' => 'percent', 'value' => 15, 'min_spend' => 0, 'desc' => 'Berlaku untuk seluruh pembelian biji kopi, cold brew, dan alat seduh tanpa minimum belanja.'],
                ['code' => 'KAFE20', 'label' => 'Diskon 20% Suplai B2B', 'type' => 'percent', 'value' => 20, 'min_spend' => 500000, 'desc' => 'Khusus pesanan usaha & kedai kopi dengan minimum belanja Rp 500.000.'],
            ],
            'pillars' => [
                ['icon' => 'leaf', 'title' => 'Direct Trade Petani', 'desc' => 'Biji kopi dibeli langsung dari koperasi petani Aceh, Flores, Toraja, dan Bali pada panen terbaik.'],
                ['icon' => 'flame', 'title' => 'Fresh Roast < 48 Jam', 'desc' => 'Disangrai per batch kecil setelah pesanan masuk dengan pencatatan profil suhu dan cupping score.'],
                ['icon' => 'sliders', 'title' => 'Custom Ukuran Gilingan', 'desc' => 'Pilih biji utuh, giling halus (espresso), medium (V60/drip), atau kasar (cold brew/French press).'],
                ['icon' => 'briefcase', 'title' => 'Suplai & Kalibrasi Kafe', 'desc' => 'Dukungan harga grosir B2B, konsistensi rasa antar batch, dan konsultasi resep kopi susu gratis.'],
            ],
            'testimonials' => [
                ['name' => 'Raka Pratama', 'role' => 'Owner • Kedai Kopi Ruang Teduh, Surabaya', 'rating' => 5, 'quote' => 'Sejak pindah suplai ke Nusa Signature Espresso Blend 70/30, krema makin stabil dan biaya HPP per gelas jauh lebih efisien. Pengiriman selalu cepat dan fresh!'],
                ['name' => 'Nadia Putri Lestari', 'role' => 'Home Brewer • Malang', 'rating' => 5, 'quote' => 'Gayo Wine dan Flores Bajawa-nya harum banget begitu dibuka. Fitur pilih gilingan medium V60 sangat membantu buat seduh manual di rumah tanpa ribet.'],
                ['name' => 'Bagus Santoso', 'role' => 'Head Barista • Teman Seduh Cafe, Jombang', 'rating' => 5, 'quote' => 'Paket suplai 5 kg dengan voucher KAFE20 benar-benar hemat untuk operasional kedai. Invoice digitalnya juga rapi sehingga mudah direkap bagian keuangan.'],
            ],
            'sample_order' => [
                'id' => 'INV-NB2701',
                'date' => '02 Jan 2027, 14:20 WIB',
                'customer' => 'Kedai Kopi Ruang Teduh',
                'phone' => '0813-9900-2211',
                'address' => 'Jl. Dharmahusada No. 45, Surabaya',
                'courier' => 'JNE Cargo (Rp 18.000)',
                'shipping' => 18000,
                'method' => 'Transfer Bank / VA BCA',
                'voucher' => 'KAFE20',
                'discount' => 213000,
                'subtotal' => 1065000,
                'total' => 870000,
                'notes' => 'Mohon lampirkan tanggal sangrai terbaru pada kemasan.',
                'status' => 'Lunas',
                'items' => [
                    ['name' => 'Paket Suplai Biji Kopi Kafe 5 Kg', 'grind' => 'Biji Utuh (Whole Bean)', 'price' => 850000, 'qty' => 1],
                    ['name' => 'Nusa Signature Espresso Blend 70/30', 'grind' => 'Halus (Espresso)', 'price' => 215000, 'qty' => 1],
                ],
            ],
        ];
    }

    public static function getCategories(): array
    {
        return ['Semua', 'Single Origin', 'House Blend', 'Cold Brew', 'Alat Seduh', 'Paket Usaha'];
    }

    public static function getProducts(): array
    {
        return [
            ['id' => 'nb-01', 'category' => 'Single Origin', 'badge' => 'SCA 86.75', 'name' => 'Arabika Gayo Wine Process', 'origin' => 'Aceh Tengah', 'roast' => 'Light–Medium', 'altitude' => '1.500 – 1.700 mdpl', 'process' => 'Anaerobic Wine Process', 'notes' => ['Berry Matang', 'Winey', 'Dark Choco'], 'description' => 'Fermentasi anaerobik terkontrol menghasilkan aroma buah berry manis dengan sentuhan winey elegan dan akhir cokelat hitam.', 'original_price' => 112000, 'price' => 95000, 'unit' => '250g', 'rating' => 4.9, 'sold' => 318, 'needs_grind' => true, 'image_url' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=700&q=80', 'theme' => 'roast'],
            ['id' => 'nb-02', 'category' => 'Single Origin', 'badge' => 'Best Seller', 'name' => 'Arabika Flores Bajawa Full Wash', 'origin' => 'Ngada, NTT', 'roast' => 'Medium Roast', 'altitude' => '1.400 – 1.650 mdpl', 'process' => 'Full Washed', 'notes' => ['Karamel', 'Kacang Panggang', 'Bersih'], 'description' => 'Profil klasik yang bersih dan seimbang dengan manis karamel hangat serta aroma kacang panggang, ideal untuk seduhan V60 harian.', 'original_price' => 96000, 'price' => 82000, 'unit' => '250g', 'rating' => 4.9, 'sold' => 264, 'needs_grind' => true, 'image_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=700&q=80', 'theme' => 'amber'],
            ['id' => 'nb-03', 'category' => 'Single Origin', 'badge' => 'Limited Batch', 'name' => 'Arabika Toraja Sapan Natural', 'origin' => 'Toraja Utara', 'roast' => 'Medium Roast', 'altitude' => '1.500 – 1.900 mdpl', 'process' => 'Natural Sun-Dried', 'notes' => ['Buah Tropis', 'Rempah Manis', 'Floral'], 'description' => 'Dijemur utuh di atas para-para pegunungan Sulawesi menghasilkan body tebal, aroma floral lembut, dan rasa manis tropis.', 'original_price' => 104000, 'price' => 88000, 'unit' => '250g', 'rating' => 4.8, 'sold' => 192, 'needs_grind' => true, 'image_url' => 'https://images.unsplash.com/photo-1447933601403-0c6688de566e?auto=format&fit=crop&w=700&q=80', 'theme' => 'forest'],
            ['id' => 'nb-04', 'category' => 'Single Origin', 'badge' => 'Fresh Floral', 'name' => 'Arabika Kintamani Bali Honey', 'origin' => 'Bangli, Bali', 'roast' => 'Light–Medium', 'altitude' => '1.250 – 1.500 mdpl', 'process' => 'Red Honey', 'notes' => ['Jeruk Citrus', 'Madu Alami', 'Teh Hitam'], 'description' => 'Perpaduan segar aroma jeruk mandarin khas kebun vulkanik Kintamani dengan manis madu lembut untuk panas maupun es.', 'original_price' => 94000, 'price' => 79000, 'unit' => '250g', 'rating' => 4.9, 'sold' => 245, 'needs_grind' => true, 'image_url' => 'https://images.unsplash.com/photo-1497935586351-b67a49e012bf?auto=format&fit=crop&w=700&q=80', 'theme' => 'copper'],
            ['id' => 'nb-05', 'category' => 'House Blend', 'badge' => 'Favorit Kafe', 'name' => 'Nusa Signature Espresso Blend 70/30', 'origin' => 'Gayo & Temanggung', 'roast' => 'Medium–Dark', 'altitude' => '1.100 – 1.600 mdpl', 'process' => 'Washed & Natural', 'notes' => ['Krema Tebal', 'Cokelat Susu', 'Gula Aren'], 'description' => 'Racikan unggulan 70% Arabika dan 30% Robusta pilihan dengan tekstur silky, krema tebal, dan rasa manis legit saat bertemu susu.', 'original_price' => 245000, 'price' => 215000, 'unit' => '1kg', 'rating' => 5.0, 'sold' => 486, 'needs_grind' => true, 'image_url' => 'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=700&q=80', 'theme' => 'roast'],
            ['id' => 'nb-06', 'category' => 'House Blend', 'badge' => 'Hemat HPP', 'name' => 'Velvet Crema Commercial Blend 50/50', 'origin' => 'Jawa & Sumatra', 'roast' => 'Dark Roast', 'altitude' => '900 – 1.400 mdpl', 'process' => 'Full Washed', 'notes' => ['Body Kuat', 'Roasted Nut', 'Cocoa'], 'description' => 'Diformulasikan khusus untuk volume tinggi kedai kopi susu kekinian, rasa tetap tegas saat dipadukan es dan gula aren.', 'original_price' => 205000, 'price' => 175000, 'unit' => '1kg', 'rating' => 4.8, 'sold' => 374, 'needs_grind' => true, 'image_url' => 'https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=700&q=80', 'theme' => 'espresso'],
            ['id' => 'nb-07', 'category' => 'Cold Brew', 'badge' => 'Siap Minum', 'name' => 'Cold Brew Black Signature', 'origin' => 'Blend Arabika', 'roast' => 'Medium Roast', 'altitude' => '1.400 mdpl', 'process' => '18-Jam Cold Steep', 'notes' => ['Rendah Asam', 'Smooth', 'Dark Cocoa'], 'description' => 'Diekstraksi perlahan selama 18 jam dengan air mineral tersaring sehingga menghasilkan rasa halus, segar, dan ramah lambung.', 'original_price' => 50000, 'price' => 42000, 'unit' => '500ml', 'rating' => 4.9, 'sold' => 298, 'needs_grind' => false, 'image_url' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=700&q=80', 'theme' => 'forest'],
            ['id' => 'nb-08', 'category' => 'Cold Brew', 'badge' => 'Favorit Baru', 'name' => 'Cold Brew Oat Latte Caramel', 'origin' => 'Arabika + Oat Milk', 'roast' => 'Medium Roast', 'altitude' => '1.400 mdpl', 'process' => '18-Jam Cold Steep', 'notes' => ['Creamy', 'Salted Caramel', 'Dairy-Free'], 'description' => 'Kopi susu nabati lembut dengan saus karamel buatan roastery sendiri, dikemas botol kaca kedap udara siap dinikmati.', 'original_price' => 56000, 'price' => 48000, 'unit' => '500ml', 'rating' => 4.9, 'sold' => 331, 'needs_grind' => false, 'image_url' => 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?auto=format&fit=crop&w=700&q=80', 'theme' => 'amber'],
            ['id' => 'nb-09', 'category' => 'Alat Seduh', 'badge' => 'Bonus Filter', 'name' => 'V60 Ceramic Dripper 02 + Paper Filter', 'origin' => 'Keramik Food-Grade', 'roast' => 'Manual Brew Set', 'altitude' => 'Kapasitas 1–4 Cup', 'process' => 'Pour Over Gear', 'notes' => ['Tahan Panas', '40 Filter', 'Desain Spiral'], 'description' => 'Dripper keramik tebal menjaga stabilitas suhu ekstraksi pour over lengkap bersama 40 lembar kertas filter unbleached.', 'original_price' => 195000, 'price' => 165000, 'unit' => 'Set', 'rating' => 4.9, 'sold' => 157, 'needs_grind' => false, 'image_url' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=700&q=80', 'theme' => 'copper'],
            ['id' => 'nb-10', 'category' => 'Alat Seduh', 'badge' => 'Garansi 1 Thn', 'name' => 'Manual Hand Grinder Burr CNC Stainless', 'origin' => 'Baja 420 Stainless', 'roast' => '36 Click Setting', 'altitude' => 'Bodi Aluminium CNC', 'process' => 'Precision Grinder', 'notes' => ['Presisi Tinggi', 'Ringkas', 'Dual Bearing'], 'description' => 'Penggiling kopi manual ergonomis dengan burr baja tahan karat, akurat untuk gilingan espresso halus hingga French press.', 'original_price' => 440000, 'price' => 385000, 'unit' => 'Unit', 'rating' => 5.0, 'sold' => 129, 'needs_grind' => false, 'image_url' => 'https://images.unsplash.com/photo-1511537190424-bbbab87ac5eb?auto=format&fit=crop&w=700&q=80', 'theme' => 'espresso'],
            ['id' => 'nb-11', 'category' => 'Paket Usaha', 'badge' => 'Hemat 15%', 'name' => 'Paket Starter Kedai Kopi Rumahan', 'origin' => 'Bundling Lengkap', 'roast' => 'Fresh On-Order', 'altitude' => 'Isi 4 Item Utama', 'process' => 'Siap Jualan', 'notes' => ['1kg Blend', '250g Gayo', 'Buku Resep'], 'description' => 'Paket pembuka usaha berisi 1kg House Blend, 250g Single Origin, French press, dan panduan resep kopi susu gula aren.', 'original_price' => 1050000, 'price' => 890000, 'unit' => 'Paket', 'rating' => 5.0, 'sold' => 94, 'needs_grind' => true, 'image_url' => 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=700&q=80', 'theme' => 'forest'],
            ['id' => 'nb-12', 'category' => 'Paket Usaha', 'badge' => 'Grosir B2B', 'name' => 'Paket Suplai Biji Kopi Kafe 5 Kg', 'origin' => 'Custom Blend Kafe', 'roast' => 'Sesuai Permintaan', 'altitude' => 'Kemasan Valve 1kg', 'process' => 'B2B Roastery Supply', 'notes' => ['Gratis Kalibrasi', 'Harga Grosir', 'QC Konsisten'], 'description' => 'Solusi pasokan rutin untuk kafe, kantor, dan hotel dengan kualitas stabil, kemasan one-way valve, serta dukungan kalibrasi.', 'original_price' => 1000000, 'price' => 850000, 'unit' => '5kg', 'rating' => 5.0, 'sold' => 148, 'needs_grind' => true, 'image_url' => 'https://images.unsplash.com/photo-1459755486867-b55449bb39ff?auto=format&fit=crop&w=700&q=80', 'theme' => 'roast'],
        ];
    }
}
