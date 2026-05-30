<?php
require_once "config.php"; 

if (isset($_GET['deletar'])) {
    $id = $_GET['deletar'];
    mysqli_query($conexao, "DELETE FROM pets WHERE id = $id");
    header("Location: index.php");
    exit();
}

$dados = mysqli_query($conexao, "SELECT * FROM pets ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Pets</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h2>Pets Cadastrados</h2>
        <a href="cadastrar.php" class="btn">Cadastrar Novo Pet</a>
        <table border="1" style="width:100%; margin-top:20px; border-collapse:collapse;">
            <tr>
                <th>Nome</th>
                <th>Raça</th>
                <th>Dono</th>
                <th>Telefone</th>
                <th>Ações</th>
            </tr>
            <?php while($pet = mysqli_fetch_assoc($dados)) { ?>
            <tr>
                <td><?php echo $pet['nome']; ?></td>
                <td><?php echo $pet['raca']; ?></td>
                <td><?php echo $pet['dono']; ?></td>
                <td><?php echo $pet['telefone']; ?></td>
                <td>
                    <a href="editar.php?id=<?php echo $pet['id']; ?>">Editar</a> | 
                    <a href="index.php?deletar=<?php echo $pet['id']; ?>" onclick="return confirm('Apagar?')">Excluir</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
