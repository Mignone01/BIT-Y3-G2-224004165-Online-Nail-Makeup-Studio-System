<?php
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
define('BASE', dirname(__DIR__));
$GLOBALS['cfg'] = require BASE . '/app/config.php';

function db(): PDO {
    static $pdo;
    if (!$pdo) {
        $c = $GLOBALS['cfg'];
        $pdo = new PDO("mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4", $c['user'], $c['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}
function q(string $sql, array $p = []): PDOStatement { $s = db()->prepare($sql); $s->execute($p); return $s; }
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function post(string $k): string { return trim((string)($_POST[$k] ?? '')); }
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf()) . '">'; }
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) { http_response_code(403); exit('Invalid or missing CSRF token.'); }
}
function user(): ?array { return $_SESSION['user'] ?? null; }
function flash(?string $m = null) { if ($m !== null) { $_SESSION['flash'] = $m; return; } $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }
function redirect(string $r): never { header('Location: index.php?r=' . $r); exit; }
function require_role(array $roles): void {
    $u = user();
    if (!$u) { flash('Please log in first.'); redirect('login'); }
    if (!in_array($u['role'], $roles, true)) { http_response_code(403); exit('Forbidden: you do not have access to this page.'); }
}
function render(string $view, array $data = []): void {
    extract($data);
    $content = BASE . '/app/views/' . $view . '.php';
    include BASE . '/app/views/layout.php';
}
function money($n): string { return 'RWF ' . number_format((float)$n, 0); }
