<?php
/**
 * Halaman setup sekali jalan: membuat akun admin awal.
 * Buka  http://localhost/tugas/setup.php  di browser setelah import database.sql.
 * Setelah berhasil, sebaiknya HAPUS file ini.
 */
require_once __DIR__ . '/config/db.php';

$defaultUser = 'admin';
$defaultPass = 'admin123';
$nama        = 'Administrator';

$pesan = '';
try {
    // Cek apakah admin sudah ada
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$defaultUser]);

    $hash = password_hash($defaultPass, PASSWORD_DEFAULT);

    if ($stmt->fetch()) {
        // sudah ada -> reset password saja
        $upd = $pdo->prepare("UPDATE users SET password = ?, nama = ?, role = 'admin' WHERE username = ?");
        $upd->execute([$hash, $nama, $defaultUser]);
        $pesan = "Akun admin sudah ada. Password berhasil direset.";
    } else {
        $ins = $pdo->prepare(
            "INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'admin')"
        );
        $ins->execute([$nama, $defaultUser, $hash]);
        $pesan = "Akun admin berhasil dibuat.";
    }
} catch (PDOException $e) {
    die('Gagal setup: ' . htmlspecialchars($e->getMessage()));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Setup &middot; POS Toko</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container" style="max-width:520px;margin-top:80px;">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h4 class="mb-3">✅ Setup Selesai</h4>
            <p class="text-success"><?= htmlspecialchars($pesan) ?></p>
            <p>Silakan login dengan akun berikut:</p>
            <ul>
                <li>Username: <strong>admin</strong></li>
                <li>Password: <strong>admin123</strong></li>
            </ul>
            <div class="alert alert-warning small">
                Demi keamanan, <strong>hapus file <code>setup.php</code></strong> ini setelah login berhasil.
            </div>
            <a href="index.php" class="btn btn-primary">Ke Halaman Login</a>
        </div>
    </div>
</div>
</body>
</html>
