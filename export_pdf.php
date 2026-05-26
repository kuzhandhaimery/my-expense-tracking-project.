<?php
session_start();
include "db.php";
require('fpdf/fpdf.php');

$user_id = $_SESSION['user_id'];

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(190,10,'My Expenses',0,1,'C');


$pdf->SetFont('Arial','',10);

$query = mysqli_query($conn,"SELECT * FROM expenses WHERE user_id='$user_id'");

while($row = mysqli_fetch_assoc($query)) {
    $pdf->Cell(40,8,$row['date'],1);
    $pdf->Cell(40,8,$row['category'],1);
    $pdf->Cell(30,8,$row['amount'],1);
    $pdf->Cell(80,8,$row['description'],1);
    $pdf->Ln();
}

$pdf->Output();
?>
