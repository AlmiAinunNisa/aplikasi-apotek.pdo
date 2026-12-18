<?php
require_once "../config/koneksi.php";

$stmt = $pdo->query("
    SELECT obat.*,
           kategori_obat.nama_kategori,
           supplier.nama_supplier
    FROM obat
    LEFT JOIN kategori_obat
        ON obat.id_kategori = kategori_obat.id_kategori
    LEFT JOIN supplier
        ON obat.id_supplier = supplier.id_supplier
    ORDER BY obat.id_obat DESC
");

$data_obat = $stmt->fetchAll(PDO::FETCH_ASSOC);

ob_start();
?>

<div class="header-section">
    <h1>Data Obat</h1>
    <p>Kelola data obat pada Apotek Sehat.</p>
</div>

<div class="card">

    <div class="card-header">
        <div>
            <h2>Daftar Obat</h2>
            <p>Total <?= count($data_obat) ?> jenis obat</p>
        </div>

        <a href="index.php?pesan=tambah" class="btn">
            + Tambah Obat
        </a>
    </div>

    <?php if (isset($_GET['pesan'])): ?>
    <div class="alert alert-success">
        <?php
            if ($_GET['pesan'] == 'tambah') {
                echo "Obat berhasil ditambahkan!";
            } elseif ($_GET['pesan'] == 'edit') {
                echo "Data obat berhasil diperbarui!";
            } elseif ($_GET['pesan'] == 'hapus') {
                echo "Data obat berhasil dihapus!";
            }
            ?>
    </div>
    <?php endif; ?>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Obat</th>
                    <th>Nama Obat</th>
                    <th>Kategori</th>
                    <th>Supplier</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($data_obat) > 0): ?>

                <?php $no = 1; ?>
                <?php foreach ($data_obat as $obat): ?>

                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($obat['kode_obat']) ?></td>
                    <td><?= htmlspecialchars($obat['nama_obat']) ?></td>
                    <td><?= htmlspecialchars($obat['nama_kategori'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($obat['nama_supplier'] ?? '-') ?></td>
                    <td>Rp <?= number_format($obat['harga'], 0, ',', '.') ?></td>
                    <td><?= $obat['stok'] ?></td>

                    <td>
                        <a href="edit.php?id=<?= $obat['id_obat'] ?>" class="btn">Edit</a>

                        <form action="hapus.php" method="POST" style="display:inline;"
                            onsubmit="return confirm('Yakin ingin menghapus obat ini?')">

                            <input type="hidden" name="id" value="<?= $obat['id_obat'] ?>">

                            <button type="submit" class="btn btn-danger">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>

                <?php endforeach; ?>

                <?php else: ?>

                <tr>
                    <td colspan="8" style="text-align:center;">
                        Belum ada data obat.
                    </td>
                </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php
$content = ob_get_clean();
include "../layout/template.php";
?>