<?php
$page = 'Kategori';
require_once __DIR__ . '/includes/functions.php';
require_login();

$action = $_GET['action'] ?? 'list';

// ---- Proses simpan (tambah / edit) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = (int) ($_POST['id'] ?? 0);
    $nama = trim($_POST['nama_kategori'] ?? '');

    if ($nama === '') {
        set_flash('danger', 'Nama kategori tidak boleh kosong.');
    } elseif ($id > 0) {
        $stmt = $pdo->prepare("UPDATE kategori SET nama_kategori = ? WHERE id = ?");
        $stmt->execute([$nama, $id]);
        set_flash('success', 'Kategori berhasil diperbarui.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO kategori (nama_kategori) VALUES (?)");
        $stmt->execute([$nama]);
        set_flash('success', 'Kategori berhasil ditambahkan.');
    }
    header('Location: kategori.php');
    exit;
}

// ---- Proses hapus ----
if ($action === 'delete') {
    $id = (int) ($_GET['id'] ?? 0);
    $stmt = $pdo->prepare("DELETE FROM kategori WHERE id = ?");
    $stmt->execute([$id]);
    set_flash('warning', 'Kategori berhasil dihapus.');
    header('Location: kategori.php');
    exit;
}

// ---- Data untuk form edit ----
$edit = null;
if ($action === 'edit') {
    $stmt = $pdo->prepare("SELECT * FROM kategori WHERE id = ?");
    $stmt->execute([(int) ($_GET['id'] ?? 0)]);
    $edit = $stmt->fetch();
}

$kategori = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white fw-bold">
                <?= $edit ? '<i class="bi bi-pencil"></i> Edit Kategori' : '<i class="bi bi-plus-circle"></i> Tambah Kategori' ?>
            </div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control"
                               value="<?= e($edit['nama_kategori'] ?? '') ?>" required autofocus>
                    </div>
                    <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                    <?php if ($edit): ?>
                        <a href="kategori.php" class="btn btn-secondary">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white fw-bold"><i class="bi bi-tags"></i> Daftar Kategori</div>
            <div class="card-body p-0">
                <table class="table mb-0 align-middle">
                    <thead><tr><th style="width:60px">#</th><th>Nama Kategori</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                    <?php if (!$kategori): ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">Belum ada data.</td></tr>
                    <?php else: $no = 1; foreach ($kategori as $k): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= e($k['nama_kategori']) ?></td>
                            <td class="text-end">
                                <a href="kategori.php?action=edit&id=<?= $k['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <a href="kategori.php?action=delete&id=<?= $k['id'] ?>" class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Hapus kategori ini?')"><i class="bi bi-trash"></i></a>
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
