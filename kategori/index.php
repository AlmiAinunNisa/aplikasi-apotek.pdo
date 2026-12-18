<?php
require_once __DIR__ . '/../config/koneksi.php';

$stmt = $pdo->query("
    SELECT * FROM kategori_obat
    ORDER BY id_kategori DESC
");

$kategori = $stmt->fetchAll();

$page_title = "Kategori Obat";

ob_start();
?>

<div class="header-section">
    <h1>Kategori Obat</h1>
    <p>Kelola data kategori obat pada Apotek Sehat.</p>
</div>

<div class="card">

    <div style="display:flex; justify-content:space-between;
                align-items:center; margin-bottom:25px;">

        <div>
            <h2 style="color:var(--primary); font-size:20px;">
                Daftar Kategori
            </h2>

            <p style="color:var(--muted); font-size:13px;">
                Total <?= count($kategori); ?> kategori obat
            </p>
        </div>

        <a href="tambah.php" class="btn">
            + Tambah Kategori
        </a>

    </div>

    <?php if (isset($_GET['pesan'])): ?>

    <?php if ($_GET['pesan'] == 'tambah'): ?>
    <div class="alert alert-success">
        Kategori berhasil ditambahkan!
    </div>

    <?php elseif ($_GET['pesan'] == 'edit'): ?>
    <div class="alert alert-success">
        Kategori berhasil diperbarui!
    </div>

    <?php elseif ($_GET['pesan'] == 'hapus'): ?>
    <div class="alert alert-success">
        Kategori berhasil dihapus!
    </div>
    <?php endif; ?>

    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            <?php if (count($kategori) > 0): ?>

            <?php $no = 1; ?>

            <?php foreach ($kategori as $row): ?>

            <tr>
                <td><?= $no++; ?></td>

                <td>
                    <strong>
                        <?= htmlspecialchars($row['nama_kategori']); ?>
                    </strong>
                </td>

                <td>
                    <?= htmlspecialchars($row['keterangan'] ?? '-'); ?>
                </td>

                <td>
                    <a href="edit.php?id=<?= $row['id_kategori']; ?>" class="btn">
                        Edit
                    </a>

                    <form action="hapus.php" method="POST" style="display:inline;"
                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                        <input type="hidden" name="id" value="<?= $row['id_kategori']; ?>">

                        <button type="submit" class="btn btn-danger">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>

            <?php endforeach; ?>

            <?php else: ?>

            <tr>
                <td colspan="4" style="text-align:center;">
                    Belum ada data kategori obat.
                </td>
            </tr>

            <?php endif; ?>

        </tbody>
    </table>

</div>

<?php
$content = ob_get_clean();

include __DIR__ . '/../layout/template.php';
?>