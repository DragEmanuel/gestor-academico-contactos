<?php
include "seguridad.php";
require('pdf/fpdf.php');

include ("class/sql.php");
include ("class/contactos.php");

class PDF extends FPDF{
    function Header(){
        $this->SetFont('Arial','B',15);

        $this->Cell(60);

        $this->Image("img/fondoPDF.png",0,0,600,17);
        $this->Image("img/escudo.png",0,0);

        $this->Ln(20);
        $this->SetFont('Arial','B',11);
        $this->Cell(20, 10, 'Contacto', 1, 0, 'C', 0); 
        $this->Cell(25, 10, 'Puesto', 1, 0, 'C', 0);
        $this->Cell(20, 10, 'Empresa', 1, 0, 'C', 0);
        $this->Cell(10, 10, 'Tipo', 1, 0, 'C', 0); 
        $this->Cell(20, 10, 'Prioridad', 1, 0, 'C', 0);
        $this->Cell(45, 10, 'Telefono', 1, 0, 'C', 0);
        $this->Cell(45, 10, 'Correo', 1, 0, 'C', 0); 
        $this->Cell(40, 10, 'Nota', 1, 0, 'C', 0);
        $this->Cell(40, 10, 'Foto', 1, 1, 'C', 0);
    }

    function Footer(){
        $this->SetY(-15);

        $this->SetFont('Arial','I',8);
        
        $this->Text($this->GetX()+120, $this->GetY() , 'E_G BDAvanzada');
        //$this->Cell(0,10.)
    }
    
}

$c = new contactos();
$resultado = $c->mostrar4();

//$pdf= new PDF();

$pdf=new PDF('L','mm','A4'); //horizontal
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','B',11);


/*$pdf->Cell(20, 10, 'Contacto', 1, 0, 'C', 0); 
$pdf->Cell(25, 10, 'Puesto', 1, 0, 'C', 0);
$pdf->Cell(20, 10, 'Empresa', 1, 0, 'C', 0);
$pdf->Cell(10, 10, 'Tipo', 1, 0, 'C', 0); 
$pdf->Cell(20, 10, 'Prioridad', 1, 0, 'C', 0);
$pdf->Cell(45, 10, 'Telefono', 1, 0, 'C', 0);
$pdf->Cell(45, 10, 'Correo', 1, 0, 'C', 0); 
$pdf->Cell(40, 10, 'Nota', 1, 0, 'C', 0);
$pdf->Cell(40, 10, 'Foto', 1, 1, 'C', 0);*/

$pdf->SetFont('Arial','',11);
while($row = $resultado->fetch_assoc()){
    $Foto = $row['Foto'];
    $pdf->Cell(20, 30, $row['Contacto'], 1, 0, 'C', 0); 
    $pdf->Cell(25, 30, $row['Puesto'], 1, 0, 'C', 0);
    $pdf->Cell(20, 30, $row['Empresa'], 1, 0, 'C', 0);
    $pdf->Cell(10, 30, $row['Tipo'], 1, 0, 'C', 0); 
    $pdf->Cell(20, 30, $row['Prioridad'], 1, 0, 'C', 0);
    $pdf->Cell(45, 30, $row['Telefono'], 1, 0, 'C', 0);
    $pdf->Cell(45, 30, $row['Correo'], 1, 0, 'C', 0); 
    $pdf->Cell(40, 30, $row['Nota'], 1, 0, 'C', 0);
    //$pdf->Cell(40, 30, $row['Foto'], 1, 1, 'C', 0);
    $pdf->Cell(40,30, $pdf->Image($Foto,$pdf->GetX()+10,$pdf->GetY()+2.5, 20,25),1,1,'C',0);

}

$pdf->Output();


?>
