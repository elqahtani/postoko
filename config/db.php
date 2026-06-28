<?php
/**
 * Koneksi database menggunakan PDO.
 *
 * Sesuaikan nilai di bawah dengan konfigurasi server lokalmu:
 *  - XAMPP  : host=localhost, port=3306, user=root, pass='' (kosong)
 *  - MAMP   : host=localhost, port=8889, user=root, pass='root'
 */

// Jika dijalankan via Docker (docker-compose.yml), nilai diambil dari environment.
// Jika via XAMPP biasa, environment kosong sehingga dipakai nilai default di bawah.
$DB_HOST = getenv('DB_HOST') ?: '127.0.0.1';
$DB_PORT = getenv('DB_PORT') ?: 3306;        // MAMP biasanya 8889
$DB_NAME = getenv('DB_NAME') ?: 'pos_toko';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';   // MAMP biasanya 'root'

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die(
        '<h2>Gagal terhubung ke database.</h2>' .
        '<p>Pastikan MySQL sudah berjalan dan database <code>pos_toko</code> ' .
        'sudah di-import dari <code>database.sql</code>.</p>' .
        '<p><b>Detail:</b> ' . htmlspecialchars($e->getMessage()) . '</p>'
    );
}
