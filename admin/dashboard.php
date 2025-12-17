<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include '../config/database.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<script src="../assets/theme.js"></script>

<body>

<header>
    <div class="nav">
        <h1>Dashboard Admin</h1>
        <nav>
            <a href="../index.php">Home</a>
            <a href="produk_tambah.php">Tambah Produk</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<div class="container">

    <div class="table-box">
        <h2>Data Produk</h2>

        <table>
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $q = mysqli_query($conn, "SELECT * FROM produk");
            while ($p = mysqli_fetch_assoc($q)) :
            ?>
                <tr>
                    <td><?= htmlspecialchars($p['nama_produk']); ?></td>
                    <td>Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
                    <td>
                        <img src="../upload/<?= htmlspecialchars($p['gambar']); ?>" width="80">
                    </td>
                    <td>
                        <a href="produk_edit.php?id=<?= $p['id_produk']; ?>" class="btn">Edit</a>
                        <a href="produk_hapus.php?id=<?= $p['id_produk']; ?>"
                           class="btn"
                           onclick="return confirm('Hapus produk ini?')">
                           Hapus
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>

        </table>
    </div>

</div>

</body>
</html>
