<?php
declare(strict_types=1);

use App\Core\Csrf;
use App\Core\Env;

require __DIR__ . '/Core/Env.php';

Env::load(__DIR__ . '/../.env');

define('APP_DEBUG', Env::get('APP_DEBUG', Env::get('APP_ENV', 'production') !== 'production' ? '1' : '0') === '1');

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = __DIR__ . '/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require $file;
    }
});

if (session_status() === PHP_SESSION_NONE) {
    $secure = Env::get('SESSION_COOKIE_SECURE', Env::get('APP_ENV', 'development') === 'production' ? '1' : '0') === '1';
    $sameSite = Env::get('SESSION_COOKIE_SAMESITE', 'Lax') ?: 'Lax';
    $lifetime = (int)(Env::get('SESSION_COOKIE_LIFETIME', '7200') ?: '7200');

    session_set_cookie_params([
        'lifetime' => $lifetime,
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => $sameSite
    ]);
    session_name('cakeouflage_sid');
    session_start();
}

date_default_timezone_set('Asia/Kolkata');

Csrf::token();
