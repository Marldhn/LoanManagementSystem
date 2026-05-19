<?php

require_once __DIR__ . "/../models/User.php";

class AuthController {

    public function login($username, $password) {

        $userModel = new User();
        $user = $userModel->findByUsername($username);

        if (!$user) return "User not found";

        if (!password_verify($password, $user['password'])) {
            return "Invalid password";
        }

        session_start();
        $_SESSION['user'] = $user;

        header("Location: index.php?page=dashboard");
        exit;
    }

    public function register($username, $password, $role = "staff") {

        $userModel = new User();

        $existing = $userModel->findByUsername($username);
        if ($existing) return "Username already exists";

        $userModel->create($username, $password, $role);

        header("Location: index.php?page=login");
        exit;
    }
}