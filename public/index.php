<?php
session_start();

$page = $_GET['page'] ?? 'login';

switch ($page) {

    case 'login':
        require_once "../app/views/auth/login.php";
        break;

    case 'register':
        require_once "../app/views/auth/register.php";
        break;

    case 'dashboard':
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?page=login");
            exit;
        }
        require_once "../app/views/dashboard.php";
        break;

    case 'logout':
        session_destroy();
        header("Location: index.php?page=login");
        break;

    default:
        echo "404 Not Found";

        require_once "../app/controllers/AuthController.php";

$auth = new AuthController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($_GET['page'] === 'do-login') {
        $auth->login($_POST['username'], $_POST['password']);
    }

    if ($_GET['page'] === 'do-register') {
        $auth->register($_POST['username'], $_POST['password'], $_POST['role']);
    }
}
}