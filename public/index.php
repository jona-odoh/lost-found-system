<?php
/**
 * Main entry point / router
 * Lost and Found Management System
 */
require_once __DIR__ . '/../config/config.php';

// Get URL from rewrite or request
$url = isset($_GET['url']) ? trim($_GET['url'], '/') : '';
if (empty($url)) {
    $url = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    // Strip base path if present
    $base = trim(parse_url(APP_URL, PHP_URL_PATH), '/');
    if ($base && strpos($url, $base) === 0) {
        $url = trim(substr($url, strlen($base)), '/');
    }
}

// Simple router
$routes = [
    ''                  => __DIR__ . '/../views/home.php',
    'home'              => __DIR__ . '/../views/home.php',
    'login'             => __DIR__ . '/../views/auth/login.php',
    'register'          => __DIR__ . '/../views/auth/register.php',
    'logout'            => null, // handled below
    'dashboard'         => __DIR__ . '/../views/dashboard.php',
    'profile'           => __DIR__ . '/../views/auth/profile.php',
    'password-reset'    => __DIR__ . '/../views/auth/password-reset.php',
    'lost'              => __DIR__ . '/../views/lost/list.php',
    'lost/report'       => __DIR__ . '/../views/lost/report.php',
    'lost/detail'       => __DIR__ . '/../views/lost/detail.php',
    'lost/edit'         => __DIR__ . '/../views/lost/edit.php',
    'found'             => __DIR__ . '/../views/found/list.php',
    'found/report'      => __DIR__ . '/../views/found/report.php',
    'found/detail'      => __DIR__ . '/../views/found/detail.php',
    'found/edit'        => __DIR__ . '/../views/found/edit.php',
    'claims'            => __DIR__ . '/../views/claims/list.php',
    'claims/submit'     => __DIR__ . '/../views/claims/submit.php',
    'claims/detail'     => __DIR__ . '/../views/claims/detail.php',
    'notifications'     => __DIR__ . '/../views/notifications/list.php',
    'admin'             => __DIR__ . '/../views/admin/dashboard.php',
    'admin/users'       => __DIR__ . '/../views/admin/users.php',
    'admin/items'       => __DIR__ . '/../views/admin/items.php',
    'admin/claims'      => __DIR__ . '/../views/admin/claims.php',
    'admin/logs'        => __DIR__ . '/../views/admin/logs.php',
];

// Handle logout
if ($url === 'logout') {
    require_once __DIR__ . '/../classes/User.php';
    $user = new User();
    $user->logout();
    header('Location: ' . APP_URL . '/login');
    exit;
}

if (array_key_exists($url, $routes) && file_exists($routes[$url])) {
    require $routes[$url];
} else {
    http_response_code(404);
    require __DIR__ . '/../views/errors/404.php';
}
