<?php
include "config.php";

if (isset($_POST['salvar'])) {
    $nome = $_POST['nome'];
    $raca = $_POST['raca'];
    $dono = $_POST['dono'];
    $telefone = $_POST['telefone'];

    mysqli_query($conexao, "INSERT INTO pets (nome, raca, dono, telefone) VALUES ('$nome', '$raca', '$dono', '$telefone')");
    header("location: index.php");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Pet</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

    <div class="container">
        <h2>Cadastrar Pet</h2>
        <form method="POST">
            <label>Nome do Pet:</label>
            <input type="text" name="nome" required>

            <label>Raça:</label>
            <input type="text" name="raca" required>

            <label>Dono:</label>
            <input type="text" name="dono" required>

            <label>Telefone:</label>
            <input type="text" name="telefone" required>

            <button type="submit" name="salvar">Salvar Pet</button>
            <br><br>
            <a href="index.php">Voltar</a>
        </form>
    </div>

</body>
</html>
