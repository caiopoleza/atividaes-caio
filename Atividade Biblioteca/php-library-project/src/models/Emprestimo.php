<?php

class Emprestimo {
    private $id_emprestimo;
    private $id_livro;
    private $id_leitor;
    private $data_emprestimo;
    private $data_devolucao;

    public function __construct($id_emprestimo, $id_livro, $id_leitor, $data_emprestimo, $data_devolucao) {
        $this->id_emprestimo = $id_emprestimo;
        $this->id_livro = $id_livro;
        $this->id_leitor = $id_leitor;
        $this->data_emprestimo = $data_emprestimo;
        $this->data_devolucao = $data_devolucao;
    }

    public function getIdEmprestimo() {
        return $this->id_emprestimo;
    }

    public function getIdLivro() {
        return $this->id_livro;
    }

    public function getIdLeitor() {
        return $this->id_leitor;
    }

    public function getDataEmprestimo() {
        return $this->data_emprestimo;
    }

    public function getDataDevolucao() {
        return $this->data_devolucao;
    }

    public function setDataDevolucao($data_devolucao) {
        $this->data_devolucao = $data_devolucao;
    }
}