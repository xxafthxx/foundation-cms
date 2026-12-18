<?php
require_once __DIR__ . '/db.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
function current_admin(): ?array { return $_SESSION['admin_user'] ?? null; }
function require_admin(): void { if (!current_admin()) { header('Location: login.php'); exit; } }
function admin_login(string $email, string $password): bool {
  $m = db(); if (!$m) return false;
  $stmt = $m->prepare('SELECT id,name,email,password_hash FROM admins WHERE email=? LIMIT 1');
  if (!$stmt) return false;
  $stmt->bind_param('s', $email); $stmt->execute();
  $admin = $stmt->get_result()->fetch_assoc();
  if ($admin && password_verify($password, $admin['password_hash'])) { $_SESSION['admin_user']=['id'=>$admin['id'],'name'=>$admin['name'],'email'=>$admin['email']]; return true; }
  return false;
}
