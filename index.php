<?php
declare(strict_types=1);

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
