<?php
// Memuat konfigurasi dari config/config.php (lokal XAMPP) atau environment variables (hosting cloud).
function load_app_config(): array {
    $cfgFile = __DIR__ . '/config.php';
    if (file_exists($cfgFile)) {
        return require $cfgFile;
    }

    $dbUrl = getenv('DATABASE_URL');
    if ($dbUrl) {
        $parts = parse_url($dbUrl);
        $query = [];
        if (!empty($parts['query'])) {
            parse_str($parts['query'], $query);
        }
        return [
            'host'       => $parts['host'] ?? 'localhost',
            'port'       => (string)($parts['port'] ?? 5432),
            'dbname'     => ltrim($parts['path'] ?? '', '/'),
            'user'       => rawurldecode($parts['user'] ?? 'postgres'),
            'pass'       => rawurldecode($parts['pass'] ?? ''),
            'sslmode'    => $query['sslmode'] ?? (getenv('DB_SSLMODE') ?: ''),
            'admin_user' => getenv('ADMIN_USER') ?: 'admin',
            'admin_pass' => getenv('ADMIN_PASS') ?: 'admin123',
        ];
    }

    if (getenv('DB_HOST')) {
        return [
            'host'       => getenv('DB_HOST'),
            'port'       => getenv('DB_PORT') ?: '5432',
            'dbname'     => getenv('DB_NAME') ?: 'gerai_laktasi',
            'user'       => getenv('DB_USER') ?: 'postgres',
            'pass'       => getenv('DB_PASS') ?: '',
            'sslmode'    => getenv('DB_SSLMODE') ?: '',
            'admin_user' => getenv('ADMIN_USER') ?: 'admin',
            'admin_pass' => getenv('ADMIN_PASS') ?: 'admin123',
        ];
    }

    die('config/config.php belum ada. Salin config/config.example.php menjadi config/config.php lalu isi password (atau set DATABASE_URL).');
}
