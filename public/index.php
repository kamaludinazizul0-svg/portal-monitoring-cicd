<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
$appPath = __DIR__ . '/../app';

use App\Controllers\HomeController;

$controller = new HomeController();
$controller->index($appPath);
