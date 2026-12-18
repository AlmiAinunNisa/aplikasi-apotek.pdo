<?php
require_once "../config/koneksi.php";

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

// Ambil data obat
$stmt = $pdo->prepare("SELECT * FROM obat WHERE id_obat = ?");
$stmt->execute([$id]);
$obat = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$obat) {
    header("Location: index.php");
    exit;
}

// Ambil kategori
$stmt = $pdo->query("SELECT * FROM kategori_obat ORDER BY nama_kategori ASC");
$kategori = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil supplier
$stmt = $pdo->query("SELECT * FROM supplier ORDER BY nama_supplier ASC");
$supplier = $stmt->fetchAll(PDO::FETCH_ASSOC);

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $kode_obat = trim($_POST['kode_obat']);
    $nama_obat = trim($_POST['nama_obat']);
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $id_kategori = $_POST['id_kategori'];
    $id_supplier = $_POST['id_supplier'];

    if (
        $kode_obat == "" ||
        $nama_obat == "" ||
        $harga == "" ||
        $stok == "" ||
        $id_kategori == "" ||
        $id_supplier == ""
    ) {
        $error = "Semua kolom wajib diisi!";
    } else {
        try {
            $sql = "UPDATE obat SET
                    kode_obat = ?,
                    nama_obat = ?,
                    harga = ?,
                    stok = ?,
                    id_kategori = ?,
                    id_supplier = ?
                    WHERE id_obat = ?";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $kode_obat,
                $nama_obat,
                $harga,
                $stok,
                $id_kategori,
                $id_supplier,
                $id
            ]);

            header("Location: index.php?pesan=edit");
            exit;

        } catch (PDOException $e) {
            $error = "Gagal memperbarui data. Periksa kembali kode obat.";
        }
    }
}

ob_start();
?>

<div class="header-section">
    <h1>Edit Obat</h1>
    <p>Perbarui informasi obat pada Apotek Sehat.</p>
</div>

<div class="card">

    <div class="card-header">
        <div>
            <h2>Form Edit Obat</h2>
            <p>Ubah informasi obat berikut.</p>
        </div>
    </div>

    <?php if ($error != ""): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Kode Obat</label>
            <input type="text" name="kode_obat"
                value="<?= htmlspecialchars($_POST['kode_obat'] ?? $obat['kode_obat']) ?>" required>
        </div>

        <div class="form-group">
            <label>Nama Obat</label>
            <input type="text" name="nama_obat"
                value="<?= htmlspecialchars($_POST['nama_obat'] ?? $obat['nama_obat']) ?>" required>
        </div>

        <div class="form-group">
            <label>Harga Obat (Rp)</label>
            <input type="number" name="harga" min="0" value="<?= htmlspecialchars($_POST['harga'] ?? $obat['harga']) ?>"
                required>
        </div>

        <div class="form-group">
            <label>Stok Obat</label>
            <input type="number" name="stok" min="0" value="<?= htmlspecialchars($_POST['stok'] ?? $obat['stok']) ?>"
                required>
        </div>

        <div class="form-group">
            <label>Kategori Obat</label>
            <select name="id_kategori" required>
                <?php foreach ($kategori as $k): ?>
                <option value="<?= $k['id_kategori'] ?>"
                    <?= (($_POST['id_kategori'] ?? $obat['id_kategori']) == $k['id_kategori']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($k['nama_kategori']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Supplier</label>
            <select name="id_supplier" required>
                <?php foreach ($supplier as $s): ?>
                <option value="<?= $s['id_supplier'] ?>"
                    <?= (($_POST['id_supplier'] ?? $obat['id_supplier']) == $s['id_supplier']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['nama_supplier']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="margin-top:20px;">
            <button type="submit" class="btn">
                Simpan Perubahan
            </button>

            <a href="index.php" class="btn btn-danger">
                Batal
            </a>
        </div>

    </form>
</div>

<?php
$content = ob_get_clean();
include "../layout/template.php";
?>