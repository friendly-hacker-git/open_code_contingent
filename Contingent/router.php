<?php
/* Made with Open Code (AI) for the world */
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = is_string($path) ? rawurldecode($path) : '/';
if (strpos($path, '..') !== false) {
    http_response_code(403);
    exit;
}
$file = __DIR__ . $path;
if ($path !== '/' && is_file($file)) {
    return false;
}
$dir = rtrim($file, '/');
if ($path !== '/' && is_dir($dir) && is_file($dir . '/index.php')) {
    require $dir . '/index.php';
    exit;
}
require __DIR__ . '/index.php';
