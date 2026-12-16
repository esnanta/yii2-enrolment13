<?php

declare(strict_types=1);

function failHostingCheck(string $message): never
{
    fwrite(STDERR, $message . PHP_EOL);
    exit(1);
}

$mode = $argv[1] ?? 'publish';
if ($argc > 2 || !in_array($mode, ['install', 'publish'], true)) {
    failHostingCheck('Usage: php scripts/hosting/check-env.php [install|publish]');
}
if (PHP_VERSION_ID < 80400 || !extension_loaded('pdo_mysql')) {
    failHostingCheck('PHP CLI 8.4 or newer with pdo_mysql is required.');
}

$root = dirname(__DIR__, 2);
if (!is_readable($root . '/vendor/autoload.php')) {
    failHostingCheck('Install the Composer dependencies in the private checkout first.');
}
try {
    require $root . '/vendor/autoload.php';
    require $root . '/common/env.php';
} catch (Throwable) {
    failHostingCheck('Cannot load the hosting configuration from the private checkout.');
}

foreach (['YII_ENV' => 'prod', 'YII_DEBUG' => '0', 'LINK_ASSETS' => '0', 'DB_TABLE_PREFIX' => 't_'] as $key => $expected) {
    if ((string) env($key) !== $expected) {
        failHostingCheck("Invalid hosting setting: $key");
    }
}
if (env('DB_CHARSET', 'utf8mb4') !== 'utf8mb4') {
    failHostingCheck('DB_CHARSET must be utf8mb4.');
}

$base = env('FRONTEND_BASE_URL');
if (!is_string($base)
    || ($base !== '' && !preg_match('~^/[A-Za-z0-9_-][A-Za-z0-9._-]*(?:/[A-Za-z0-9_-][A-Za-z0-9._-]*)*$~D', $base))
    || env('BACKEND_BASE_URL') !== $base . '/backend'
    || env('STORAGE_BASE_URL') !== $base . '/storage') {
    failHostingCheck('Use an empty frontend base URL for a subdomain root or a path without a trailing slash. Append /backend and /storage for the other apps.');
}

$host = (string) env('FRONTEND_HOST_INFO');
$parts = parse_url($host);
if (!filter_var($host, FILTER_VALIDATE_URL)
    || ($parts['scheme'] ?? null) !== 'https'
    || empty($parts['host'])
    || strcasecmp($parts['host'], 'example.com') === 0
    || array_intersect_key($parts, array_flip(['path', 'query', 'fragment', 'user', 'pass']))
    || env('BACKEND_HOST_INFO') !== $host
    || env('STORAGE_HOST_INFO') !== $host) {
    failHostingCheck('Use the same HTTPS origin without a path for frontend, backend and storage.');
}

foreach (['FRONTEND_COOKIE_VALIDATION_KEY', 'BACKEND_COOKIE_VALIDATION_KEY', 'GLIDE_SIGN_KEY'] as $key) {
    $value = trim((string) env($key));
    if ($value === '' || ($mode === 'publish' && $value === '<generated_key>')) {
        failHostingCheck("Missing generated key: $key");
    }
}

$dsn = (string) env('DB_DSN');
$username = (string) env('DB_USERNAME');
$password = (string) env('DB_PASSWORD');
if (!str_starts_with($dsn, 'mysql:')
    || preg_match_all('/(?:^mysql:|;)dbname=([A-Za-z0-9_-]+)(?=;|$)/', $dsn, $matches) !== 1
    || strcasecmp($matches[1][0], 'YOUR_DATABASE_NAME') === 0
    || trim($username) === '' || $password === '') {
    failHostingCheck('Configure DB_DSN with the hosting database name, DB_USERNAME and DB_PASSWORD.');
}
try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 5,
    ]);
    if ($pdo->query('SELECT DATABASE()')->fetchColumn() !== $matches[1][0]) {
        failHostingCheck('The connected database does not match DB_DSN.');
    }
} catch (PDOException) {
    failHostingCheck('Database connection failed. Verify the database, credentials and grants in the hosting panel.');
}

echo "Hosting configuration and database connection verified.\n";
