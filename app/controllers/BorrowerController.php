<?php

require_once "../app/models/Borrower.php";

class BorrowerController {

    private $model;

    public function __construct() {
        $this->model = new Borrower();
    }

    // LIST
    public function index() {
        $borrowers = $this->model->getAll();
        include "../app/views/borrowers/list.php";
    }

    // SHOW CREATE FORM
    public function create() {
        include "../app/views/borrowers/create.php";
    }

    // STORE
    public function store() {
        $this->model->create($_POST);
        header("Location: /borrowers");
    }

    // EDIT FORM
    public function edit($id) {
        $borrower = $this->model->find($id);
        include "../app/views/borrowers/edit.php";
    }

    // UPDATE
    public function update($id) {
        $this->model->update($id, $_POST);
        header("Location: /borrowers");
    }

    // DELETE
    public function delete($id) {
        $this->model->delete($id);
        header("Location: /borrowers");
    }
}