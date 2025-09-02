<?php

class LeitorController {
    private $leitorModel;

    public function __construct() {
        $this->leitorModel = new Leitor();
    }

    public function createLeitor($nome, $email, $telefone) {
        // Logic to create a new reader
        return $this->leitorModel->create($nome, $email, $telefone);
    }

    public function listLeitores($filter = null) {
        // Logic to list readers with optional filtering
        return $this->leitorModel->list($filter);
    }

    public function updateLeitor($id_leitor, $nome, $email, $telefone) {
        // Logic to update a reader's information
        return $this->leitorModel->update($id_leitor, $nome, $email, $telefone);
    }

    public function deleteLeitor($id_leitor) {
        // Logic to delete a reader
        return $this->leitorModel->delete($id_leitor);
    }
}