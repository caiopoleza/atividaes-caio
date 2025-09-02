<?php

class AutorController {
    private $autoresModel;

    public function __construct($autoresModel) {
        $this->autoresModel = $autoresModel;
    }

    public function createAutor($nome, $nacionalidade, $ano_nascimento) {
        // Validate input
        if ($ano_nascimento > date("Y") || $ano_nascimento < 0) {
            throw new Exception("Ano de nascimento inválido.");
        }
        return $this->autoresModel->insertAutor($nome, $nacionalidade, $ano_nascimento);
    }

    public function listAutors($filter = null, $page = 1, $limit = 10) {
        return $this->autoresModel->getAutors($filter, $page, $limit);
    }

    public function updateAutor($id_autor, $nome, $nacionalidade, $ano_nascimento) {
        // Validate input
        if ($ano_nascimento > date("Y") || $ano_nascimento < 0) {
            throw new Exception("Ano de nascimento inválido.");
        }
        return $this->autoresModel->updateAutor($id_autor, $nome, $nacionalidade, $ano_nascimento);
    }

    public function deleteAutor($id_autor) {
        return $this->autoresModel->deleteAutor($id_autor);
    }
}