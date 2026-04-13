<?php

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

// ✅ Fix base path
$basePath = '/Cakeouflage-E-commerce';
if (isset($_SERVER['REQUEST_URI'])) {
    $_SERVER['REQUEST_URI'] = str_replace($basePath, '', $_SERVER['REQUEST_URI']);
}

// ✅ CLI support
if (PHP_SAPI === 'cli' && isset($argv[1]) && is_string($argv[1]) && strpos($argv[1], '/') === 0) {
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['REQUEST_URI'] = $argv[1];

    $query = parse_url($argv[1], PHP_URL_QUERY);
    if (is_string($query) && $query !== '') {
        $_SERVER['QUERY_STRING'] = $query;
        parse_str($query, $_GET);
    }
}

// ✅ Run app once
$app = new App\Core\App();
$app->run();