<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include '../config/database.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $komposisi = $_POST['komposisi'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    move_uploaded_file($tmp, "../upload/".$gambar);

    mysqli_query($conn, "INSERT INTO produk 
        (nama_produk, harga, deskripsi, komposisi, gambar)
        VALUES ('$nama','$harga','$deskripsi','$komposisi','$gambar')");

    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="/Direktori/assets/style.css">
</head>
<script src="../assets/theme.js"></script>
<body>

<div class="form-box">
    <h2>Tambah Produk</h2>

    <form method="POST" enctype="multipart/form-data">
        <label>Nama Produk</label>
        <input type="text" name="nama" required>

        <label>Harga</label>
        <input type="number" name="harga" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi"></textarea>

        <label>Komposisi</label>
        <textarea name="komposisi"></textarea>

        <label>Gambar</label>
        <input type="file" name="gambar" required>

        <button name="simpan" class="btn">Simpan</button>
    </form>
</div>

</body>
</html>
