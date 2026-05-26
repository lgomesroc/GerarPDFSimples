<<<<<<< HEAD
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerar PDF</title>
</head>
<body>

    <h1>Gerador de comprovante</h1>

    <form action="gerar.php" method="POST">

        <label>Nome:</label>
        <br>
        <input type="text" name="nome">
        <br><br>

        <label>Valor:</label>
        <br>
        <input type="text" name="valor">
        <br><br>

        <label>Descrição:</label>
        <br>
        <textarea name="descricao"></textarea>
        <br><br>

        <button type="submit">
            Gerar PDF
        </button>

    </form>

</body>
</html>
=======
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
>>>>>>> 19c96e2dfe8f485af2434de6e0f273353933fe41
