<?php
require_once __DIR__ . '/../config/koneksi.php';

$page_title = "Tambah Kategori";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama_kategori'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($nama === '') {
        $error = "Nama kategori wajib diisi!";
    } else {

        $stmt = $pdo->prepare("
            INSERT INTO kategori_obat
            (nama_kategori, keterangan)
            VALUES (:nama, :keterangan)
        ");

        $stmt->execute([
            ':nama' => $nama,
            ':keterangan' => $keterangan
        ]);

        header("Location: index.php?pesan=tambah");
        exit;
    }
}

ob_start();
?>

<div class="header-section">
    <h1>Tambah Kategori</h1>
    <p>Tambahkan kategori obat baru ke dalam sistem.</p>
</div>

<div class="card">

    <h2 style="color:var(--primary); margin-bottom:20px;">
        Form Kategori Obat
    </h2>

    <?php if ($error): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error); ?>
    </div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Nama Kategori</label>

            <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Antibiotik" required>
        </div>

        <div class="form-group">
            <label>Keterangan</label>

            <textarea name="keterangan" class="form-control" rows="4"
                placeholder="Masukkan keterangan kategori obat..."></textarea>
        </div>

        <button type="submit" class="btn">
            Simpan Kategori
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