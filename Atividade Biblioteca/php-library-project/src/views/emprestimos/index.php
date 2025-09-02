<?php
// This file displays the list of loans and provides options for creating, updating, and deleting loans, along with filtering options.

require_once '../../controllers/EmprestimoController.php';

$emprestimoController = new EmprestimoController();
$emprestimos = $emprestimoController->listEmprestimos();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Empréstimos</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>
    <h1>Lista de Empréstimos</h1>
    <a href="create.php">Adicionar Empréstimo</a>
    
    <h2>Empréstimos Ativos</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>ID Livro</th>
                <th>ID Leitor</th>
                <th>Data de Empréstimo</th>
                <th>Data de Devolução</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($emprestimos as $emprestimo): ?>
                <?php if (is_null($emprestimo['data_devolucao'])): ?>
                    <tr>
                        <td><?php echo $emprestimo['id_emprestimo']; ?></td>
                        <td><?php echo $emprestimo['id_livro']; ?></td>
                        <td><?php echo $emprestimo['id_leitor']; ?></td>
                        <td><?php echo $emprestimo['data_emprestimo']; ?></td>
                        <td><?php echo $emprestimo['data_devolucao'] ?? 'Não devolvido'; ?></td>
                        <td>
                            <a href="update.php?id=<?php echo $emprestimo['id_emprestimo']; ?>">Editar</a>
                            <a href="delete.php?id=<?php echo $emprestimo['id_emprestimo']; ?>">Excluir</a>
                        </td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Empréstimos Concluídos</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>ID Livro</th>
                <th>ID Leitor</th>
                <th>Data de Empréstimo</th>
                <th>Data de Devolução</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($emprestimos as $emprestimo): ?>
                <?php if (!is_null($emprestimo['data_devolucao'])): ?>
                    <tr>
                        <td><?php echo $emprestimo['id_emprestimo']; ?></td>
                        <td><?php echo $emprestimo['id_livro']; ?></td>
                        <td><?php echo $emprestimo['id_leitor']; ?></td>
                        <td><?php echo $emprestimo['data_emprestimo']; ?></td>
                        <td><?php echo $emprestimo['data_devolucao']; ?></td>
                        <td>
                            <a href="update.php?id=<?php echo $emprestimo['id_emprestimo']; ?>">Editar</a>
                            <a href="delete.php?id=<?php echo $emprestimo['id_emprestimo']; ?>">Excluir</a>
                        </td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>