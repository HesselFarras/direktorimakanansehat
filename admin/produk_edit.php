<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include '../config/database.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk='$id'");
$p = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $komposisi = $_POST['komposisi'];

    if ($_FILES['gambar']['name'] != '') {
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "../upload/" . $gambar);

        mysqli_query($conn, "UPDATE produk SET
            nama_produk='$nama',
            harga='$harga',
            deskripsi='$deskripsi',
            komposisi='$komposisi',
            gambar='$gambar'
            WHERE id_produk='$id'");
    } else {
        mysqli_query($conn, "UPDATE produk SET
            nama_produk='$nama',
            harga='$harga',
            deskripsi='$deskripsi',
            komposisi='$komposisi'
            WHERE id_produk='$id'");
    }

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<script src="../assets/theme.js"></script>
<body>

<header>
    <div class="nav">
        <h1>Edit Produk</h1>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="produk_tambah.php">Tambah Produk</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<div class="container">

    <div class="form-box">
        <h2>Form Edit Produk</h2>

        <form method="POST" enctype="multipart/form-data">

            <label>Nama Produk</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($p['nama_produk']); ?>" required>

            <label>Harga</label>
            <input type="number" name="harga" value="<?= $p['harga']; ?>" required>

            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4"><?= htmlspecialchars($p['deskripsi']); ?></textarea>

            <label>Komposisi</label>
            <textarea name="komposisi" rows="4"><?= htmlspecialchars($p['komposisi']); ?></textarea>

            <label>Gambar (kosongkan jika tidak diganti)</label>
            <input type="file" name="gambar">

            <button type="submit" name="update" class="btn">Update Produk</button>
            <a href="dashboard.php" class="btn">Batal</a>

        </form>
    </div>

</div>

</body>
</html>
