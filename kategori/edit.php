<?php
require_once __DIR__ . '/../config/koneksi.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT * FROM kategori_obat
    WHERE id_kategori = :id
");

$stmt->execute([':id' => $id]);

$data = $stmt->fetch();

if (!$data) {
    header("Location: index.php");
    exit;
}

$page_title = "Edit Kategori";
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama_kategori'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($nama === '') {
        $error = "Nama kategori wajib diisi!";
    } else {

        $stmt = $pdo->prepare("
            UPDATE kategori_obat
            SET nama_kategori = :nama,
                keterangan = :keterangan
            WHERE id_kategori = :id
        ");

        $stmt->execute([
            ':nama' => $nama,
            ':keterangan' => $keterangan,
            ':id' => $id
        ]);

        header("Location: index.php?pesan=edit");
        exit;
    }
}

ob_start();
?>

<div class="header-section">
    <h1>Edit Kategori</h1>
    <p>Perbarui informasi kategori obat.</p>
</div>

<div class="card">

    <h2 style="color:var(--primary); margin-bottom:20px;">
        Form Edit Kategori
    </h2>

    <?php if ($error): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error); ?>
    </div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Nama Kategori</label>

            <input type="text" name="nama_kategori" class="form-control" value="<?= htmlspecialchars(
                    $_POST['nama_kategori'] ?? $data['nama_kategori']
                ); ?>" required>
        </div>

        <div class="form-group">
            <label>Keterangan</label>

            <textarea name="keterangan" class="form-control" rows="4"><?= htmlspecialchars(
                $_POST['keterangan'] ?? $data['keterangan']
            ); ?></textarea>
        </div>

        <button type="submit" class="btn">
            Simpan Perubahan
        </button>

        <a href="index.php" class="btn btn-danger">
            Kembali
        </a>

    </form>

</div>

<?php
$content = ob_get_clean();

include __DIR__ . '/../layout/template.php';
?>