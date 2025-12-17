<?php
include 'config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk = $id");
$p = mysqli_fetch_assoc($data);

if (!$p) {
    echo "Produk tidak ditemukan";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($p['nama_produk']); ?> | Detail Produk</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<script src="assets/theme.js"></script>

<body>

<header>
    <div class="nav">
        <h1>Detail Produk</h1>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="admin/login.php">Admin</a>
        </nav>
    </div>
</header>

<div class="container">

    <div class="detail-card">
        <div class="detail-image">
            <img src="upload/<?= htmlspecialchars($p['gambar']); ?>"
                 alt="<?= htmlspecialchars($p['nama_produk']); ?>">
        </div>

        <div class="detail-info">
            <h2><?= htmlspecialchars($p['nama_produk']); ?></h2>

            <p class="harga">
                Rp <?= number_format($p['harga'], 0, ',', '.'); ?>
            </p>

            <div class="detail-section">
                <h4>Deskripsi</h4>
                <p><?= nl2br(htmlspecialchars($p['deskripsi'])); ?></p>
            </div>

            <div class="detail-section">
                <h4>Komposisi</h4>
                <p><?= nl2br(htmlspecialchars($p['komposisi'])); ?></p>
            </div>

            <div class="aksi">
                <a href="pdf/cetak_produk.php?id=<?= $p['id_produk']; ?>" class="btn">
                    Cetak PDF
                </a>
                <a href="index.php" class="btn btn-outline">
                    ← Kembali
                </a>
            </div>
        </div>
    </div>

</div>

</body>
</html>
