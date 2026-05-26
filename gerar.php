<?php

date_default_timezone_set('America/Sao_Paulo');

require('fpdf.php');

//$nome = $_POST['nome'];
$nome = trim($_POST['nome']);
//$valor = $_POST['valor'];
$valor = trim($_POST['valor']);
$valor = str_replace(',', '.', $_POST['valor']);
//$descricao = $_POST['descricao'];
$descricao = trim($_POST['descricao']);
$dataAtual = date('d/m/Y H:i');

if (
    empty($nome) ||
    empty($valor) ||
    empty($descricao)
) {
    die('Todos os campos precisam ser preenchidos.');
}

if (!is_numeric($valor)) {
    die('O valor precisa ser numérico.');
}

if (strlen($nome) < 3) {
    die('O nome precisa ter pelo menos 3 caracteres.');
}

if (strlen($descricao) < 10) {
    die('A descrição precisa ter pelo menos 10 caracteres.');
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