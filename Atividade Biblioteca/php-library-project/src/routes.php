<?php
require_once 'controllers/AutorController.php';
require_once 'controllers/LivroController.php';
require_once 'controllers/LeitorController.php';
require_once 'controllers/EmprestimoController.php';

$autorController = new AutorController();
$livroController = new LivroController();
$leitorController = new LeitorController();
$emprestimoController = new EmprestimoController();

$routes = [
    // Autor routes
    'GET' => [
        '/autores' => [$autorController, 'listAutors'],
    ],
    'POST' => [
        '/autores' => [$autorController, 'createAutor'],
    ],
    'PUT' => [
        '/autores' => [$autorController, 'updateAutor'],
    ],
    'DELETE' => [
        '/autores' => [$autorController, 'deleteAutor'],
    ],

    // Livro routes
    'GET' => [
        '/livros' => [$livroController, 'listLivros'],
    ],
    'POST' => [
        '/livros' => [$livroController, 'createLivro'],
    ],
    'PUT' => [
        '/livros' => [$livroController, 'updateLivro'],
    ],
    'DELETE' => [
        '/livros' => [$livroController, 'deleteLivro'],
    ],

    // Leitor routes
    'GET' => [
        '/leitores' => [$leitorController, 'listLeitores'],
    ],
    'POST' => [
        '/leitores' => [$leitorController, 'createLeitor'],
    ],
    'PUT' => [
        '/leitores' => [$leitorController, 'updateLeitor'],
    ],
    'DELETE' => [
        '/leitores' => [$leitorController, 'deleteLeitor'],
    ],

    // Emprestimo routes
    'GET' => [
        '/emprestimos' => [$emprestimoController, 'listEmprestimos'],
    ],
    'POST' => [
        '/emprestimos' => [$emprestimoController, 'createEmprestimo'],
    ],
    'PUT' => [
        '/emprestimos' => [$emprestimoController, 'updateEmprestimo'],
    ],
    'DELETE' => [
        '/emprestimos' => [$emprestimoController, 'deleteEmprestimo'],
    ],
];

// Route handling logic
$requestMethod = $_SERVER['REQUEST_METHOD'];
$requestUri = $_SERVER['REQUEST_URI'];

foreach ($routes[$requestMethod] as $route => $action) {
    if ($requestUri === $route) {
        call_user_func($action);
        exit;
    }
}

// Handle 404 Not Found
http_response_code(404);
echo '404 Not Found';
?>