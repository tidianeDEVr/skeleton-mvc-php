<?php

declare(strict_types=1);

use App\Core\Database;
use App\Core\Request;
use App\Core\Router;
use App\Core\Session;

require dirname(__DIR__) . '/vendor/autoload.php';

// Load .env (DB credentials, APP_URL...)
Dotenv\Dotenv::createImmutable(dirname(__DIR__))->safeLoad();

// Show errors in development only
if (($_ENV['APP_DEBUG'] ?? 'false') === 'true') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    ini_set('display_errors', '0');
}

Session::start();
Database::boot();

$router = new Router();
require dirname(__DIR__) . '/routes/web.php';

$router->dispatch(new Request());
