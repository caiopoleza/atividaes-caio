<?php
require_once '../../controllers/LivroController.php';

$livroController = new LivroController();
$livros = $livroController->listLivros();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Livros</title>
</head>
<body>
    <h1>Lista de Livros</h1>
    <a href="create.php">Adicionar Novo Livro</a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Gênero</th>
                <th>Ano de Publicação</th>
                <th>Autor</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($livros as $livro): ?>
                <tr>
                    <td><?php echo $livro['id_livro']; ?></td>
                    <td><?php echo $livro['titulo']; ?></td>
                    <td><?php echo $livro['genero']; ?></td>
                    <td><?php echo $livro['ano_publicacao']; ?></td>
                    <td><?php echo $livro['id_autor']; ?></td>
                    <td>
                        <a href="update.php?id=<?php echo $livro['id_livro']; ?>">Editar</a>
                        <a href="delete.php?id=<?php echo $livro['id_livro']; ?>">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>