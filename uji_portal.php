<?php
declare(strict_types=1);

// Jalankan dari CLI. Argumen URL dapat disesuaikan dengan port Apache.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

function minta(string $url, ?array $form = null, string $cookie = ''): array
{
    $header = $cookie === '' ? '' : "Cookie: $cookie\r\n";
    if ($form !== null) {
        $header .= "Content-Type: application/x-www-form-urlencoded\r\n";
    }
    $context = stream_context_create(['http' => [
        'method' => $form === null ? 'GET' : 'POST',
        'header' => $header,
        'content' => $form === null ? '' : http_build_query($form),
        'follow_location' => 0,
        'ignore_errors' => true,
        'timeout' => 5,
    ]]);
    $isi = @file_get_contents($url, false, $context);
    if ($isi === false) {
        throw new RuntimeException("Tidak dapat menghubungi $url");
    }
    $headers = function_exists('http_get_last_response_headers')
        ? http_get_last_response_headers()
        : $http_response_header;
    $status = (int) explode(' ', $headers[0])[1];
    $data = [];
    foreach (array_slice($headers, 1) as $baris) {
        $bagian = explode(':', $baris, 2);
        if (count($bagian) === 2) {
            $data[strtolower($bagian[0])] = trim($bagian[1]);
        }
    }
    return [$status, $data, $isi];
}

function cek(bool $lulus, string $label): void
{
    if (!$lulus) {
        throw new RuntimeException($label);
    }
    echo "LULUS | $label\n";
}

try {
    $base = rtrim($argv[1] ?? 'http://localhost/portal-login', '/');
    [$status, , $isi] = minta("$base/index.html");
    [$formStatus, , $formIsi] = minta("$base/login.html");
    [$aliasStatus, , $aliasIsi] = minta("$base/dashboard.html");
    cek($status === 200 && str_contains($isi, 'login.html')
        && $formStatus === 200 && str_contains($formIsi, 'proses_login.php')
        && $aliasStatus === 200 && str_contains($aliasIsi, 'dashboard.php'),
        'U01 Beranda, formulir, dan jalur dashboard.html tersedia.');

    [$status, $h] = minta("$base/proses_login.php", []);
    cek($status === 303 && $h['location'] === 'login.html?status=kosong',
        'U02 Formulir kosong ditolak.');

    [$status, $h] = minta("$base/proses_login.php", ['username' => 'mahasiswa', 'password' => 'keliru']);
    cek($status === 303 && $h['location'] === 'login.html?status=gagal',
        'U03 Kata sandi salah ditolak.');

    [$status, $h] = minta("$base/dashboard.php");
    cek($status === 303 && $h['location'] === 'login.html?status=sesi',
        'U04 Dashboard tanpa sesi mengarah ke login.');

    [$status, $h] = minta("$base/proses_login.php", ['username' => 'mahasiswa', 'password' => 'RPL12Demo!']);
    $cookie = explode(';', $h['set-cookie'] ?? '')[0];
    [$dashStatus, , $dash] = minta("$base/dashboard.php", null, $cookie);
    preg_match('/name="token" value="([a-f0-9]{64})"/', $dash, $cocok);
    cek($status === 303 && $h['location'] === 'dashboard.php' && str_starts_with($cookie, 'RPL12PORTAL=')
        && $dashStatus === 200 && str_contains($dash, 'Selamat datang, mahasiswa') && isset($cocok[1]),
        'U05 Akun demo membuat sesi dan membuka dashboard.');

    [$status] = minta("$base/logout.php", ['token' => 'keliru'], $cookie);
    [$dashStatus] = minta("$base/dashboard.php", null, $cookie);
    cek($status === 403 && $dashStatus === 200,
        'U06 Token logout keliru ditolak dan sesi masih aktif.');

    [$status, $h] = minta("$base/logout.php", ['token' => $cocok[1]], $cookie);
    [$dashStatus, $dashHeaders] = minta("$base/dashboard.php", null, $cookie);
    cek($status === 303 && $h['location'] === 'login.html'
        && $dashStatus === 303 && $dashHeaders['location'] === 'login.html?status=sesi',
        'U07 Logout berhasil dan cookie sesi lama tidak membuka dashboard.');

    [$status, $h] = minta("$base/proses_login.php");
    cek($status === 405 && $h['allow'] === 'POST', 'U08 Login langsung melalui GET ditolak.');
} catch (Throwable $e) {
    fwrite(STDERR, "GAGAL | " . $e->getMessage() . PHP_EOL);
    exit(1);
}
