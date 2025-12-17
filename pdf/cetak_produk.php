<?php
include '../config/database.php';
require '../library/fpdf.php';

$id = (int) $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk = $id");
$p = mysqli_fetch_assoc($query);

$pdf = new FPDF();
$pdf->AddPage();

/* =====================
   JUDUL
===================== */
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, $p['nama_produk'], 0, 1, 'C');
$pdf->Ln(5);

/* =====================
   GAMBAR PRODUK
===================== */
$gambarPath = __DIR__ . '/../upload/' . $p['gambar'];

if (!empty($p['gambar']) && file_exists($gambarPath)) {
    // posisi X = 55, Y = otomatis, lebar = 100
    $pdf->Image($gambarPath, 55, $pdf->GetY(), 100);
    $pdf->Ln(85);
} else {
    $pdf->SetFont('Arial', 'I', 11);
    $pdf->Cell(0, 10, '(Gambar tidak tersedia)', 0, 1, 'C');
}

/* =====================
   DESKRIPSI
===================== */
$pdf->SetFont('Arial', '', 12);
$pdf->MultiCell(0, 8, "Deskripsi:\n" . $p['deskripsi']);
$pdf->Ln(3);

/* =====================
   HARGA
===================== */
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Harga: Rp ' . number_format($p['harga'], 0, ',', '.'), 0, 1);

/* =====================
   OUTPUT
===================== */
$pdf->Output('I', 'produk-'.$id.'.pdf');
