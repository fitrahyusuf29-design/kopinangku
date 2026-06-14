<?php

include '../koneksi.php';
require('../fpdf/fpdf.php');

$pdf = new FPDF();
$pdf->AddPage();

$pdf->SetFont('Arial','B',16);

$pdf->Cell(190,10,'LAPORAN MENU KOPI NANGKU',0,1,'C');

$pdf->Ln(5);

$pdf->SetFont('Arial','B',12);

$pdf->Cell(10,10,'No',1);
$pdf->Cell(80,10,'Nama Menu',1);
$pdf->Cell(40,10,'Harga',1);
$pdf->Cell(60,10,'Deskripsi',1);

$pdf->Ln();

$data = mysqli_query($conn,"SELECT * FROM menu");

$no = 1;

$pdf->SetFont('Arial','',10);

while($row = mysqli_fetch_assoc($data)){

    $pdf->Cell(10,10,$no++,1);
    $pdf->Cell(80,10,$row['nama_menu'],1);
    $pdf->Cell(40,10,'Rp '.number_format($row['harga']),1);
    $pdf->Cell(60,10,substr($row['deskripsi'],0,20),1);

    $pdf->Ln();
}

$pdf->Output();
?>