
<?php
/**
 * Koneksi database PostgreSQL / Supabase.
 * Menggunakan Environment Variables.
 */

$host    = getenv('DB_HOST');
$port    = getenv('DB_PORT') ?: '5432';
$db      = getenv('DB_NAME') ?: 'postgres';
$user    = getenv('DB_USER');
$pass    = getenv('DB_PASS');
$sslmode = getenv('DB_SSLMODE') ?: 'require';

if (!$host || !$user || !$pass) {
    error_log('Koneksi database gagal: DB_HOST, DB_USER, dan DB_PASS wajib diatur.');
    http_response_code(500);
    die('Konfigurasi database belum lengkap.');
}

try {
    $dsn = "pgsql:host=$host;"
         . "port=$port;"
         . "dbname=$db;"
         . "sslmode=$sslmode";

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => true,
    ]);

} catch (PDOException $e) {
    error_log('Koneksi database gagal: ' . $e->getMessage());

    http_response_code(500);
    die('Koneksi database gagal. Periksa Environment Variables di Render.');
}
