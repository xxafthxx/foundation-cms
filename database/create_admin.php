<?php
// CLI helper: creates (or resets) an admin account.
// Usage: php database/create_admin.php "Admin Name" admin@example.org
// The password is prompted for and stored only as a password_hash().
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only'); }

require __DIR__ . '/../app/db.php';

$name  = $argv[1] ?? 'Admin';
$email = $argv[2] ?? null;
if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Usage: php database/create_admin.php \"Admin Name\" admin@example.org\n");
    exit(1);
}

fwrite(STDOUT, 'Password (min 10 chars): ');
$pass = trim((string)fgets(STDIN));
if (strlen($pass) < 10) { fwrite(STDERR, "Password too short.\n"); exit(1); }

$m = db();
if (!$m) { fwrite(STDERR, "Cannot connect to the database - check app/config.local.php.\n"); exit(1); }

$hash = password_hash($pass, PASSWORD_DEFAULT);
$stmt = $m->prepare('INSERT INTO admins(name,email,password_hash) VALUES(?,?,?) ON DUPLICATE KEY UPDATE name=VALUES(name), password_hash=VALUES(password_hash)');
$stmt->bind_param('sss', $name, $email, $hash);
$stmt->execute();
fwrite(STDOUT, "Admin {$email} is ready. Log in at /admin/login.php\n");
