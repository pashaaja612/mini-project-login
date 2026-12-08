<?php
declare(strict_types=1);
require_once __DIR__ . '/sesi.php';

hanyaPost();
mulaiSesi();
$token = $_POST['token'] ?? null;
if (!is_string($token) || !isset($_SESSION['token_logout'])
    || !hash_equals($_SESSION['token_logout'], $token)) {
    http_response_code(403);
    exit('Permintaan keluar tidak valid.');
}

$_SESSION = [];
$cookie = session_get_cookie_params();
session_destroy();
setcookie(session_name(), '', [
    'expires' => time() - 3600,
    'path' => $cookie['path'],
    'secure' => $cookie['secure'],
    'httponly' => $cookie['httponly'],
    'samesite' => $cookie['samesite'],
]);
alihkan('login.html');
