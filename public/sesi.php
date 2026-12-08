<?php
declare(strict_types=1);

function mulaiSesi(): void
{
    $folder = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $jalurCookie = rtrim($folder, '/') . '/';
    $https = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('RPL12PORTAL');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $jalurCookie,
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    if (!session_start()) {
        http_response_code(500);
        exit('Sesi tidak dapat dibuka. Periksa session.save_path.');
    }
    header('Cache-Control: no-store');
}

function alihkan(string $tujuan): never
{
    header('Location: ' . $tujuan, true, 303);
    exit;
}

function hanyaPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit('Gunakan metode POST.');
    }
}
