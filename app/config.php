<?php
// Config loader. Real credentials never live in the repository.
//
// Resolution order:
//   1. app/config.local.php                      (copy of app/config.example.php, git-ignored)
//   2. ../foundation_private/config.php          (outside the web root, recommended on shared hosting)
//   3. Environment variables DB_HOST / DB_NAME / DB_USER / DB_PASS / BASE_URL
//
// If no database is configured the public site still renders using app/default_content.php.

$privateConfigPaths = [
    __DIR__ . '/config.local.php',
    dirname(__DIR__, 2) . '/foundation_private/config.php',
    dirname(__DIR__, 3) . '/foundation_private/config.php',
];

foreach ($privateConfigPaths as $path) {
    if ($path && is_file($path)) {
        require_once $path;
        break;
    }
}

foreach (['DB_HOST' => 'localhost', 'DB_NAME' => '', 'DB_USER' => '', 'DB_PASS' => ''] as $const => $fallback) {
    if (!defined($const)) {
        $env = getenv($const);
        define($const, $env !== false ? $env : $fallback);
    }
}

if (!defined('BASE_URL')) {
    $env = getenv('BASE_URL');
    define('BASE_URL', $env !== false ? $env : ''); // Empty for domain root, '/folder' if installed in a subfolder.
}
