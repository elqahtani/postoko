<?php
$page = 'Dashboard';
require_once __DIR__ . '/includes/functions.php';
require_login();

// Statistik ringkas
$totalProduk   = (int) $pdo->query("SELECT COUNT(*) FROM produk")->fetchColumn();
$totalKategori = (int) $pdo->query("SELECT COUNT(*) FROM kategori")->fetchColumn();

$today = date('Y-m-d');
$stmt = $pdo->prepare("SELECT COUNT(*) AS jml, COALESCE(SUM(total),0) AS omzet
                       FROM transaksi WHERE DATE(tanggal) = ?");
$stmt->execute([$today]);
$hariIni = $stmt->fetch();

// Produk stok menipis (<= 10)
$stokMenipis = $pdo->query(
    "SELECT kode, nama, stok FROM produk WHERE stok <= 10 ORDER BY stok ASC LIMIT 5"
)->fetchAll();

// 5 transaksi terakhir
$transaksiTerakhir = $pdo->query(
    "SELECT t.no_transaksi, t.tanggal, t.total, u.nama AS kasir
     FROM transaksi t LEFT JOIN users u ON u.id = t.id_user
     ORDER BY t.id DESC LIMIT 5"
)->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card text-white" style="background:#2563eb;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="h3 mb-0"><?= number_format($hariIni['jml']) ?></div>
                    <small>Transaksi Hari Ini</small>
                </div>
                <i class="bi bi-receipt stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card text-white" style="background:#16a34a;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="h5 mb-0"><?= rupiah((int) $hariIni['omzet']) ?></div>
                    <small>Omzet Hari Ini</small>
                </div>
                <i class="bi bi-cash-coin stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card text-white" style="background:#f59e0b;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="h3 mb-0"><?= number_format($totalProduk) ?></div>
                    <small>Total Produk</small>
                </div>
                <i class="bi bi-box-seam stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card text-white" style="background:#6366f1;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="h3 mb-0"><?= number_format($totalKategori) ?></div>
                    <small>Total Kategori</small>
                </div>
                <i class="bi bi-tags stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-white fw-bold"><i class="bi bi-clock-history"></i> Transaksi Terakhir</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>No. Transaksi</th><th>Tanggal</th><th>Kasir</th><th class="text-end">Total</th></tr></thead>
                    <tbody>
                    <?php if (!$transaksiTerakhir): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada transaksi.</td></tr>
                    <?php else: foreach ($transaksiTerakhir as $t): ?>
                        <tr>
                            <td><?= e($t['no_transaksi']) ?></td>
                            <td><?= e(date('d/m/Y H:i', strtotime($t['tanggal']))) ?></td>
                            <td><?= e($t['kasir'] ?? '-') ?></td>
                            <td class="text-end"><?= rupiah((int) $t['total']) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-white fw-bold text-danger"><i class="bi bi-exclamation-triangle"></i> Stok Menipis (&le; 10)</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Kode</th><th>Nama</th><th class="text-end">Stok</th></tr></thead>
                    <tbody>
                    <?php if (!$stokMenipis): ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">Semua stok aman.</td></tr>
                    <?php else: foreach ($stokMenipis as $p): ?>
                        <tr>
                            <td><?= e($p['kode']) ?></td>
                            <td><?= e($p['nama']) ?></td>
                            <td class="text-end"><span class="badge bg-danger"><?= (int) $p['stok'] ?></span></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
