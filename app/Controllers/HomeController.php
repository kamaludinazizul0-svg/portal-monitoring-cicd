<?php

declare(strict_types=1);

namespace App\Controllers;

final class HomeController
{
    public function index(string $appPath): void
    {
        date_default_timezone_set('Asia/Jakarta');

        $appInfo = [
            'title' => 'Portal Monitoring Sistem Cloud & CI/CD',
            'subtitle' => 'Otomasi Deployment PHP ke Shared Hosting via GitHub Actions & FTP (lftp)',
            'status' => 'ONLINE',
            'php_version' => PHP_VERSION,
            'sapi' => PHP_SAPI,
            'os' => PHP_OS_FAMILY . ' (' . php_uname('r') . ')',
            'hostname' => gethostname() ?: 'shared-hosting',
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'CLI / Built-in Server',
            'deployed_at' => date('d M Y, H:i:s') . ' WIB',
            'environment' => getenv('APP_ENV') ?: 'production',
            'extensions' => [
                'intl' => extension_loaded('intl'),
                'mbstring' => extension_loaded('mbstring'),
                'mysqli' => extension_loaded('mysqli'),
                'openssl' => extension_loaded('openssl'),
                'curl' => extension_loaded('curl'),
            ],
            'pipeline' => [
                [
                    'stage' => '1. Source Control',
                    'tool' => 'GitHub Repository',
                    'detail' => 'Trigger otomatis pada event push ke branch main atau development.',
                ],
                [
                    'stage' => '2. Continuous Integration',
                    'tool' => 'GitHub Actions + Composer',
                    'detail' => 'Runner ubuntu-latest menyiapkan PHP 8.3 dan menjalankan composer install --no-dev.',
                ],
                [
                    'stage' => '3. Path Adjustment',
                    'tool' => 'Split-Folder Layout',
                    'detail' => 'Menyesuaikan path public/index.php agar inti aplikasi terpisah dari direktori publik.',
                ],
                [
                    'stage' => '4. Continuous Deployment',
                    'tool' => 'lftp Mirror via FTP',
                    'detail' => 'Unggah inkremental (--only-newer --parallel=1) menggunakan GitHub Repository Secrets.',
                ],
            ],
        ];

        $viewFile = rtrim($appPath, '/\\') . DIRECTORY_SEPARATOR . 'Views' . DIRECTORY_SEPARATOR . 'dashboard.php';
        if (!is_file($viewFile)) {
            http_response_code(500);
            echo 'View template not found.';
            return;
        }

        require $viewFile;
    }
}
