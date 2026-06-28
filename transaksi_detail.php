<?php
$page = 'Detail Transaksi';
require_once __DIR__ . '/includes/functions.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT t.*, u.nama AS kasir
     FROM transaksi t LEFT JOIN users u ON u.id = t.id_user
     WHERE t.id = ?"
);
$stmt->execute([$id]);
$trx = $stmt->fetch();

if (!$trx) {
    set_flash('danger', 'Transaksi tidak ditemukan.');
    header('Location: transaksi.php');
    exit;
}

$detail = $pdo->prepare("SELECT * FROM detail_transaksi WHERE id_transaksi = ?");
$detail->execute([$id]);
$items = $detail->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="no-print mb-3">
    <a href="transaksi.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak Nota</button>
</div>

<div class="card mx-auto" style="max-width:480px">
    <div class="card-body">
        <div class="text-center mb-3">
            <h5 class="mb-0">TOKO SERBA ADA</h5>
            <small class="text-muted">Jl. Contoh No. 123 &middot; Telp 0812-xxxx</small>
        </div>
        <hr>
        <div class="d-flex justify-content-between small">
            <span>No: <?= e($trx['no_transaksi']) ?></span>
            <span><?= e(date('d/m/Y H:i', strtotime($trx['tanggal']))) ?></span>
        </div>
        <div class="small mb-2">Kasir: <?= e($trx['kasir'] ?? '-') ?></div>
        <hr>
        <table class="table table-sm mb-2">
            <tbody>
            <?php foreach ($items as $it): ?>
                <tr>
                    <td>
                        <?= e($it['nama_produk']) ?><br>
                        <small class="text-muted"><?= $it['qty'] ?> x <?= rupiah((int) $it['harga']) ?></small>
                    </td>
                    <td class="text-end align-bottom"><?= rupiah((int) $it['subtotal']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <hr>
        <div class="d-flex justify-content-between fw-bold">
            <span>TOTAL</span><span><?= rupiah((int) $trx['total']) ?></span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Bayar</span><span><?= rupiah((int) $trx['bayar']) ?></span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Kembali</span><span><?= rupiah((int) $trx['kembali']) ?></span>
        </div>
        <hr>
        <p class="text-center small mb-0">~ Terima kasih telah berbelanja ~</p>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
