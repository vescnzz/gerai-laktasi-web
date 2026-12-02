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
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()));
}