<?php

require_once __DIR__ . "/../core/Model.php";

class User extends Model {

    public function findByUsername($username) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($username, $password, $role) {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare("
            INSERT INTO users (username, password, role)
            VALUES (?, ?, ?)
        ");

        return $stmt->execute([$username, $hash, $role]);
    }
}