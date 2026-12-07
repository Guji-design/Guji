<?php
/*
 * Routeur du serveur de développement (npm run dev = php -S localhost:8090 scripts/router.php).
 * Reproduit .htaccess : dossiers protégés et page 404.
 */
$root = dirname(__DIR__);
$path = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

if (preg_match('#^/(inc|data|docs|scripts|node_modules|\.[^/]+)(/|$)#', $path) || preg_match('#\.(md|json)$#', $path)) {
    require $root . '/404.php';
    return true;
}

$file = $root . $path;
if (is_file($file)) {
    return false;
}
if (is_dir($file) && is_file(rtrim($file, '/') . '/index.php')) {
    if (!str_ends_with($path, '/')) {
        header('Location: ' . $path . '/', true, 301);
        return true;
    }
    $_SERVER['SCRIPT_NAME'] = rtrim($path, '/') . '/index.php';
    chdir(rtrim($file, '/'));
    require rtrim($file, '/') . '/index.php';
    return true;
}

require $root . '/404.php';
return true;
