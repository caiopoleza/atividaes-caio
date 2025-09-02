<?php

class EmprestimoController {
    private $emprestimoModel;

    public function __construct() {
        $this->emprestimoModel = new Emprestimo();
    }

    public function createEmprestimo($id_livro, $id_leitor, $data_emprestimo) {
        // Verifica se o livro está disponível para empréstimo
        if ($this->emprestimoModel->isLivroDisponivel($id_livro)) {
            return $this->emprestimoModel->create($id_livro, $id_leitor, $data_emprestimo);
        } else {
            throw new Exception("Livro não disponível para empréstimo.");
        }
    }

    public function listEmprestimos($status = null) {
        return $this->emprestimoModel->list($status);
    }

    public function updateEmprestimo($id_emprestimo, $data_devolucao) {
        // Verifica se a data de devolução é válida
        if ($this->emprestimoModel->isDataDevolucaoValida($id_emprestimo, $data_devolucao)) {
            return $this->emprestimoModel->update($id_emprestimo, $data_devolucao);
        } else {
            throw new Exception("Data de devolução inválida.");
        }
    }

    public function deleteEmprestimo($id_emprestimo) {
        return $this->emprestimoModel->delete($id_emprestimo);
    }

    public function listEmprestimosPorLeitor($id_leitor) {
        return $this->emprestimoModel->listByLeitor($id_leitor);
    }
}