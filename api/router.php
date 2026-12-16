<?php
/**
 * Vercel Front-Controller Router
 * Routes public and admin PHP requests when deployed via vercel-php.
 */

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$uriPath = '/' . ltrim($uriPath, '/');

$rootDir = realpath(__DIR__ . '/..');

// 1. Public root pages
$publicRoutes = [
    '/' => $rootDir . '/index.php',
    '/index.php' => $rootDir . '/index.php',
    '/contact' => $rootDir . '/contact.php',
    '/contact.php' => $rootDir . '/contact.php',
    '/project-detail' => $rootDir . '/project-detail.php',
    '/project-detail.php' => $rootDir . '/project-detail.php',
];

if (isset($publicRoutes[$uriPath]) && is_file($publicRoutes[$uriPath])) {
    chdir($rootDir);
    require $publicRoutes[$uriPath];
    exit;
}

// 2. Admin portal routes (/admin, /admin/, /admin/<page>.php)
if ($uriPath === '/admin' || $uriPath === '/admin/') {
    chdir($rootDir . '/admin');
    require $rootDir . '/admin/index.php';
    exit;
}

if (preg_match('#^/admin/([a-zA-Z0-9_-]+)\.php$#', $uriPath, $matches)) {
    $adminFile = $rootDir . '/admin/' . $matches[1] . '.php';
    if (is_file($adminFile)) {
        chdir($rootDir . '/admin');
        require $adminFile;
        exit;
    }
}

// 3. Fallback 404
http_response_code(404);
echo '404 Not Found';
