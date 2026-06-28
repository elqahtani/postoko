<?php
$page = 'Riwayat Transaksi';
require_once __DIR__ . '/includes/functions.php';
require_login();

// Filter tanggal opsional
$dari   = $_GET['dari']   ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');

$stmt = $pdo->prepare(
    "SELECT t.*, u.nama AS kasir
     FROM transaksi t LEFT JOIN users u ON u.id = t.id_user
     WHERE DATE(t.tanggal) BETWEEN ? AND ?
     ORDER BY t.id DESC"
);
$stmt->execute([$dari, $sampai]);
$transaksi = $stmt->fetchAll();

$totalOmzet = array_sum(array_column($transaksi, 'total'));

include __DIR__ . '/includes/header.php';
?>
<div class="card mb-3">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control" value="<?= e($dari) ?>">
            </div>
            <div class="col-auto">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control" value="<?= e($sampai) ?>">
            </div>
            <div class="col-auto">
                <button class="btn btn-primary"><i class="bi bi-search"></i> Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white fw-bold d-flex justify-content-between">
        <span><i class="bi bi-receipt"></i> Daftar Transaksi</span>
        <span>Total Omzet: <strong class="text-success"><?= rupiah((int) $totalOmzet) ?></strong></span>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0 align-middle">
            <thead>
                <tr><th>No. Transaksi</th><th>Tanggal</th><th>Kasir</th><th class="text-end">Total</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (!$transaksi): ?>
                <tr><td colspan="5" class="text-center text-muted py-3">Tidak ada transaksi pada rentang ini.</td></tr>
            <?php else: foreach ($transaksi as $t): ?>
                <tr>
                    <td><?= e($t['no_transaksi']) ?></td>
                    <td><?= e(date('d/m/Y H:i', strtotime($t['tanggal']))) ?></td>
                    <td><?= e($t['kasir'] ?? '-') ?></td>
                    <td class="text-end"><?= rupiah((int) $t['total']) ?></td>
                    <td class="text-end">
                        <a href="transaksi_detail.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
