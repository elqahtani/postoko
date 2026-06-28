<?php
$page = 'Kasir';
require_once __DIR__ . '/includes/functions.php';
require_login();

// Keranjang disimpan di session: [id_produk => qty]
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_POST['action'] ?? ($_GET['action'] ?? '');

// ---------------------------------------------------------------
// 1. Tambah produk ke keranjang
// ---------------------------------------------------------------
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id  = (int) ($_POST['id_produk'] ?? 0);
    $qty = max(1, (int) ($_POST['qty'] ?? 1));

    $stmt = $pdo->prepare("SELECT stok FROM produk WHERE id = ?");
    $stmt->execute([$id]);
    $stok = $stmt->fetchColumn();

    if ($stok === false) {
        set_flash('danger', 'Produk tidak ditemukan.');
    } else {
        $diKeranjang = $_SESSION['cart'][$id] ?? 0;
        if ($diKeranjang + $qty > $stok) {
            set_flash('danger', 'Jumlah melebihi stok tersedia (sisa ' . $stok . ').');
        } else {
            $_SESSION['cart'][$id] = $diKeranjang + $qty;
        }
    }
    header('Location: kasir.php');
    exit;
}

// ---------------------------------------------------------------
// 2. Hapus item / kosongkan keranjang
// ---------------------------------------------------------------
if ($action === 'remove') {
    $id = (int) ($_GET['id'] ?? 0);
    unset($_SESSION['cart'][$id]);
    header('Location: kasir.php');
    exit;
}
if ($action === 'clear') {
    $_SESSION['cart'] = [];
    header('Location: kasir.php');
    exit;
}

// ---------------------------------------------------------------
// 3. Proses pembayaran (checkout)
// ---------------------------------------------------------------
if ($action === 'checkout' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $bayar = (int) ($_POST['bayar'] ?? 0);

    if (empty($_SESSION['cart'])) {
        set_flash('danger', 'Keranjang masih kosong.');
        header('Location: kasir.php');
        exit;
    }

    try {
        $idTransaksi = proses_transaksi($pdo, $_SESSION['cart'], $bayar, current_user()['id']);
        $_SESSION['cart'] = [];
        set_flash('success', 'Transaksi berhasil disimpan.');
        header('Location: transaksi_detail.php?id=' . $idTransaksi . '&baru=1');
        exit;
    } catch (Exception $ex) {
        set_flash('danger', 'Transaksi gagal: ' . $ex->getMessage());
        header('Location: kasir.php');
        exit;
    }
}

/**
 * Memproses satu transaksi penjualan secara atomik (transaction):
 *  - validasi & kunci stok,
 *  - simpan header + detail,
 *  - kurangi stok produk.
 * Mengembalikan id transaksi yang baru dibuat.
 *
 * @param array<int,int> $cart  pasangan [id_produk => qty]
 * @throws Exception bila stok kurang atau pembayaran tidak cukup
 */
