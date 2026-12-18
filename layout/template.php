<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Apotek Sehat' ?></title>
    <link rel="stylesheet" href="<?= $base_url ?>/assets/style.css">
</head>

<body>


    <nav class="navbar">
        <div class="container navbar-content">

            <a href="/">
                Apotek Sehat
            </a>

            <div>
                <a href="/">Dashboard</a>
                <a href="/kategori/index.php">Kategori Obat</a>
                <a href="/obat/index.php">Data Obat</a>
            </div>

        </div>
    </nav>


    <main class="container">
        <?= $content ?>
    </main>

</body>

</html>