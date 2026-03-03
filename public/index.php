<?php
// Enable error reporting for development (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session for booking data and guest checkout
session_start();

// Load configuration and database connection
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/Core/Database.php';

// Simple PSR‑4 autoloader for app namespace
spl_autoload_register(function ($class) {
    $prefix = 'app\\';
    $base_dir = __DIR__ . '/../app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// Get the requested page from URL (e.g., /rooms, /rooms/5)
$page = $_GET['page'] ?? 'home';

// ----- ROUTING -----
if ($page === 'home') {
    require __DIR__ . '/../views/home.php';
} elseif ($page === 'rooms') {
    $controller = new app\Controllers\RoomController();
    $controller->index();
} elseif (strpos($page, 'rooms/') === 0) {
    // Extract room ID from URLs like "rooms/5"
    $parts = explode('/', $page);
    if (isset($parts[1]) && is_numeric($parts[1])) {
        $controller = new app\Controllers\RoomController();
        $controller->show((int)$parts[1]);
    } else {
        http_response_code(404);
        echo "Room not found";
    }
} elseif ($page === 'booking') {
    $controller = new app\Controllers\BookingController();
    $controller->step1();
} elseif ($page === 'booking/create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new app\Controllers\BookingController();
    $controller->create();
} elseif ($page === 'booking/payment') {
    $controller = new app\Controllers\BookingController();
    $controller->payment();
} elseif ($page === 'booking/confirmation') {
    $controller = new app\Controllers\BookingController();
    $controller->confirmation();
} elseif ($page === 'stripe/webhook') {
    $controller = new app\Controllers\PaymentController();
    $controller->handleWebhook();
} elseif ($page === 'api/create-payment-intent') {
    $controller = new app\Controllers\PaymentController();
    $controller->createIntent();
} elseif ($page === 'dining') {
    require __DIR__ . '/../views/pages/dining.php';
} elseif ($page === 'about') {
    require __DIR__ . '/../views/pages/about.php';
} elseif ($page === 'contact') {
    require __DIR__ . '/../views/pages/contact.php';
} else {
    http_response_code(404);
    echo "404 Not Found";
}
