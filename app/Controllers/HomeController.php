<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CatalogRepository;

final class HomeController
{
    public function index(string $appPath): void
    {
        date_default_timezone_set('Asia/Jakarta');

        $storeInfo = CatalogRepository::getStoreInfo();
        $products = CatalogRepository::getProducts();
        $categories = CatalogRepository::getCategories();

        if (isset($_GET['api']) && $_GET['api'] === 'catalog') {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode([
                'brand' => $storeInfo['brand'],
                'updated_at' => date('c'),
                'total_products' => count($products),
                'categories' => $categories,
                'products' => $products,
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            return;
        }

        $viewFile = rtrim($appPath, '/\\') . DIRECTORY_SEPARATOR . 'Views' . DIRECTORY_SEPARATOR . 'storefront.php';
        if (!is_file($viewFile)) {
            $viewFile = rtrim($appPath, '/\\') . DIRECTORY_SEPARATOR . 'Views' . DIRECTORY_SEPARATOR . 'dashboard.php';
        }
        if (!is_file($viewFile)) {
            http_response_code(500);
            echo 'View template not found.';
            return;
        }

        require $viewFile;
    }
}
