<?php
// This file displays the list of authors and provides options for creating, updating, and deleting authors.

require_once '../../controllers/AutorController.php';

$autorController = new AutorController();
$autores = $autorController->listAutors();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Autores</title>
</head>
<body>
    <h1>Lista de Autores</h1>
    <a href="create.php">Adicionar Autor</a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Nacionalidade</th>
                <th>Ano de Nascimento</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($autores as $autor): ?>
                <tr>
                    <td><?php echo $autor['id_autor']; ?></td>
                    <td><?php echo $autor['nome']; ?></td>
                    <td><?php echo $autor['nacionalidade']; ?></td>
                    <td><?php echo $autor['ano_nascimento']; ?></td>
                    <td>
                        <a href="update.php?id=<?php echo $autor['id_autor']; ?>">Editar</a>
                        <a href="delete.php?id=<?php echo $autor['id_autor']; ?>">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>