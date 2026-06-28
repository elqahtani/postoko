<?php
/**
 * Fungsi-fungsi pembantu (helper) yang dipakai di banyak halaman.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

/** Cegah serangan XSS saat menampilkan data ke HTML. */
function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

/** Format angka menjadi format Rupiah, mis. 15000 -> "Rp 15.000". */
function rupiah(int $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

/** Pastikan user sudah login. Jika belum, lempar ke halaman login. */
function require_login(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: index.php');
        exit;
    }
}

/** Ambil data user yang sedang login. */
function current_user(): array
{
    return [
        'id'    => $_SESSION['user_id']   ?? null,
        'nama'  => $_SESSION['user_nama'] ?? '',
        'role'  => $_SESSION['user_role'] ?? '',
    ];
}

/** Simpan pesan kilat (flash message) untuk ditampilkan di halaman berikutnya. */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Ambil sekaligus hapus pesan kilat. */
function get_flash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Membuat nomor transaksi unik berurutan untuk hari ini.
 * Format: TRX-YYYYMMDD-XXXX  (XXXX = urutan harian, mis. TRX-20260628-0001)
 */
function generate_no_transaksi(PDO $pdo): string
{
    $prefix = 'TRX-' . date('Ymd') . '-';
    $stmt = $pdo->prepare(
        "SELECT no_transaksi FROM transaksi
         WHERE no_transaksi LIKE :prefix
         ORDER BY id DESC LIMIT 1"
    );
    $stmt->execute([':prefix' => $prefix . '%']);
    $last = $stmt->fetchColumn();

    $urut = 1;
    if ($last) {
        $urut = (int) substr($last, -4) + 1;
    }
    return $prefix . str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
}
