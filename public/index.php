<?php
$envPath = __DIR__ . '/.env'; 
if (file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        putenv($line);
        list($name, $value) = explode('=', $line, 2);
        $_ENV[$name] = trim($value, '" ');
    }
}
require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\EventController;
use App\Controllers\HomeController;
use App\Controllers\RegistrationController;
use App\Support\Env;
use App\Support\Response;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

$dotenv->required(['APP_NAME', 'APP_ENV', 'APP_DEBUG', 'APP_URL', 'ORGANIZER_NAME', 'MAX_REGISTRATIONS_PER_REQUEST']);
$dotenv->required('APP_DEBUG')->isBoolean();
$dotenv->required('MAX_REGISTRATIONS_PER_REQUEST')->isInteger();

error_reporting(E_ALL);

if (Env::get('APP_ENV', 'prod') === 'dev' && Env::bool('APP_DEBUG', false)) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    ini_set('log_errors', '1');
} else {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', dirname(__DIR__) . '/storage/logs/php-error.log');
}

$config = require dirname(__DIR__) . '/config/app.php';
$events = require dirname(__DIR__) . '/src/Data/events.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');

// ================= ROUTING =================

// Trang chủ
if ($path === '' && $method === 'GET') {
    $controller = new HomeController();
    $data = $controller->index($config, $events);
    require dirname(__DIR__) . '/views/home.php';
    exit;
}

// /events
elseif ($path === '/events') {
    if ($method === 'GET') {
        (new EventController())->index($events);
        exit;
    } elseif ($method === 'HEAD') {
        (new EventController())->head();
        exit;
    } else {
        Response::json(405, [
            'error' => 'Method Not Allowed',
            'message' => 'Allowed: GET, HEAD'
        ], [
            'Allow' => 'GET, HEAD'
        ]);
    }
}

// /events/{id}
elseif (preg_match('#^/events/(\d+)$#', $path, $matches)) {
    if ($method === 'GET') {
        $id = (int) $matches[1];
        (new EventController())->show($events, $id);
        exit;
    } else {
        Response::json(405, [
            'error' => 'Method Not Allowed',
            'message' => 'Allowed: GET'
        ], [
            'Allow' => 'GET'
        ]);
    }
}

// /registrations
elseif ($path === '/registrations') {
    if ($method === 'POST') {
        (new RegistrationController())->store($events, $config);
        exit;
    } elseif ($method === 'OPTIONS') {
        (new RegistrationController())->options();
        exit;
    } else {
        Response::json(405, [
            'error' => 'Method Not Allowed',
            'message' => 'Allowed: POST, OPTIONS'
        ], [
            'Allow' => 'POST, OPTIONS'
        ]);
    }
}

// /health
elseif ($path === '/health' && $method === 'GET') {
    Response::json(200, [
        'status' => 'ok',
        'app' => $config['app']['name']
    ]);
}

// 404
else {
    Response::json(404, [
        'error' => 'Not Found',
        'message' => 'Route not found'
    ]);
}