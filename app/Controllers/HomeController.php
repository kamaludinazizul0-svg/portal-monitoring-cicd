<?php

declare(strict_types=1);

namespace App\Controllers;

final class HomeController
{
    public function index(string $appPath): void
    {
        date_default_timezone_set('Asia/Jakarta');

        $storeInfo = [
            'brand' => 'NusaBean',
            'tagline' => 'Roastery & Coffee Supply',
            'hero_title' => 'Pemesanan Kopi Spesialti & Suplai Kafe Mudah & Terpercaya',
            'hero_subtitle' => 'Pilih biji kopi sangrai segar, cold brew, alat seduh, hingga paket usaha kafe sesuai kebutuhan Anda untuk langsung masuk ke keranjang pemesanan.',
            'whatsapp' => '0812-3456-7890',
            'address' => 'Jombang, Jawa Timur',
            'year' => date('Y'),
        ];

        $products = [
            ['id' => 'nb-01', 'category' => 'Single Origin', 'name' => 'Arabika Gayo Wine Process', 'description' => 'Aroma buah berry matang dengan notes winey lembut dan aftertaste cokelat hitam khas dataran tinggi Aceh.', 'price' => 95000, 'unit' => '250g'],
            ['id' => 'nb-02', 'category' => 'Single Origin', 'name' => 'Arabika Flores Bajawa Full Wash', 'description' => 'Karakter rasa karamel manis, kacang panggang, dan keasaman seimbang yang bersih untuk seduhan manual V60.', 'price' => 82000, 'unit' => '250g'],
            ['id' => 'nb-03', 'category' => 'Single Origin', 'name' => 'Arabika Toraja Sapan Natural', 'description' => 'Profil rasa tropis dengan sentuhan rempah manis, body tebal, dan aroma floral khas pegunungan Sulawesi.', 'price' => 88000, 'unit' => '250g'],
            ['id' => 'nb-04', 'category' => 'Single Origin', 'name' => 'Arabika Kintamani Bali Honey', 'description' => 'Sensasi jeruk citrus segar dipadukan manis madu alami, sangat cocok dinikmati panas maupun es kopi.', 'price' => 79000, 'unit' => '250g'],
            ['id' => 'nb-05', 'category' => 'House Blend', 'name' => 'Nusa Signature Espresso Blend 70/30', 'description' => 'Paduan 70% Arabika dan 30% Robusta pilihan menghasilkan krema tebal, rasa cokelat susu, dan manis seimbang.', 'price' => 215000, 'unit' => '1kg'],
            ['id' => 'nb-06', 'category' => 'House Blend', 'name' => 'Velvet Crema Commercial Blend 50/50', 'description' => 'Blend andalan kedai kopi susu kekinian dengan body kuat, stabil dicampur susu segar maupun oat milk.', 'price' => 175000, 'unit' => '1kg'],
            ['id' => 'nb-07', 'category' => 'Cold Brew', 'name' => 'Cold Brew Black Signature', 'description' => 'Ekstraksi dingin 18 jam dari biji Arabika pilihan, rendah asam, segar, dan siap tuang langsung di atas es.', 'price' => 42000, 'unit' => '500ml'],
            ['id' => 'nb-08', 'category' => 'Cold Brew', 'name' => 'Cold Brew Oat Latte Caramel', 'description' => 'Minuman kopi susu nabati creamy berpadu saus karamel buatan sendiri untuk teman kerja atau santai.', 'price' => 48000, 'unit' => '500ml'],
            ['id' => 'nb-09', 'category' => 'Alat Seduh', 'name' => 'V60 Ceramic Dripper 02 + Paper Filter', 'description' => 'Dripper keramik tahan panas ukuran 02 lengkap dengan 40 lembar kertas filter unbleached untuk pour over.', 'price' => 165000, 'unit' => 'Set'],
            ['id' => 'nb-10', 'category' => 'Alat Seduh', 'name' => 'Manual Hand Grinder Burr CNC Stainless', 'description' => 'Penggiling kopi manual presisi dengan burr baja tahan karat, ukuran gilingan konsisten dari espresso hingga French press.', 'price' => 385000, 'unit' => 'Unit'],
            ['id' => 'nb-11', 'category' => 'Paket Usaha', 'name' => 'Paket Starter Kedai Kopi Rumahan', 'description' => 'Paket hemat berisi 1kg House Blend, 250g Single Origin, French press, dan panduan resep kopi susu gula aren.', 'price' => 890000, 'unit' => 'Paket'],
            ['id' => 'nb-12', 'category' => 'Paket Usaha', 'name' => 'Paket Suplai Biji Kopi Kafe 5 Kg', 'description' => 'Harga grosir khusus UMKM dan kafe dengan sangrai fresh on-order serta gratis konsultasi kalibrasi espresso.', 'price' => 850000, 'unit' => '5kg'],
        ];

        $categories = ['Semua', 'Single Origin', 'House Blend', 'Cold Brew', 'Alat Seduh', 'Paket Usaha'];

        $viewFile = rtrim($appPath, '/\\') . DIRECTORY_SEPARATOR . 'Views' . DIRECTORY_SEPARATOR . 'dashboard.php';
        if (!is_file($viewFile)) {
            http_response_code(500);
            echo 'View template not found.';
            return;
        }

        require $viewFile;
    }
}
