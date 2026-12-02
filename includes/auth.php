<?php
// Login admin sederhana berbasis session + signed cookie (agar bekerja di serverless seperti Vercel).
// Kredensial dibaca dari config/config.php atau env vars; bawaan admin / admin123.
if (session_status() === PHP_SESSION_NONE) session_start();

// URL dasar aplikasi (mis. /GeraiLaktasi), dihitung dari lokasi folder proyek terhadap document root.
function app_url(): string {
    if (getenv('VERCEL')) return '';
    $root = str_replace('\\', '/', (string)realpath(__DIR__ . '/..'));
    $doc  = str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
    if ($doc !== '' && stripos($root, $doc) === 0) return rtrim(substr($root, strlen($doc)), '/');
    return '';
}

function auth_secret(): string {
    return hash('sha256', (getenv('ADMIN_PASS') ?: 'admin123') . '|' . (getenv('DATABASE_URL') ?: 'gerai-laktasi-local'));
}

function set_auth_cookie(string $user): void {
    $payload = base64_encode(json_encode(['u' => $user, 'exp' => time() + 86400]));
    $sig = hash_hmac('sha256', $payload, auth_secret());
    setcookie('gl_auth', $payload . '.' . $sig, [
        'expires'  => time() + 86400,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
}

function clear_auth_cookie(): void {
    setcookie('gl_auth', '', [
        'expires'  => time() - 42000,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function login_benar(array $cfg, string $user, string $pass): bool {
    $u = $cfg['admin_user'] ?? 'admin';
    $p = $cfg['admin_pass'] ?? 'admin123';
    $passOk = (strpos($p, '$2y$') === 0) ? password_verify($pass, $p) : hash_equals((string)$p, $pass);
    return hash_equals((string)$u, $user) && $passOk;
}

function sudah_login(): bool {
    if (!empty($_SESSION['admin'])) return true;
    if (!empty($_COOKIE['gl_auth']) && strpos($_COOKIE['gl_auth'], '.') !== false) {
        [$payload, $sig] = explode('.', $_COOKIE['gl_auth'], 2);
        $expected = hash_hmac('sha256', $payload, auth_secret());
        if (hash_equals($expected, $sig)) {
            $data = json_decode((string)base64_decode($payload), true);
            if (is_array($data) && !empty($data['u']) && ($data['exp'] ?? 0) > time()) {
                $_SESSION['admin'] = $data['u'];
                return true;
            }
        }
    }
    return false;
}

// Dipanggil otomatis dari config/db.php: semua halaman (dan aksi hapus/ubah) wajib login.
function require_login(): void {
    if (!sudah_login()) { header('Location: ' . app_url() . '/login.php'); exit; }
}
