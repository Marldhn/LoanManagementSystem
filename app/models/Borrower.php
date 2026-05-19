<?php

require_once "../core/Model.php";

class Borrower extends Model {

    // GET ALL
    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM borrowers ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // GET ONE
    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM borrowers WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // CREATE
    public function create($data) {
        $stmt = $this->conn->prepare("
            INSERT INTO borrowers (name, phone, email, address, status)
            VALUES (?, ?, ?, ?, ?)
        ");

        return $stmt->execute([
            $data['name'],
            $data['phone'],
            $data['email'],
            $data['address'],
            $data['status'] ?? 'active'
        ]);
    }

    // UPDATE
    public function update($id, $data) {
        $stmt = $this->conn->prepare("
            UPDATE borrowers
            SET name = ?, phone = ?, email = ?, address = ?, status = ?
            WHERE id = ?
        ");

        return $stmt->execute([
            $data['name'],
            $data['phone'],
            $data['email'],
            $data['address'],
            $data['status'],
            $id
        ]);
    }

    // DELETE
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM borrowers WHERE id = ?");
        return $stmt->execute([$id]);
    }
}