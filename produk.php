<?php
$page = 'Produk';
require_once __DIR__ . '/includes/functions.php';
require_login();

$action = $_GET['action'] ?? 'list';

// ---- Proses simpan (tambah / edit) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = (int) ($_POST['id'] ?? 0);
    $kode        = trim($_POST['kode'] ?? '');
    $nama        = trim($_POST['nama'] ?? '');
    $id_kategori = ($_POST['id_kategori'] ?? '') !== '' ? (int) $_POST['id_kategori'] : null;
    $harga       = (int) ($_POST['harga'] ?? 0);
    $stok        = (int) ($_POST['stok'] ?? 0);

    if ($kode === '' || $nama === '') {
        set_flash('danger', 'Kode dan nama produk wajib diisi.');
        header('Location: produk.php');
        exit;
    }

    try {
        if ($id > 0) {
            $stmt = $pdo->prepare(
                "UPDATE produk SET kode=?, nama=?, id_kategori=?, harga=?, stok=? WHERE id=?"
            );
            $stmt->execute([$kode, $nama, $id_kategori, $harga, $stok, $id]);
            set_flash('success', 'Produk berhasil diperbarui.');
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO produk (kode, nama, id_kategori, harga, stok) VALUES (?,?,?,?,?)"
            );
            $stmt->execute([$kode, $nama, $id_kategori, $harga, $stok]);
            set_flash('success', 'Produk berhasil ditambahkan.');
        }
    } catch (PDOException $e) {
        // 23000 = pelanggaran constraint, mis. kode duplikat
        set_flash('danger', 'Gagal menyimpan: kode produk mungkin sudah dipakai.');
    }
    header('Location: produk.php');
    exit;
}

// ---- Proses hapus ----
if ($action === 'delete') {
    $id = (int) ($_GET['id'] ?? 0);
    $stmt = $pdo->prepare("DELETE FROM produk WHERE id = ?");
    $stmt->execute([$id]);
    set_flash('warning', 'Produk berhasil dihapus.');
    header('Location: produk.php');
    exit;
}

// ---- Data untuk form edit ----
$edit = null;
if ($action === 'edit') {
    $stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
    $stmt->execute([(int) ($_GET['id'] ?? 0)]);
    $edit = $stmt->fetch();
}

$kategori = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();
$produk = $pdo->query(
    "SELECT p.*, k.nama_kategori
     FROM produk p LEFT JOIN kategori k ON k.id = p.id_kategori
     ORDER BY p.nama"
)->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white fw-bold">
                <?= $edit ? '<i class="bi bi-pencil"></i> Edit Produk' : '<i class="bi bi-plus-circle"></i> Tambah Produk' ?>
            </div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
                    <div class="mb-2">
                        <label class="form-label">Kode</label>
                        <input type="text" name="kode" class="form-control" value="<?= e($edit['kode'] ?? '') ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama" class="form-control" value="<?= e($edit['nama'] ?? '') ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Kategori</label>
                        <select name="id_kategori" class="form-select">
                            <option value="">- Tanpa Kategori -</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?= $k['id'] ?>" <?= (($edit['id_kategori'] ?? '') == $k['id']) ? 'selected' : '' ?>>
                                    <?= e($k['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" class="form-control" min="0" value="<?= e($edit['harga'] ?? '0') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" min="0" value="<?= e($edit['stok'] ?? '0') ?>" required>
                    </div>
                    <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                    <?php if ($edit): ?>
                        <a href="produk.php" class="btn btn-secondary">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white fw-bold"><i class="bi bi-box-seam"></i> Daftar Produk</div>
            <div class="card-body p-0">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr><th>Kode</th><th>Nama</th><th>Kategori</th><th class="text-end">Harga</th><th class="text-end">Stok</th><th class="text-end">Aksi</th></tr>
                    </thead>
                    <tbody>
                    <?php if (!$produk): ?>
                        <tr><td colspan="6" class="text-center text-muted py-3">Belum ada data.</td></tr>
                    <?php else: foreach ($produk as $p): ?>
                        <tr>
                            <td><?= e($p['kode']) ?></td>
                            <td><?= e($p['nama']) ?></td>
                            <td><?= e($p['nama_kategori'] ?? '-') ?></td>
                            <td class="text-end"><?= rupiah((int) $p['harga']) ?></td>
                            <td class="text-end">
                                <span class="badge bg-<?= $p['stok'] <= 10 ? 'danger' : 'success' ?>"><?= (int) $p['stok'] ?></span>
                            </td>
                            <td class="text-end" style="white-space:nowrap">
                                <a href="produk.php?action=edit&id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <a href="produk.php?action=delete&id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Hapus produk ini?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
