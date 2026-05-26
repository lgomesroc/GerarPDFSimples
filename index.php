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
