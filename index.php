<?php
session_start();
spl_autoload_register(fn($c) => require __DIR__ . "/class/$c.php");
define('BASE', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function url($p = '') { return BASE . '/' . $p; }
function go($p) { header('Location: ' . url($p)); exit; }
function flash($m) { $_SESSION['flash'] = $m; }

$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
    http_response_code(403); exit('Sesi tidak valid, muat ulang halaman.');
}

$db = new Database(require __DIR__ . '/config.php');

// Routing: /modul/halaman/id
$seg = explode('/', trim($_GET['url'] ?? '', '/'));
$mod = $seg[0] ?: 'dashboard';
$page = $seg[1] ?? 'index';
$id = (int)($seg[2] ?? 0);

$routes = ['auth/login', 'auth/logout', 'auth/register', 'dashboard/index', 'dashboard/hapus', 'barang/index', 'barang/tambah', 'barang/ubah', 'barang/hapus'];
if (!in_array("$mod/$page", $routes)) { http_response_code(404); exit('Halaman tidak ditemukan'); }

if (!in_array("$mod/$page", ['auth/login', 'auth/register']) && !Auth::check()) go('auth/login');
if (in_array($page, ['tambah', 'ubah', 'hapus']) && !Auth::isAdmin()) {
    http_response_code(403); exit('Khusus admin');
}

$file = in_array($page, ['tambah', 'ubah']) ? 'form' : $page;
require __DIR__ . "/module/$mod/$file.php";
