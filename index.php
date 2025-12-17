<?php
include 'config/database.php';

$cari = isset($_GET['cari']) 
    ? mysqli_real_escape_string($conn, $_GET['cari']) 
    : '';

$query = "SELECT * FROM produk 
          WHERE nama_produk LIKE '%$cari%' 
          ORDER BY id_produk DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Direktori Makanan Sehat & Organik</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<!-- HEADER -->
<header>
    <div class="nav">
        <h1>Direktori Makanan Sehat</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="admin/login.php" class="btn">Login Admin</a>
        </nav>
    </div>
</header>
<script src="assets/theme.js"></script>


<div class="container">

    <!-- SEARCH -->
    <form method="GET" class="search-box">
        <input 
            type="text" 
            name="cari" 
            placeholder="Cari produk sehat..." 
            value="<?= htmlspecialchars($cari); ?>"
        >
        <button type="submit">Cari</button>
    </form>

    <!-- GRID PRODUK -->
    <div class="produk">

        <?php if (mysqli_num_rows($result) == 0): ?>
            <p class="kosong">Produk tidak ditemukan.</p>
        <?php endif; ?>

        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="card">
                <img 
                    src="upload/<?= htmlspecialchars($row['gambar']); ?>" 
                    alt="<?= htmlspecialchars($row['nama_produk']); ?>"
                >

                <div class="info">
                    <h3><?= htmlspecialchars($row['nama_produk']); ?></h3>
                    <p class="harga">
                        Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                    </p>

                    <a 
                        href="detail.php?id=<?= $row['id_produk']; ?>" 
                        class="btn"
                    >
                        Lihat Detail
                    </a>
                </div>
            </div>
        <?php endwhile; ?>

    </div>

</div>

</body>
</html>
