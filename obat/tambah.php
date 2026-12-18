<?php
require_once "../config/koneksi.php";

$error = "";

$stmt_kategori = $pdo->query("SELECT * FROM kategori_obat ORDER BY nama_kategori ASC");
$kategori = $stmt_kategori->fetchAll(PDO::FETCH_ASSOC);

$stmt_supplier = $pdo->query("SELECT * FROM supplier ORDER BY nama_supplier ASC");
$supplier = $stmt_supplier->fetchAll(PDO::FETCH_ASSOC);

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
            $sql = "INSERT INTO obat
                    (kode_obat, nama_obat, harga, stok, id_kategori, id_supplier)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $kode_obat,
                $nama_obat,
                $harga,
                $stok,
                $id_kategori,
                $id_supplier
            ]);

            header("Location: index.php?pesan=tambah");
            exit;

        } catch (PDOException $e) {
            $error = "Gagal menyimpan data. Pastikan kode obat belum digunakan.";
        }
    }
}

ob_start();
?>

<div class="header-section">
    <h1>Tambah Obat</h1>
    <p>Tambahkan data obat baru ke Apotek Sehat.</p>
</div>

<div class="card">

    <div class="card-header">
        <div>
            <h2>Form Tambah Obat</h2>
            <p>Lengkapi informasi obat berikut.</p>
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
            <input type="text" name="kode_obat" placeholder="Contoh: OBT005"
                value="<?= htmlspecialchars($_POST['kode_obat'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label>Nama Obat</label>
            <input type="text" name="nama_obat" placeholder="Masukkan nama obat"
                value="<?= htmlspecialchars($_POST['nama_obat'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label>Harga Obat (Rp)</label>
            <input type="number" name="harga" placeholder="Contoh: 10000" min="0"
                value="<?= htmlspecialchars($_POST['harga'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label>Stok Obat</label>
            <input type="number" name="stok" placeholder="Masukkan jumlah stok" min="0"
                value="<?= htmlspecialchars($_POST['stok'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label>Kategori Obat</label>
            <select name="id_kategori" required>
                <option value="">-- Pilih Kategori --</option>

                <?php foreach ($kategori as $k): ?>
                <option value="<?= $k['id_kategori'] ?>"
                    <?= (($_POST['id_kategori'] ?? '') == $k['id_kategori']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($k['nama_kategori']) ?>
                </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="form-group">
            <label>Supplier</label>
            <select name="id_supplier" required>
                <option value="">-- Pilih Supplier --</option>

                <?php foreach ($supplier as $s): ?>
                <option value="<?= $s['id_supplier'] ?>"
                    <?= (($_POST['id_supplier'] ?? '') == $s['id_supplier']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['nama_supplier']) ?>
                </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn">
                Simpan Obat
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