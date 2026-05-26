<?php

date_default_timezone_set('America/Sao_Paulo');

require('fpdf.php');

$nome = $_POST['nome'];
$valor = $_POST['valor'];
$descricao = $_POST['descricao'];
$dataAtual = date('d/m/Y H:i');

if (
    empty($nome) ||
    empty($valor) ||
    empty($descricao)
) {
    die('Todos os campos precisam ser preenchidos.');
}

$pdf = new FPDF();

$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 18);

$pdf->Cell(190, 10, 'Comprovante simples', 0, 1, 'C');

$pdf->Ln(10);

$pdf->SetFont('Arial', '', 12);

$pdf->Cell(50, 10, 'Nome: ' . $nome, 0, 1);

$pdf->Cell(50, 10, 'Valor: R$ ' . $valor, 0, 1);

$pdf->Cell(50, 10, 'Data: ' . $dataAtual, 0, 1);

$pdf->Ln(10);

$pdf->MultiCell(
    0,
    10,
    'Descricao: ' . $descricao
);

$pdf->Output();