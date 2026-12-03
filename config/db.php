<?php
// Koneksi PostgreSQL (PDO + prepared statement). Pakai: require __DIR__.'/../config/db.php'; -> variabel $pdo
require_once __DIR__ . '/load.php';
$cfg = load_app_config();
require_once __DIR__ . '/../includes/auth.php';
require_login(); // semua halaman wajib login admin
try {
    $dsn = "pgsql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['dbname']}";
    if (!empty($cfg['sslmode'])) {
        $dsn .= ";sslmode={$cfg['sslmode']}";
    }
    $pdo = new PDO(
        $dsn,
        $cfg['user'], $cfg['pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
        $pdo->exec("SET TIME ZONE 'Asia/Jakarta'");
    // Inisialisasi skema & data awal otomatis bila database cloud masih kosong
    if (getenv('DATABASE_URL') && !$pdo->query("SELECT to_regclass('public.pelanggan')")->fetchColumn()) {
        $pdo->exec((string)file_get_contents(__DIR__ . '/../database/tabel.sql'));
        $pdo->exec((string)file_get_contents(__DIR__ . '/../database/data.sql'));
    }
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()));
}