function proses_transaksi(PDO $pdo, array $cart, int $bayar, ?int $idUser): int
{
    $pdo->beginTransaction();
    try {
        $total = 0;
        $items = [];

        // Ambil & kunci tiap produk, hitung subtotal
        $sel = $pdo->prepare("SELECT id, nama, harga, stok FROM produk WHERE id = ? FOR UPDATE");
        foreach ($cart as $idProduk => $qty) {
            $sel->execute([$idProduk]);
            $p = $sel->fetch();
            if (!$p) {
                throw new Exception('Produk tidak ditemukan.');
            }
            if ($qty > $p['stok']) {
                throw new Exception('Stok "' . $p['nama'] . '" tidak mencukupi.');
            }
            $subtotal = (int) $p['harga'] * $qty;
            $total   += $subtotal;
            $items[]  = [
                'id'       => $p['id'],
                'nama'     => $p['nama'],
                'harga'    => (int) $p['harga'],
                'qty'      => $qty,
                'subtotal' => $subtotal,
            ];
        }

        if ($bayar < $total) {
            throw new Exception('Uang bayar kurang dari total belanja.');
        }

        // Simpan header transaksi
        $noTransaksi = generate_no_transaksi($pdo);
        $insT = $pdo->prepare(
            "INSERT INTO transaksi (no_transaksi, tanggal, id_user, total, bayar, kembali)
             VALUES (?, NOW(), ?, ?, ?, ?)"
        );
        $insT->execute([$noTransaksi, $idUser, $total, $bayar, $bayar - $total]);
        $idTransaksi = (int) $pdo->lastInsertId();

        // Simpan detail + kurangi stok
        $insD = $pdo->prepare(
            "INSERT INTO detail_transaksi (id_transaksi, id_produk, nama_produk, harga, qty, subtotal)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $updS = $pdo->prepare("UPDATE produk SET stok = stok - ? WHERE id = ?");
        foreach ($items as $it) {
            $insD->execute([$idTransaksi, $it['id'], $it['nama'], $it['harga'], $it['qty'], $it['subtotal']]);
            $updS->execute([$it['qty'], $it['id']]);
        }

        $pdo->commit();
        return $idTransaksi;
    } catch (Exception $ex) {
        $pdo->rollBack();
        throw $ex;
    }
}

// ---------------------------------------------------------------
// Siapkan data tampilan
// ---------------------------------------------------------------
$produk = $pdo->query(
    "SELECT id, kode, nama, harga, stok FROM produk WHERE stok > 0 ORDER BY nama"
)->fetchAll();

// Bangun detail keranjang
$cartItems = [];
$grandTotal = 0;
if ($_SESSION['cart']) {
    $ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
    $rows = $pdo->query("SELECT id, nama, harga FROM produk WHERE id IN ($ids)")->fetchAll();
    $map = [];
    foreach ($rows as $r) { $map[$r['id']] = $r; }
    foreach ($_SESSION['cart'] as $idProduk => $qty) {
        if (!isset($map[$idProduk])) continue;
        $sub = (int) $map[$idProduk]['harga'] * $qty;
        $grandTotal += $sub;
        $cartItems[] = [
            'id'       => $idProduk,
            'nama'     => $map[$idProduk]['nama'],
            'harga'    => (int) $map[$idProduk]['harga'],
            'qty'      => $qty,
            'subtotal' => $sub,
        ];
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="row g-3">
    <!-- Daftar produk -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-white fw-bold"><i class="bi bi-box-seam"></i> Pilih Produk</div>
            <div class="card-body p-0" style="max-height:70vh;overflow:auto">
                <table class="table mb-0 align-middle">
                    <thead><tr><th>Kode</th><th>Nama</th><th class="text-end">Harga</th><th class="text-center">Stok</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($produk as $p): ?>
                        <tr>
                            <td><?= e($p['kode']) ?></td>
                            <td><?= e($p['nama']) ?></td>
                            <td class="text-end"><?= rupiah((int) $p['harga']) ?></td>
                            <td class="text-center"><?= (int) $p['stok'] ?></td>
                            <td class="text-end">
                                <form method="post" class="d-flex gap-1 justify-content-end">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="id_produk" value="<?= $p['id'] ?>">
                                    <input type="number" name="qty" value="1" min="1" max="<?= (int) $p['stok'] ?>"
                                           class="form-control form-control-sm" style="width:70px">
                                    <button class="btn btn-sm btn-primary"><i class="bi bi-plus"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Keranjang -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header bg-white fw-bold d-flex justify-content-between">
                <span><i class="bi bi-cart-check"></i> Keranjang</span>
                <?php if ($cartItems): ?>
                    <a href="kasir.php?action=clear" class="btn btn-sm btn-outline-danger"
                       onclick="return confirm('Kosongkan keranjang?')">Kosongkan</a>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0 align-middle">
                    <thead><tr><th>Item</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th><th></th></tr></thead>
                    <tbody>
                    <?php if (!$cartItems): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">Keranjang kosong.</td></tr>
                    <?php else: foreach ($cartItems as $c): ?>
                        <tr>
                            <td><?= e($c['nama']) ?><br><small class="text-muted"><?= rupiah($c['harga']) ?></small></td>
                            <td class="text-center"><?= $c['qty'] ?></td>
                            <td class="text-end"><?= rupiah($c['subtotal']) ?></td>
                            <td class="text-end">
                                <a href="kasir.php?action=remove&id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-x"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($cartItems): ?>
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between mb-2">
                    <span class="fw-bold">Total</span>
                    <span class="fw-bold h5 mb-0 text-primary"><?= rupiah($grandTotal) ?></span>
                </div>
                <form method="post" id="formCheckout">
                    <input type="hidden" name="action" value="checkout">
                    <div class="mb-2">
                        <label class="form-label">Uang Bayar</label>
                        <input type="number" name="bayar" id="bayar" class="form-control" min="<?= $grandTotal ?>"
                               step="500" required oninput="hitungKembali()">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kembalian</label>
                        <input type="text" id="kembali" class="form-control" value="Rp 0" readonly>
                    </div>
                    <button class="btn btn-success w-100"><i class="bi bi-cash-coin"></i> Bayar &amp; Cetak Nota</button>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
const TOTAL = <?= (int) $grandTotal ?>;
function hitungKembali() {
    const bayar = parseInt(document.getElementById('bayar').value || '0', 10);
    const kembali = bayar - TOTAL;
    document.getElementById('kembali').value =
        'Rp ' + (kembali >= 0 ? kembali : 0).toLocaleString('id-ID');
}
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
