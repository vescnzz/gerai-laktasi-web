<?php
// Front controller untuk menjalankan aplikasi PHP multi-halaman di Vercel (vercel-php).
$root = realpath(__DIR__ . '/..');
$uri  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$rel  = ltrim($uri, '/');

if ($rel === '' || substr($rel, -1) === '/') {
    $rel .= 'index.php';
}

// Tolak akses langsung ke folder internal
$blocked = ['config/', 'database/', 'includes/', 'layout/', 'api/', '.'];
foreach ($blocked as $prefix) {
    if (strpos($rel, $prefix) === 0 || strpos($rel, '..') !== false) {
        http_response_code(403);
        echo '403 Forbidden';
        exit;
    }
}

$target = realpath($root . '/' . $rel);
if (!$target && is_dir($root . '/' . $rel)) {
    $target = realpath($root . '/' . $rel . '/index.php');
}

if (!$target || strpos($target, $root) !== 0 || !is_file($target) || pathinfo($target, PATHINFO_EXTENSION) !== 'php') {
    http_response_code(404);
    echo '404 Not Found';
    exit;
}

$_SERVER['SCRIPT_FILENAME'] = $target;
$_SERVER['SCRIPT_NAME']     = '/' . str_replace('\\', '/', substr($target, strlen($root) + 1));
$_SERVER['PHP_SELF']        = $_SERVER['SCRIPT_NAME'];
chdir(dirname($target));

require $target;
