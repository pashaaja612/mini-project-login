<?php
declare(strict_types=1);
require_once __DIR__ . '/sesi.php';

mulaiSesi();
if (!isset($_SESSION['nama'], $_SESSION['kedaluwarsa'], $_SESSION['token_logout'])
    || time() >= $_SESSION['kedaluwarsa']) {
    $_SESSION = [];
    session_destroy();
    alihkan('login.html?status=sesi');
}

$nama = htmlspecialchars($_SESSION['nama'], ENT_QUOTES, 'UTF-8');
$token = htmlspecialchars($_SESSION['token_logout'], ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard | Portal Praktikum</title>
  <link rel="stylesheet" href="static/style.css">
</head>
<body>
  <header>RPL Terapan · Pertemuan 12</header>
  <main class="panel">
    <h1>Selamat datang, <?= $nama ?></h1>
    <p>Sesi aktif. Dashboard tersedia setelah Anda masuk.</p>
    <form method="post" action="logout.php">
      <input type="hidden" name="token" value="<?= $token ?>">
      <button type="submit">Keluar</button>
    </form>
  </main>
</body>
</html>
