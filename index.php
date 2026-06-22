<?php

require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/collections.php';
require_once __DIR__ . '/functions/helpers.php';
require_once __DIR__ . '/functions/auth.php';
require_once __DIR__ . '/functions/content.php';

$page = $_GET['page'] ?? 'accueil';
$routes = require __DIR__ . '/config/routes.php';

// Validation sécurisée du paramètre page
if (!isset($routes[$page])) {
    http_response_code(404);
    $view = __DIR__ . '/pages/404.php';
} else {
    $view = __DIR__ . '/' . $routes[$page];
    // Validation supplémentaire pour éviter les traversées de chemin
    $realPath = realpath($view);
    $baseDir = realpath(__DIR__);
    if (!$realPath || strpos($realPath, $baseDir) !== 0 || !file_exists($realPath)) {
        http_response_code(404);
        $view = __DIR__ . '/pages/404.php';
    }
}

require __DIR__ . '/templates/header.php';
require $view;
require __DIR__ . '/templates/footer.php';
