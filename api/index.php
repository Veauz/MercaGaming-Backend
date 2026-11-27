<?php

// Adapter for the Vercel runtime. The local Artisan entry point stays unchanged.
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$reply = static function (int $status, string $message): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store');
    echo json_encode(['message' => $message]);
    exit;
};

$public = $method === 'GET' && is_string($path) &&
    preg_match('~^/(?:up|api/(?:categorias|videojuegos(?:/[0-9]+)?))/?$~D', $path);

if (!$public) {
    $token = getenv('MERCAGAMING_DEMO_TOKEN');
    if (!is_string($token) || strlen($token) < 32) {
        $reply(503, 'El acceso de prueba todavía no está configurado.');
    }
    if (!hash_equals('Bearer '.$token, $_SERVER['HTTP_AUTHORIZATION'] ?? '')) {
        header('WWW-Authenticate: Bearer');
        $reply(401, 'Se requiere una clave de prueba.');
    }
}

$database = getenv('DB_URL') ?: getenv('DATABASE_URL_UNPOOLED') ?: getenv('POSTGRES_URL_NON_POOLING')
    ?: getenv('DATABASE_URL') ?: getenv('POSTGRES_URL');
$appKey = getenv('APP_KEY');
if (!$database || !$appKey) {
    $reply(503, 'El despliegue todavía necesita configurar la base de datos y la clave de aplicación.');
}

$storage = sys_get_temp_dir().'/mercagaming-laravel';
foreach (['framework/cache', 'framework/sessions', 'framework/views'] as $directory) {
    $target = $storage.'/'.$directory;
    if (!is_dir($target) && !@mkdir($target, 0700, true) && !is_dir($target)) {
        $reply(503, 'No se pudo preparar el almacenamiento temporal.');
    }
}

foreach ([
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    'APP_KEY' => $appKey,
    'DB_CONNECTION' => 'pgsql',
    'DB_URL' => $database,
    'DB_SSLMODE' => 'require',
    'LARAVEL_STORAGE_PATH' => $storage,
    'APP_PACKAGES_CACHE' => $storage.'/packages.php',
    'APP_SERVICES_CACHE' => $storage.'/services.php',
    'CACHE_STORE' => 'array',
    'SESSION_DRIVER' => 'array',
    'LOG_CHANNEL' => 'stderr',
] as $name => $value) {
    $_ENV[$name] = $_SERVER[$name] = $value;
}

// PHP executes the function under /api, while Laravel routes already include that prefix.
$_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__.'/../public/index.php';

require __DIR__.'/../public/index.php';
