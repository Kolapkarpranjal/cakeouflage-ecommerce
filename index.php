<?php
declare(strict_types=1);

/**
 * Static file passthrough for PHP built-in server (development only).
 * When using `php -S host:port index.php`, ALL requests hit this file.
 * Returning false tells the built-in server to serve the file directly
 * with the correct MIME type instead of routing it through the app.
 * On Apache/Nginx with .htaccess, this block is never reached because
 * the web server handles static files before PHP is invoked.
 */
if (PHP_SAPI === 'cli-server') {
    $staticPath = __DIR__ . parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
    if (is_file($staticPath)) {
        // Map common extensions to MIME types the built-in server may miss
        $ext = strtolower(pathinfo($staticPath, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'css'  => 'text/css; charset=UTF-8',
            'js'   => 'application/javascript; charset=UTF-8',
            'svg'  => 'image/svg+xml',
            'png'  => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'gif'  => 'image/gif',
            'ico'  => 'image/x-icon',
            'woff' => 'font/woff',
            'woff2'=> 'font/woff2',
            'ttf'  => 'font/ttf',
            'json' => 'application/json; charset=UTF-8',
            default => null,
        };
        if ($mime !== null) {
            header('Content-Type: ' . $mime);
        }
        return false; // Let PHP built-in server stream the file
    }
}

require __DIR__ . '/app/bootstrap.php';

if (PHP_SAPI === 'cli' && isset($argv[1]) && is_string($argv[1]) && str_starts_with($argv[1], '/')) {
	$_SERVER['REQUEST_METHOD'] = 'GET';
	$_SERVER['REQUEST_URI'] = $argv[1];
	$query = parse_url($argv[1], PHP_URL_QUERY);
	if (is_string($query) && $query !== '') {
		$_SERVER['QUERY_STRING'] = $query;
		parse_str($query, $_GET);
	}
}

$app = new App\Core\App();
$app->run();
