<link rel="stylesheet" href="../assets/style.css">

<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include '../config/database.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM produk WHERE id_produk='$id'");
header("Location: dashboard.php");
