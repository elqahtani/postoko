<?php
$page = 'Laporan Penjualan';
require_once __DIR__ . '/includes/functions.php';
require_login();

$dari   = $_GET['dari']   ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');

// Ringkasan
$stmt = $pdo->prepare(
    "SELECT COUNT(*) AS jml_transaksi, COALESCE(SUM(total),0) AS omzet
     FROM transaksi WHERE DATE(tanggal) BETWEEN ? AND ?"
);
$stmt->execute([$dari, $sampai]);
$ringkas = $stmt->fetch();

// Produk terlaris
$stmt2 = $pdo->prepare(
    "SELECT d.nama_produk, SUM(d.qty) AS total_qty, SUM(d.subtotal) AS total_rupiah
     FROM detail_transaksi d
     JOIN transaksi t ON t.id = d.id_transaksi
     WHERE DATE(t.tanggal) BETWEEN ? AND ?
     GROUP BY d.nama_produk
     ORDER BY total_qty DESC
     LIMIT 10"
);
$stmt2->execute([$dari, $sampai]);
$terlaris = $stmt2->fetchAll();

// Penjualan harian
$stmt3 = $pdo->prepare(
    "SELECT DATE(tanggal) AS tgl, COUNT(*) AS jml, SUM(total) AS omzet
     FROM transaksi WHERE DATE(tanggal) BETWEEN ? AND ?
     GROUP BY DATE(tanggal) ORDER BY tgl DESC"
);
$stmt3->execute([$dari, $sampai]);
$harian = $stmt3->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="card mb-3 no-print">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label">Dari</label>
                <input type="date" name="dari" class="form-control" value="<?= e($dari) ?>">
            </div>
            <div class="col-auto">
                <label class="form-label">Sampai</label>
                <input type="date" name="sampai" class="form-control" value="<?= e($sampai) ?>">
            </div>
            <div class="col-auto">
                <button class="btn btn-primary"><i class="bi bi-funnel"></i> Filter</button>
                <button type="button" onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Cetak</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="card text-white" style="background:#2563eb;">
            <div class="card-body">
                <small>Jumlah Transaksi (<?= e($dari) ?> s/d <?= e($sampai) ?>)</small>
                <div class="h3 mb-0"><?= number_format($ringkas['jml_transaksi']) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-white" style="background:#16a34a;">
            <div class="card-body">
                <small>Total Omzet</small>
                <div class="h3 mb-0"><?= rupiah((int) $ringkas['omzet']) ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white fw-bold"><i class="bi bi-trophy"></i> Produk Terlaris</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Produk</th><th class="text-center">Terjual</th><th class="text-end">Pendapatan</th></tr></thead>
                    <tbody>
                    <?php if (!$terlaris): ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">Belum ada data.</td></tr>
                    <?php else: foreach ($terlaris as $r): ?>
                        <tr>
                            <td><?= e($r['nama_produk']) ?></td>
                            <td class="text-center"><?= (int) $r['total_qty'] ?></td>
                            <td class="text-end"><?= rupiah((int) $r['total_rupiah']) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white fw-bold"><i class="bi bi-calendar-week"></i> Penjualan Harian</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Tanggal</th><th class="text-center">Transaksi</th><th class="text-end">Omzet</th></tr></thead>
                    <tbody>
                    <?php if (!$harian): ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">Belum ada data.</td></tr>
                    <?php else: foreach ($harian as $h): ?>
                        <tr>
                            <td><?= e(date('d/m/Y', strtotime($h['tgl']))) ?></td>
                            <td class="text-center"><?= (int) $h['jml'] ?></td>
                            <td class="text-end"><?= rupiah((int) $h['omzet']) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
