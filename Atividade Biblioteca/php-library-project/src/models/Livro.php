<?php

class Livro {
    private $id_livro;
    private $titulo;
    private $genero;
    private $ano_publicacao;
    private $id_autor;

    public function __construct($id_livro, $titulo, $genero, $ano_publicacao, $id_autor) {
        $this->id_livro = $id_livro;
        $this->titulo = $titulo;
        $this->genero = $genero;
        $this->setAnoPublicacao($ano_publicacao);
        $this->id_autor = $id_autor;
    }

    public function getIdLivro() {
        return $this->id_livro;
    }

    public function getTitulo() {
        return $this->titulo;
    }

    public function getGenero() {
        return $this->genero;
    }

    public function getAnoPublicacao() {
        return $this->ano_publicacao;
    }

    public function getIdAutor() {
        return $this->id_autor;
    }

    public function setAnoPublicacao($ano_publicacao) {
        $ano_atual = date("Y");
        if ($ano_publicacao > 1500 && $ano_publicacao <= $ano_atual) {
            $this->ano_publicacao = $ano_publicacao;
        } else {
            throw new Exception("Ano de publicação deve ser maior que 1500 e menor ou igual ao ano atual.");
        }
    }
}