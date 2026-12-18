<?php
require 'config/koneksi.php';

// Menghitung jumlah kategori dan obat
$jml_kategori = $pdo->query("SELECT COUNT(*) FROM kategori_obat")->fetchColumn();
$jml_obat = $pdo->query("SELECT COUNT(*) FROM obat")->fetchColumn();

// Pengaturan Template
$title = 'Dashboard';
$subtitle = 'Dashboard';

ob_start();
?>


<div class="welcome-section">
    <div class="welcome-content">
        <span class="welcome-label">✦ PHARMACY MANAGEMENT SYSTEM</span>
        <h1>Selamat Datang di Apotek Sehat!</h1>
        <p>
            Kelola data obat dan kategori dengan lebih mudah,
            cepat, dan terorganisir. Temukan kemudahan dalam
            mengelola informasi obat serta persediaan melalui
            satu sistem terintegrasi.
        </p>
        <div class="welcome-buttons">
            <a href="kategori/index.php" class="welcome-btn">
                Jelajahi Kategori →
            </a>
            <a href="obat/index.php" class="welcome-btn-outline">
                Lihat Data Obat
            </a>
        </div>
    </div>

    <div class="welcome-icon">
        <div class="medical-symbol">✚</div>
        <span>APOTEK SEHAT</span>
        <small>Care • Health • Trust</small>
    </div>
</div>

<div class="dashboard-heading">
    <h2>Ringkasan Apotek</h2>
    <p>Informasi data yang tersedia saat ini.</p>
</div>

<div class="card-grid">

    <div class="card dashboard-card">
        <div class="card-icon">▤</div>
        <p>Total Kategori Obat</p>
        <h2><?= $jml_kategori ?> Kategori</h2>
        <a href="kategori/index.php">Kelola Kategori →</a>
    </div>

    <div class="card dashboard-card">
        <div class="card-icon">✚</div>
        <p>Total Jenis Obat</p>
        <h2><?= $jml_obat ?> Item</h2>
        <a href="obat/index.php">Kelola Data Obat →</a>
    </div>

</div>

<div class="dashboard-footer">
    <h3>Sehat Dimulai dari Pengelolaan yang Baik.</h3>
    <p>
        Apotek Sehat membantu pengelolaan informasi obat
        dan kategori secara praktis dan terintegrasi.
    </p>
    <span>© 2026 Apotek Sehat. All Rights Reserved.</span>
</div>


<?php
$content = ob_get_clean();

require 'layout/template.php';
?>