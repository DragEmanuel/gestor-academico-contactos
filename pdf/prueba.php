<?php
include "fpdf.php";

$pdf= new FPDF();
$pdf->AddPAge();
$pdf->SetFont('Arial','B',16);

//$pdf->Image("fondo.jp")

$pdf->Cell(100,100,'Hola',1,0,'R',false,"www.google.com");
$pdf->Cell(50,10,"gil");
$pdf->Output();
?>
