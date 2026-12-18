<?php
require_once "../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = $_POST['id'] ?? null;

    if ($id) {

        $stmt = $pdo->prepare("DELETE FROM obat WHERE id_obat = ?");
        $stmt->execute([$id]);

        header("Location: index.php?pesan=hapus");
        exit;
    }
}

header("Location: index.php");
exit;
?>