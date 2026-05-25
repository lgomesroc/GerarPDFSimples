<?php

require('fpdf.php');

$pdf = new FPDF();

$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 18);

$pdf->Cell(190, 10, 'Comprovante simples', 0, 1, 'C');

$pdf->Ln(10);

$pdf->SetFont('Arial', '', 12);

$pdf->Cell(50, 10, 'Nome: Luciano Rocha', 0, 1);

$pdf->Cell(50, 10, 'Setor: Estudos PHP', 0, 1);

$pdf->Cell(50, 10, 'Data: 25/05/2026', 0, 1);

$pdf->Ln(10);

$pdf->MultiCell(
    0,
    10,
    'Este PDF foi gerado localmente usando PHP e a biblioteca FPDF.'
);

$pdf->Output();