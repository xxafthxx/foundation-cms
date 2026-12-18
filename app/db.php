<?php
require_once __DIR__ . '/config.php';

$DEFAULT_CONTENT = require __DIR__ . '/default_content.php';

function db(): ?mysqli {
  static $mysqli = null;
  static $tried = false;
  if ($tried) return $mysqli;
  $tried = true;
  if (!class_exists('mysqli')) return null;
  if (function_exists('mysqli_report')) mysqli_report(MYSQLI_REPORT_OFF);
  $mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
  if ($mysqli->connect_errno) { $mysqli = null; return null; }
  $mysqli->set_charset('utf8mb4');
  return $mysqli;
}

function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function nl2p($text): string {
  $parts = preg_split('/\n\s*\n/', trim((string)$text));
  $html = '';
  foreach ($parts as $part) {
    $part = trim($part);
    if ($part === '') continue;
    if (str_starts_with($part, '### ')) { $html .= '<h3>'.e(substr($part,4)).'</h3>'; }
    else { $html .= '<p>'.nl2br(e($part)).'</p>'; }
  }
  return $html;
}
function url($path=''): string {
  $base = rtrim(BASE_URL, '/');
  return $base . '/' . ltrim($path, '/');
}
function asset($path): string { return url($path); }

function default_section(string $page, string $key): array {
  global $DEFAULT_CONTENT;
  return $DEFAULT_CONTENT[$page][$key] ?? [];
}

function section_data(string $page, string $key): array {
  $default = default_section($page, $key);
  $m = db();
  if (!$m) return $default;
  $stmt = $m->prepare('SELECT eyebrow,title,subtitle,body,image_url,button_text,button_url,extra_json FROM site_sections WHERE page_slug=? AND section_key=? LIMIT 1');
  if (!$stmt) return $default;
  $stmt->bind_param('ss', $page, $key);
  $stmt->execute();
  $row = $stmt->get_result()->fetch_assoc();
  if (!$row) return $default;

  // Once a section is saved in admin, the saved values become the source of truth.
  // This allows clearing fields in admin to hide headings, images, buttons, cards, etc.
  $saved = ['extra' => []];
  foreach (['eyebrow','title','subtitle','body','image_url','button_text','button_url'] as $field) {
    $saved[$field] = (string)($row[$field] ?? '');
  }
  if ($row['extra_json'] !== null && $row['extra_json'] !== '') {
    $extra = json_decode($row['extra_json'], true);
    if (is_array($extra)) $saved['extra'] = $extra;
  }
  return $saved;
}
function sec($page,$key,$field,$fallback='') { $s=section_data($page,$key); return $s[$field] ?? $fallback; }
function extra($section, $field, $fallback=null) { return $section['extra'][$field] ?? $fallback; }

function site_setting(string $key, string $fallback=''): string {
  $m = db();
  if (!$m) return $fallback;
  $stmt = $m->prepare('SELECT setting_value FROM site_settings WHERE setting_key=? LIMIT 1');
  if (!$stmt) return $fallback;
  $stmt->bind_param('s', $key);
  $stmt->execute();
  $row = $stmt->get_result()->fetch_assoc();
  return $row ? $row['setting_value'] : $fallback;
}
