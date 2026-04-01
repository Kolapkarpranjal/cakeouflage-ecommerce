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
        $mime = null;
        switch ($ext) {
            case 'css':
                $mime = 'text/css; charset=UTF-8';
                break;
            case 'js':
                $mime = 'application/javascript; charset=UTF-8';
                break;
            case 'svg':
                $mime = 'image/svg+xml';
                break;
            case 'png':
                $mime = 'image/png';
                break;
            case 'jpg':
            case 'jpeg':
                $mime = 'image/jpeg';
                break;
            case 'webp':
                $mime = 'image/webp';
                break;
            case 'gif':
                $mime = 'image/gif';
                break;
            case 'ico':
                $mime = 'image/x-icon';
                break;
            case 'woff':
                $mime = 'font/woff';
                break;
            case 'woff2':
                $mime = 'font/woff2';
                break;
            case 'ttf':
                $mime = 'font/ttf';
                break;
            case 'json':
                $mime = 'application/json; charset=UTF-8';
                break;
        }
        if ($mime !== null) {
            header('Content-Type: ' . $mime);
        }
        return false; // Let PHP built-in server stream the file
    }
}

require __DIR__ . '/app/bootstrap.php';

if (PHP_SAPI === 'cli' && isset($argv[1]) && is_string($argv[1]) && strpos($argv[1], '/') === 0) {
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
