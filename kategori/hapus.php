<?php
require_once __DIR__ . '/../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("
    DELETE FROM kategori_obat
    WHERE id_kategori = :id
");

$stmt->execute([':id' => $id]);

header("Location: index.php?pesan=hapus");
exit;
?>