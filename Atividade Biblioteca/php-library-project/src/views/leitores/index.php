<?php
// This file displays the list of readers and provides options for creating, updating, and deleting readers.

require_once '../../controllers/LeitorController.php';

$leitorController = new LeitorController();
$leitores = $leitorController->listLeitores();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Leitores</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>
    <h1>Lista de Leitores</h1>
    <a href="create.php">Adicionar Leitor</a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Telefone</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($leitores as $leitor): ?>
                <tr>
                    <td><?php echo $leitor['id_leitor']; ?></td>
                    <td><?php echo $leitor['nome']; ?></td>
                    <td><?php echo $leitor['email']; ?></td>
                    <td><?php echo $leitor['telefone']; ?></td>
                    <td>
                        <a href="update.php?id=<?php echo $leitor['id_leitor']; ?>">Editar</a>
                        <a href="delete.php?id=<?php echo $leitor['id_leitor']; ?>">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>