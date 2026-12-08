<?php
declare(strict_types=1);
require_once __DIR__ . '/sesi.php';

hanyaPost();
$nama = $_POST['username'] ?? '';
$sandi = $_POST['password'] ?? '';

if (!is_string($nama) || !is_string($sandi)) {
    alihkan('login.html?status=kosong');
}

$nama = trim($nama);
if ($nama === '' || $sandi === '' || strlen($nama) > 64 || strlen($sandi) > 128) {
    alihkan('login.html?status=kosong');
}

$akunDemo = 'mahasiswa';
// Hash bcrypt untuk kata sandi demo RPL12Demo!
$hashDemo = '$2y$12$wXNmE7m0xpA.iM45Zpsr3OE.0IhquL5FJ2NF4uXVvPaDAG/ZKlWhW';
$sandiBenar = password_verify($sandi, $hashDemo);
if ($nama !== $akunDemo || !$sandiBenar) {
    alihkan('login.html?status=gagal');
}

mulaiSesi();
if (!session_regenerate_id(true)) {
    http_response_code(500);
    exit('Sesi baru tidak dapat dibuat.');
}
$_SESSION = [
    'nama' => $akunDemo,
    'kedaluwarsa' => time() + 1800,
    'token_logout' => bin2hex(random_bytes(32)),
];
alihkan('dashboard.php');
