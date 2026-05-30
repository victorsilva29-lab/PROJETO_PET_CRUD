<?php
include "config.php";

$id = $_GET['id'];

// Buscar dados atuais
$busca = mysqli_query($conexao, "SELECT * FROM pets WHERE id = $id");
$pet = mysqli_fetch_assoc($busca);

// Atualizar dados
if (isset($_POST['atualizar'])) {
    $nome = $_POST['nome'];
    $raca = $_POST['raca'];
    $dono = $_POST['dono'];
    $telefone = $_POST['telefone'];

    mysqli_query($conexao, "UPDATE pets SET nome='$nome', raca='$raca', dono='$dono', telefone='$telefone' WHERE id=$id");
    header("location: index.php");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Pet</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

    <div class="container">
        <h2>Editar Pet</h2>
        <form method="POST">
            <label>Nome do Pet:</label>
            <input type="text" name="nome" value="<?php echo $pet['nome']; ?>" required>

            <label>Raça:</label>
            <input type="text" name="raca" value="<?php echo $pet['raca']; ?>" required>

            <label>Dono:</label>
            <input type="text" name="dono" value="<?php echo $pet['dono']; ?>" required>

            <label>Telefone:</label>
            <input type="text" name="telefone" value="<?php echo $pet['telefone']; ?>" required>

            <button type="submit" name="atualizar">Atualizar Pet</button>
            <br><br>
            <a href="index.php">Cancelar</a>
        </form>
    </div>

</body>
</html>
