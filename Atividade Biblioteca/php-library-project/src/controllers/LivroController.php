<?php

class LivroController {
    private $livroModel;

    public function __construct() {
        $this->livroModel = new Livro();
    }

    public function createLivro($titulo, $genero, $ano_publicacao, $id_autor) {
        if ($ano_publicacao > 1500 && $ano_publicacao <= date("Y")) {
            return $this->livroModel->create($titulo, $genero, $ano_publicacao, $id_autor);
        }
        return false;
    }

    public function listLivros($filter = []) {
        return $this->livroModel->list($filter);
    }

    public function updateLivro($id_livro, $titulo, $genero, $ano_publicacao, $id_autor) {
        if ($ano_publicacao > 1500 && $ano_publicacao <= date("Y")) {
            return $this->livroModel->update($id_livro, $titulo, $genero, $ano_publicacao, $id_autor);
        }
        return false;
    }

    public function deleteLivro($id_livro) {
        return $this->livroModel->delete($id_livro);
    }

    public function filterLivros($genero = null, $autor = null, $ano = null) {
        return $this->livroModel->filter($genero, $autor, $ano);
    }
}